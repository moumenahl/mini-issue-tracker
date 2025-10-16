<?php

namespace App\Services;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Notifications\CommentAddedNotification;
use Illuminate\Auth\Access\AuthorizationException;

class CommentService
{
    /**
     * Get comments for a project or task after validating authorization.
     *
     * @param string $type ('project' or 'task')
     * @param int $id
     * @param User $authUser
     * @return \Illuminate\Database\Eloquent\Collection
     *
     * @throws AuthorizationException
     */
    public function getCommentsFor(string $type, int $id, User $authUser)
    {
        // Load model based on type
        $model = match ($type) {
            'project' => Project::with('users')->findOrFail($id),
            'task'    => Task::with('project.users')->findOrFail($id),
            default   => throw new \InvalidArgumentException('Invalid type provided.')
        };

        // Authorization
        if (!$authUser->can('viewAny', [Comment::class, $model])) {
            throw new AuthorizationException('You do not have permission to view comments for this resource.');
        }

        // Load comments with user relation
        return $model->comments()->with('user')->latest()->get();
    }
    /**
     * Create a new comment on either a project or a task.
     *
     * @param array $data ['id' => int, 'type' => 'project'|'task', 'content' => string]
     * @param User $authUser
     * @return Comment
     * @throws AuthorizationException
     */
    public function createComment(array $data, User $authUser): Comment
    {
        // Determine the commentable model (project or task)
        $model = $data['type'] === 'project'
            ? Project::with('users')->findOrFail($data['id'])
            : Task::with('project.users', 'assignedTo')->findOrFail($data['id']);

        // Authorization check using policy
        if (!$authUser->can('create', [Comment::class, $model])) {
            throw new AuthorizationException('You do not have permission to add a comment.');
        }

        // Create the comment
        $comment = $model->comments()->create([
            'content' => $data['content'],
            'user_id' => $authUser->id,
        ]);

        // Notify related users depending on type
        if ($data['type'] === 'project') {
            // Notify all project users except the author
            foreach ($model->users as $user) {
                if ($user->id !== $authUser->id) {
                    $user->notify(new CommentAddedNotification($model, $comment->content, 'project'));
                }
            }
        } else {
            // Handle task comment notifications
            $projectUsers = $model->project->users ?? collect();
            $notifiedUserIds = [];

            // Notify project users
            foreach ($projectUsers as $user) {
                if ($user->id !== $authUser->id) {
                    $user->notify(new CommentAddedNotification($model, $comment->content, 'task'));
                    $notifiedUserIds[] = $user->id;
                }
            }

            // Notify the assigned user if not already notified and not the author
            if ($model->assignedTo &&
                !in_array($model->assignedTo->id, $notifiedUserIds) &&
                $model->assignedTo->id !== $authUser->id) {
                $model->assignedTo->notify(new CommentAddedNotification($model, $comment->content, 'task'));
            }
        }

        return $comment->load('user');
    }

    /**
     * Update an existing comment.
     *
     * @param Comment $comment
     * @param array $data ['content' => string]
     * @param User $authUser
     * @return Comment
     * @throws AuthorizationException
     */
    public function updateComment(Comment $comment, array $data, User $authUser): Comment
    {
        // Authorization check for update
        if (!$authUser->can('update', $comment)) {
            throw new AuthorizationException('You are not allowed to edit this comment.');
        }

        // Update comment content
        $comment->update(['content' => $data['content']]);

        return $comment;
    }

    /**
     * Delete a comment.
     *
     * @param Comment $comment
     * @param User $authUser
     * @throws AuthorizationException
     */
    public function deleteComment(Comment $comment, User $authUser): void
    {
        // Authorization check for delete
        if (!$authUser->can('delete', $comment)) {
            throw new AuthorizationException('You are not allowed to delete this comment.');
        }

        $comment->delete();
    }
}

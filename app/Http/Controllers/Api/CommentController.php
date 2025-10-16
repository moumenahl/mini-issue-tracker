<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CommentStoreRequest;
use App\Http\Requests\CommentUpdateRequest;
use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Services\CommentService;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct(protected CommentService $commentService) {}

    /**
     * Get a list of comments for a specific project or task.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request, CommentService $commentService)
    {
        $request->validate([
            'type' => 'required|in:project,task',
            'id'   => 'required|integer',
        ]);

        $comments = $commentService->getCommentsFor(
            $request->type,
            $request->id,
            $request->user()
        );

        return $this->successResponse($comments, 'Comments retrieved successfully.');
    }
    /**
     * Store a newly created comment.
     *
     * @param CommentStoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(CommentStoreRequest $request)
    {
        $comment = $this->commentService->createComment($request->validated(), auth()->user());

        return $this->successResponse($comment, 'Comment added successfully.', 201);
    }

    /**
     * Update the specified comment.
     *
     * @param CommentUpdateRequest $request
     * @param Comment $comment
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(CommentUpdateRequest $request, Comment $comment)
    {
        $comment = $this->commentService->updateComment($comment, $request->validated(), auth()->user());

        return $this->successResponse($comment, 'Comment updated successfully.');
    }

    /**
     * Delete the specified comment.
     *
     * @param Comment $comment
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Comment $comment)
    {
        $this->commentService->deleteComment($comment, auth()->user());

        return $this->successResponse(null, 'Comment deleted successfully.');
    }
}

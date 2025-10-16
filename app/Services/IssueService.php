<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Issue;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Auth\Access\AuthorizationException;

class IssueService
{
    /**
     * Show a specific issue along with its comments and related data.
     */
    public function showIssueWithComments(int $issueId, User $authUser): Issue
    {
        $issue = Issue::with(['comments', 'assignedTo', 'project'])
            ->withCount('comments')
            ->findOrFail($issueId);

        // Ensure the user is a member of the project
        $this->authorizeProjectMembership($authUser, $issue->project);

        return $issue;
    }

    /**
     * Retrieve all issues for a specific project.
     */
    public function getIssuesForProject(int $projectId, User $authUser)
    {
        $project = Project::findOrFail($projectId);

        // Ensure the user is a member of this project
        $this->authorizeProjectMembership($authUser, $project);

        return Issue::with(['assignedTo', 'comments'])
            ->where('project_id', $project->id)
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * Create a new issue (only allowed for project reporters).
     */
    public function createIssue(array $data, User $authUser): Issue
    {
        $project = Project::findOrFail($data['project_id']);

        // Verify the user has the "reporter" role in this project
        $role = $this->getUserRoleInProject($authUser, $project);
        if ($role !== 'reporter') {
            throw new AuthorizationException('Only the reporter can create a new issue.');
        }

        $issue = Issue::create([
            'project_id'  => $project->id,
            'reporter_id' => $authUser->id,
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'status'      => $data['status'] ?? 'open',
            'priority'    => $data['priority'] ?? 'medium',
            'assignee_id' => $data['assignee_id'] ?? null,
            'code'        => $data['code'] ?? strtoupper(Str::random(8)),
        ]);

        return $issue->load('assignedTo', 'project');
    }

    /**
     * Update an existing issue (only allowed for reporter or assignee).
     */
    public function updateIssue(Issue $issue, array $data, User $authUser): Issue
    {
        $project = $issue->project;
        $role = $this->getUserRoleInProject($authUser, $project);

        // Allow only the reporter or assignee to update
        if (!in_array($role, ['reporter', 'assignee'])) {
            throw new AuthorizationException('You are not allowed to update this issue.');
        }

        $issue->update($data);
        Cache::forget("project_issues_{$issue->project_id}");

        return $issue->load('project', 'assignedTo');
    }

    /**
     * Delete an issue (only allowed for the reporter).
     */
    public function deleteIssue(Issue $issue, User $authUser): void
    {
        $project = $issue->project;
        $role = $this->getUserRoleInProject($authUser, $project);

        if ($role !== 'reporter') {
            throw new AuthorizationException('Only the reporter can delete this issue.');
        }

        $issue->delete();
    }

    /**
     * Change the issue status (only allowed for the assignee).
     */
    public function changeIssueStatus(Issue $issue, string $newStatus, User $authUser): Issue
    {
        $project = $issue->project;
        $role = $this->getUserRoleInProject($authUser, $project);

        if ($role !== 'assignee') {
            throw new AuthorizationException('Only the assignee can change the issue status.');
        }

        $issue->update(['status' => $newStatus]);
        Cache::forget("project_issues_{$issue->project_id}");

        return $issue->load('project', 'assignedTo');
    }

    /**
     * Helper: Check if the user is a member of the given project.
     */
    private function authorizeProjectMembership(User $user, Project $project): void
    {
        $isMember = $project->users()->where('user_id', $user->id)->exists();

        if (!$isMember) {
            throw new AuthorizationException('You are not a member of this project.');
        }
    }

    /**
     * Helper: Retrieve the user's role in the project.
     */
    private function getUserRoleInProject(User $user, Project $project): ?string
    {
        return $project->users()
            ->where('user_id', $user->id)
            ->value('role');
    }
}

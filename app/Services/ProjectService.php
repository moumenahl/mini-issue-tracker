<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Auth\Access\AuthorizationException;

class ProjectService
{
    /**
     * Create a new project.
     * The creator automatically becomes the reporter of the project.
     */
    public function createProject(array $data, User $authUser): Project
    {
        $code = $data['code'] ?? strtoupper(Str::random(8));

        $project = Project::create([
            'name'        => $data['name'],
            'code'        => $code,
            'description' => $data['description'] ?? null,
            'status'      => $data['status'] ?? 'active',
            'created_by'  => $authUser->id,
        ]);

        // Attach the creator as a reporter in the pivot table
        $project->users()->attach($authUser->id, ['role' => 'reporter']);

        return $project->load('users');
    }

    /**
     * Update an existing project.
     * Only the reporter (creator) can update the project.
     */
    public function updateProject(int $id, array $data, User $authUser): Project
    {
        $project = Project::findOrFail($id);

        $role = $this->getUserRoleInProject($authUser, $project);
        if ($role !== 'reporter') {
            throw new AuthorizationException('Only the reporter can update this project.');
        }

        $project->update([
            'name'        => $data['name'] ?? $project->name,
            'code'        => $data['code'] ?? $project->code,
            'description' => $data['description'] ?? $project->description,
            'status'      => $data['status'] ?? $project->status,
        ]);

        return $project;
    }

    /**
     * Delete a project.
     * Only the reporter can delete the project.
     */
    public function deleteProject(Project $project, User $authUser): void
    {
        $role = $this->getUserRoleInProject($authUser, $project);

        if ($role !== 'reporter') {
            throw new AuthorizationException('Only the reporter can delete this project.');
        }

        try {
            $project->delete();
        } catch (Exception $e) {
            throw new Exception('Failed to delete project: ' . $e->getMessage());
        }
    }

    /**
     * Change project status (active/archived).
     * Only the reporter can perform this action.
     */
    public function updateStatus(Project $project, string $newStatus, User $authUser): Project
    {
        $role = $this->getUserRoleInProject($authUser, $project);

        if ($role !== 'reporter') {
            throw new AuthorizationException('Only the reporter can change the project status.');
        }

        if (!in_array($newStatus, ['active', 'archived'])) {
            throw new Exception('Invalid project status.');
        }

        $project->update(['status' => $newStatus]);
        return $project;
    }

    /**
     * Add a user to the project with a specific role.
     * Default role is "commentator".
     */
    public function addMember(Project $project, User $user, string $role = 'commentator'): void
    {
        $validRoles = ['reporter', 'assignee', 'commentator'];

        if (!in_array($role, $validRoles)) {
            throw new Exception('Invalid role.');
        }

        $project->users()->syncWithoutDetaching([$user->id => ['role' => $role]]);
    }

    /**
     * Remove a user from the project.
     */
    public function removeMember(Project $project, User $user): void
    {
        $project->users()->detach($user->id);
    }

    /**
     * Get all projects where the current user is a member.
     */
    public function getUserProjects(User $authUser)
    {
        return $authUser->projects()->with('users')->orderByDesc('created_at')->get();
    }

    /**
     * Get all active projects.
     */
    public function getActiveProjects()
    {
        return Project::where('status', 'active')->orderByDesc('created_at')->get();
    }

    /**
     * Get a specific project with its members.
     * The user must be a member of the project.
     */
    public function viewProject(int $id, User $authUser): Project
    {
        $project = Project::with('users')->findOrFail($id);

        $this->authorizeMembership($authUser, $project);

        return $project;
    }

    /**
     * Helper: check if the user is a member of the project.
     */
    private function authorizeMembership(User $user, Project $project): void
    {
        if (!$project->users()->where('user_id', $user->id)->exists()) {
            throw new AuthorizationException('You are not a member of this project.');
        }
    }

    /**
     * Helper: get the user role within the project.
     */
    private function getUserRoleInProject(User $user, Project $project): ?string
    {
        return $project->users()
            ->where('user_id', $user->id)
            ->value('role');
    }
}

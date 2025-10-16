<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectStoreRequest;
use App\Http\Requests\ProjectUpdateRequest;
use App\Http\Requests\ProjectUpdateStatusRequest;
use App\Models\Project;
use App\Services\ProjectService;

class ProjectController extends Controller
{
    protected ProjectService $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    /**
     * Get all projects.
     */
    public function index()
    {
        $projects = $this->projectService->viewList();
        return $this->successResponse($projects, 'Projects retrieved successfully.');
    }

    /**
     * Display a specific project.
     */
    public function show(int $projectId)
    {
        $project = $this->projectService->viewProject($projectId);
        return $this->successResponse($project, 'Project retrieved successfully.');
    }

    /**
     * Create a new project.
     */
    public function store(ProjectStoreRequest $request)
    {
        $data = $request->validated();

        // Set creator (if using authentication)
        $data['created_by'] = $data['created_by'] ?? auth()->id() ?? 1;

        $project = $this->projectService->createProject($data);
        return $this->successResponse($project, 'Project created successfully.', 201);
    }

    /**
     * Update an existing project.
     */
    public function update(ProjectUpdateRequest $request, int $id)
    {
        $project = $this->projectService->updateProject($id, $request->validated());
        return $this->successResponse($project, 'Project updated successfully.');
    }

    /**
     * Update the status of a project (active/archived).
     */
    public function updateStatus(ProjectUpdateStatusRequest $request, Project $project)
    {
        $project = $this->projectService->updateStatus($project, $request->status);
        return $this->successResponse($project, 'Project status updated successfully.');
    }

    /**
     * Soft delete a project.
     */
    public function destroy(Project $project)
    {
        $this->projectService->deleteProject($project);
        return response()->json(['message' => 'Project deleted successfully.']);
    }

    /**
     * Restore a soft-deleted project (if SoftDeletes is enabled).
     */
    public function restore(int $id)
    {
        $project = $this->projectService->restoreProject($id);
        return $this->successResponse($project, 'Project restored successfully.');
    }

    /**
     * Permanently delete a soft-deleted project.
     */
    public function forceDelete(int $id)
    {
        $this->projectService->forceDeleteProject($id);
        return $this->successResponse([], 'Project permanently deleted successfully.');
    }

    /**
     * Get popular projects (cached).
     */
    public function popular()
    {
        $projects = $this->projectService->getPopularProjects();
        return $this->successResponse($projects, 'Popular projects retrieved successfully.');
    }

    /**
     * Get all active projects.
     */
    public function active()
    {
        $projects = $this->projectService->getActiveProjects();
        return $this->successResponse($projects, 'Active projects retrieved successfully.');
    }

    /**
     * Get all archived projects.
     */
    public function archived()
    {
        $projects = $this->projectService->getArchivedProjects();
        return $this->successResponse($projects, 'Archived projects retrieved successfully.');
    }
}

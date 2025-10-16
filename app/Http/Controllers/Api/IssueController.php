<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IssueStoreRequest;
use App\Http\Requests\IssueUpdateRequest;
use App\Http\Requests\IssueUpdateStatusRequest;
use App\Models\Issue;
use App\Services\IssueService;

class IssueController extends Controller
{
    protected IssueService $issueService;

    /**
     * IssueController constructor.
     */
    public function __construct(IssueService $issueService)
    {
        $this->issueService = $issueService;
    }

    /**
     * Get all issues for a specific project.
     */
    public function projectIssues($projectId)
    {
        $issues = $this->issueService->getIssuesForProject($projectId, auth()->user());
        return $this->successResponse($issues, 'Project issues retrieved successfully.');
    }

    /**
     * Create a new issue.
     */
    public function store(IssueStoreRequest $request)
    {
        $user = auth()->user();
        $issue = $this->issueService->createIssue($request->validated(), $user);

        return $this->successResponse($issue, 'Issue created successfully.', 201);
    }

    /**
     * Show a specific issue with its comments.
     */
    public function show($id)
    {
        $issue = $this->issueService->showIssueWithComments($id, auth()->user());
        return $this->successResponse($issue, 'Issue details retrieved successfully.');
    }

    /**
     * Update an issue.
     */
    public function update(IssueUpdateRequest $request, Issue $issue)
    {
        $user = auth()->user();
        $issue = $this->issueService->updateIssue($issue, $request->validated(), $user);

        return $this->successResponse($issue, 'Issue updated successfully.');
    }

    /**
     * Delete an issue.
     */
    public function destroy(Issue $issue)
    {
        $user = auth()->user();
        $this->issueService->deleteIssue($issue, $user);

        return $this->successResponse([], 'Issue deleted successfully.');
    }

    /**
     * Change issue status.
     */
    public function changeStatus(IssueUpdateStatusRequest $request, Issue $issue)
    {
        $issue = $this->issueService->changeIssueStatus($issue, $request->status, auth()->user());

        return $this->successResponse($issue, 'Issue status updated successfully.');
    }
}

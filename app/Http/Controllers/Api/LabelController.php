<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LabelStoreRequest;
use App\Http\Requests\LabelUpdateRequest;
use App\Models\Label;
use App\Models\Issue;
use App\Services\LabelService;

class LabelController extends Controller
{
    protected LabelService $labelService;

    public function __construct(LabelService $labelService)
    {
        $this->labelService = $labelService;
    }

    public function index()
    {
        $labels = $this->labelService->getAll();
        return response()->json(['data' => $labels]);
    }

    public function store(LabelStoreRequest $request)
    {
        $label = $this->labelService->create($request->validated());
        return response()->json(['data' => $label, 'message' => 'Label created successfully'], 201);
    }

    public function update(LabelUpdateRequest $request, Label $label)
    {
        $label = $this->labelService->update($label, $request->validated());
        return response()->json(['data' => $label, 'message' => 'Label updated successfully']);
    }

    public function destroy(Label $label)
    {
        $this->labelService->delete($label);
        return response()->json(['message' => 'Label deleted successfully']);
    }

    public function attachToIssue(Issue $issue)
    {
        $labelIds = request()->input('labels', []);
        $issue = $this->labelService->attachToIssue($issue, $labelIds);

        return response()->json(['data' => $issue, 'message' => 'Labels updated for issue successfully']);
    }
}

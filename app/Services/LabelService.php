<?php

namespace App\Services;

use App\Models\Label;
use App\Models\Issue;
use Illuminate\Database\Eloquent\Collection;

class LabelService
{
    public function getAll(): Collection
    {
        return Label::all();
    }

    public function create(array $data): Label
    {
        return Label::create($data);
    }

    public function update(Label $label, array $data): Label
    {
        $label->update($data);
        return $label;
    }

    public function delete(Label $label): void
    {
        $label->delete();
    }

    public function attachToIssue(Issue $issue, array $labelIds): Issue
    {
        $issue->labels()->sync($labelIds);
        return $issue->load('labels');
    }
}

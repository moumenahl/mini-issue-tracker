<?php

namespace Database\Seeders;

use App\Models\Issue;
use App\Models\Label;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class IssueSeeder extends Seeder
{
    public function run(): void
    {
        $issue1 = Issue::create([
            'project_id' => 1,
            'reporter_id' => 1,
            'assignee_id' => 2,
            'title' => 'Login page error',
            'description' => 'Users cannot log in with valid credentials.',
            'status' => 'open',
            'priority' => 'high',
            'code' => strtoupper(Str::random(8)),
        ]);

        $issue2 = Issue::create([
            'project_id' => 1,
            'reporter_id' => 1,
            'assignee_id' => 2,
            'title' => 'Dashboard performance issue',
            'description' => 'Dashboard takes too long to load data.',
            'status' => 'in_progress',
            'priority' => 'medium',
            'code' => strtoupper(Str::random(8)),
        ]);

        // Attach some labels
        $issue1->labels()->attach([1, 4]); // Bug + Critical
        $issue2->labels()->attach([3]);    // Improvement
    }
}

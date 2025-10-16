<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $project = Project::create([
            'name' => 'Bug Tracker System',
            'code' => strtoupper(Str::random(6)),
            'description' => 'Main project for tracking and managing software issues.',
            'status' => 'active',
            'created_by' => 1, // Alice
        ]);

        // Attach users to the project with roles
        DB::table('project_user')->insert([
            ['project_id' => $project->id, 'user_id' => 1, 'role' => 'reporter'],
            ['project_id' => $project->id, 'user_id' => 2, 'role' => 'assignee'],
            ['project_id' => $project->id, 'user_id' => 3, 'role' => 'commentator'],
        ]);
    }
}

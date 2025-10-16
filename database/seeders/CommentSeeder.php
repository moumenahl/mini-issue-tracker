<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Issue;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing users for reference
        $commentator = User::where('email', 'charlie@example.com')->first();
        $assignee = User::where('email', 'bob@example.com')->first();

        // Get an example issue and project
        $issue = Issue::first();
        $project = Project::first();

        // Insert polymorphic comments (commentable_type, commentable_id)
        Comment::insert([
            [
                'user_id' => $commentator->id,
                'content' => 'This issue appears only in the production environment.',
                'commentable_id' => $issue->id,
                'commentable_type' => Issue::class, // polymorphic link
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $assignee->id,
                'content' => 'I deployed a fix, please recheck.',
                'commentable_id' => $issue->id,
                'commentable_type' => Issue::class,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $commentator->id,
                'content' => 'Project setup looks clean and well structured!',
                'commentable_id' => $project->id,
                'commentable_type' => Project::class,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

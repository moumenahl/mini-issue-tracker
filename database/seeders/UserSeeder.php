<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create team members (reporter, assignee, commentator)
        User::insert([
            [
                'name' => 'Alice Reporter',
                'email' => 'alice@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Bob Assignee',
                'email' => 'bob@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Charlie Commentator',
                'email' => 'charlie@example.com',
                'password' => Hash::make('password'),
            ],
        ]);
    }
}

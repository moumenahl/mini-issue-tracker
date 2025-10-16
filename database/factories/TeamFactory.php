<?php

namespace Database\Factories;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeamFactory extends Factory
{
    protected $model = Team::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'description' => fake()->sentence(),
        ];
    }

    public function withUser(User $user = null, string $role = 'member'): static
    {
        return $this->afterCreating(function (Team $team) use ($user, $role) {
            $user ??= User::factory()->create();
            $team->users()->attach($user->id, ['role' => $role]);
        });
    }
}

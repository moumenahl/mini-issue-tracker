<?php

namespace Tests\Unit;

use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use App\Services\ProjectService;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\TestCase;

class ProjectServiceTest extends TestCase
{
    /**
     * A basic unit test example.
     */
   public function test_user_can_create_project_if_authorized()
{
    $user = User::factory()->create();

    Sanctum::actingAs($user); // تسجيل الدخول للمصادقة

    $team = Team::factory()
        ->withUser($user, 'project_manager') // ربطه كـ مدير مشروع
        ->create();

    $data = [
        'team_id' => $team->id,
        'name' => 'مشروع اختبار',
        'description' => 'تفاصيل المشروع',
        'due_date' => now()->addWeek(),
    ];

    $response = $this->postJson('/api/projects', $data);

    $response->assertStatus(201); // تمت بنجاح
}}
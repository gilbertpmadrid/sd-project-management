<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTaskFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_protected_routes(): void
    {
        $this->json('GET', '/api/projects')->assertStatus(401);
    }

    public function test_user_can_create_project(): void
    {
        $user = User::factory()->create(['role' => Role::User]);

        $payload = [
            'title' => 'My Project',
            'description' => 'Desc',
            'deadline' => now()->addWeek()->toDateString(),
        ];

        $this->actingAs($user)->json('POST', '/api/projects', $payload)
            ->assertStatus(201)
            ->assertJsonPath('data.title', 'My Project');

        $this->assertDatabaseHas('projects', [
            'title' => 'My Project',
            'user_id' => $user->id,
        ]);
    }

    public function test_user_can_create_task_in_own_project(): void
    {
        $user = User::factory()->create(['role' => Role::User]);
        $project = Project::factory()->for($user)->create();

        $payload = [
            'title' => 'First task',
            'status' => 'todo',
        ];

        $this->actingAs($user)->json('POST', "/api/projects/{$project->id}/tasks", $payload)
            ->assertStatus(201)
            ->assertJsonPath('data.title', 'First task');

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'title' => 'First task',
        ]);
    }
}

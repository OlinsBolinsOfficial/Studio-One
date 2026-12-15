<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProjectAccessTest extends TestCase
{
    use RefreshDatabase;

    private function userFor(int $clientId): User
    {
        return User::forceCreate([
            'name' => "Editor $clientId",
            'email' => "editor$clientId@example.com",
            'password' => 'password',
            'client_id' => $clientId,
        ]);
    }

    private function projectFor(int $clientId): Project
    {
        return Project::forceCreate(['title' => 'Original', 'client_id' => $clientId]);
    }

    public function test_user_can_edit_own_clients_project(): void
    {
        $client = DB::table('clients')->insertGetId(['name' => 'A']);
        $project = $this->projectFor($client);

        $this->actingAs($this->userFor($client))
            ->put("/projects/{$project->id}", ['title' => 'Changed'])
           ->assertRedirect(route('projects.edit', $project));

        $this->assertDatabaseHas('projects', ['id' => $project->id, 'title' => 'Changed']);
    }

    public function test_user_cannot_edit_another_clients_project(): void
    {
        $own = DB::table('clients')->insertGetId(['name' => 'A']);
        $other = DB::table('clients')->insertGetId(['name' => 'B']);
        $project = $this->projectFor($other);

        $this->actingAs($this->userFor($own))
            ->put("/projects/{$project->id}", ['title' => 'Hacked'])
            ->assertForbidden();

        $this->assertDatabaseHas('projects', ['id' => $project->id, 'title' => 'Original']);
    }
}

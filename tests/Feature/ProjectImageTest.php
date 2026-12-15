<?php

namespace Tests\Feature;

use App\Models\Image;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectImageTest extends TestCase
{
    use RefreshDatabase;

    private function userFor(int $clientId): User
    {
        return User::forceCreate([
            'name' => "Editor $clientId", 'email' => "editor$clientId@example.com",
            'password' => 'password', 'client_id' => $clientId,
        ]);
    }

    public function test_project_can_be_created_without_images(): void
    {
        $client = DB::table('clients')->insertGetId(['name' => 'A']);

        $this->actingAs($this->userFor($client))
            ->post('/projects', ['title' => 'No image'])
            ->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', ['title' => 'No image', 'client_id' => $client]);
        $this->assertDatabaseCount('images', 0);
    }

    public function test_project_can_be_created_with_an_image(): void
    {
        Storage::fake('public');
        $client = DB::table('clients')->insertGetId(['name' => 'A']);

        $this->actingAs($this->userFor($client))
            ->post('/projects', ['title' => 'With image', 'images' => [UploadedFile::fake()->image('a.jpg')]])
            ->assertRedirect(route('projects.index'));

        $image = Image::firstOrFail();
        Storage::disk('public')->assertExists($image->file_path);
    }

    public function test_user_cannot_remove_another_clients_image(): void
    {
        $own = DB::table('clients')->insertGetId(['name' => 'A']);
        $other = DB::table('clients')->insertGetId(['name' => 'B']);
        $project = Project::forceCreate(['title' => 'Theirs', 'client_id' => $other]);
        $image = Image::create(['project_id' => $project->id, 'file_path' => 'images/x.jpg']);

        $this->actingAs($this->userFor($own))
            ->delete("/projects/{$project->id}/images/{$image->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('images', ['id' => $image->id]);
    }
}

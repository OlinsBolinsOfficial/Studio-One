<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    private array $rules = [
        'title' => 'required|max:150',
        'description' => 'nullable|max:2000',
        'images' => 'nullable|array|max:10',
        'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
    ];

    public function index(Request $request)
    {
        $projects = Project::with('images')
            ->where('client_id', $request->user()->client_id)
            ->get();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.form', ['project' => new Project]);
    }

    public function store(Request $request)
    {
        abort_if($request->user()->client_id === null, 403);
        $data = $request->validate($this->rules);

        $project = Project::forceCreate([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'client_id' => $request->user()->client_id,
        ]);
        $this->saveImages($request, $project);

        return redirect()->route('projects.index');
    }

    public function edit(Project $project)
    {
        $project->load('images');

        return view('projects.form', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate($this->rules);
        $project->update(['title' => $data['title'], 'description' => $data['description'] ?? null]);
        $this->saveImages($request, $project);

        return redirect()->route('projects.edit', $project);
    }

    public function destroy(Project $project)
    {
        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->file_path);
        }
        $project->images()->delete();
        $project->delete();

        return redirect()->route('projects.index');
    }

    public function destroyImage(Project $project, Image $image)
    {
        Storage::disk('public')->delete($image->file_path);
        $image->delete();

        return redirect()->route('projects.edit', $project);
    }

    private function saveImages(Request $request, Project $project): void
    {
        foreach ($request->file('images', []) as $file) {
            $project->images()->create([
                'file_path' => $file->store('images', 'public'),
                'alt_text' => $project->title,
            ]);
        }
    }
}

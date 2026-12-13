<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    private array $rules = ['title' => 'required|max:150', 'description' => 'nullable|max:2000'];

    public function index(Request $request)
    {
        // Only the logged-in user's client
        $projects = Project::where('client_id', $request->user()->client_id)->get();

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
        Project::forceCreate($data + ['client_id' => $request->user()->client_id]);

        return redirect()->route('projects.index');
    }

    public function edit(Project $project)
    {
        return view('projects.form', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $project->update($request->validate($this->rules));

        return redirect()->route('projects.index');
    }

    public function destroy(Project $project)
    {
        DB::transaction(function () use ($project) {
            DB::table('images')->where('project_id', $project->id)->delete();
            $project->delete();
        });

        return redirect()->route('projects.index');
    }
}

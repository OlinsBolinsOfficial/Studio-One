@extends('layout')

@section('content')
    <div class="head">
        <h1>Projects</h1>
        <a class="button" href="{{ route('projects.create') }}">Add project</a>
    </div>

    @forelse ($projects as $project)
        <div class="card">
            <h2>{{ $project->title }}</h2>
            <p>{{ $project->description }}</p>
            @if ($project->images->isNotEmpty())
                <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:12px;">
                    @foreach ($project->images as $image)
                        <img src="{{ asset('storage/'.$image->file_path) }}" alt="{{ $image->alt_text }}"
                             style="width:72px; height:72px; object-fit:cover; border-radius:6px; border:1px solid var(--line);">
                    @endforeach
                </div>
            @endif
            <div class="actions">
                <a href="{{ route('projects.edit', $project) }}">Edit</a>
                <form method="POST" action="{{ route('projects.destroy', $project) }}">
                    @csrf
                    @method('DELETE')
                    <button class="link danger" onclick="return confirm('Delete this project?')">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <p class="empty">No projects yet.</p>
    @endforelse
@endsection

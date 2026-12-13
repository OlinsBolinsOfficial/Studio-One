@extends('layout')

@section('content')
    <h1>My projects</h1>
    <p><a href="{{ route('projects.create') }}">Add project</a></p>
    <ul>
        @forelse ($projects as $project)
            <li>
                <strong>{{ $project->title }}</strong><br>
                {{ $project->description }}<br>
                <a href="{{ route('projects.edit', $project) }}">Edit</a>
                <form method="POST" action="{{ route('projects.destroy', $project) }}">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Delete this project?')">Delete</button>
                </form>
            </li>
        @empty
            <li>No projects yet.</li>
        @endforelse
    </ul>
@endsection

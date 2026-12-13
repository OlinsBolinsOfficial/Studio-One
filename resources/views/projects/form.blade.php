@extends('layout')

@section('content')
    <h1>{{ $project->exists ? 'Edit project' : 'New project' }}</h1>
    <form method="POST" action="{{ $project->exists ? route('projects.update', $project) : route('projects.store') }}">
        @csrf
        @if ($project->exists)
            @method('PUT')
        @endif
        <label>Title <input name="title" value="{{ old('title', $project->title) }}" required maxlength="150"></label>
        <label>Description <textarea name="description" rows="4">{{ old('description', $project->description) }}</textarea></label>
        <button>Save</button>
    </form>
    <p><a href="{{ route('projects.index') }}">Back</a></p>
@endsection

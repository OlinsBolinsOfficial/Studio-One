@extends('layout')

@section('content')
    <h1>{{ $project->exists ? 'Edit project' : 'New project' }}</h1>
    <form method="POST" enctype="multipart/form-data"
          action="{{ $project->exists ? route('projects.update', $project) : route('projects.store') }}">
        @csrf
        @if ($project->exists)
            @method('PUT')
        @endif
        <label>Title
            <input name="title" value="{{ old('title', $project->title) }}" required maxlength="150">
        </label>
        <label>Description
            <textarea name="description" rows="5">{{ old('description', $project->description) }}</textarea>
        </label>
        <label>Images
            <input type="file" name="images[]" accept="image/png,image/jpeg,image/webp" multiple>
        </label>
        <div class="row">
            <button>Save</button>
            <a class="button ghost" href="{{ route('projects.index') }}">Cancel</a>
        </div>
    </form>

    @if ($project->exists && $project->images->isNotEmpty())
        <h2 style="font-size:16px; margin:32px 0 12px;">Current images</h2>
        <div style="display:flex; flex-wrap:wrap; gap:16px;">
            @foreach ($project->images as $image)
                <div>
                    <img src="{{ asset('storage/'.$image->file_path) }}" alt="{{ $image->alt_text }}"
                         style="display:block; width:120px; height:120px; object-fit:cover; border-radius:8px; border:1px solid var(--line);">
                    <form method="POST" action="{{ route('projects.images.destroy', [$project, $image]) }}">
                        @csrf
                        @method('DELETE')
                        <button class="link danger" style="margin-top:6px;">Remove</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
@endsection

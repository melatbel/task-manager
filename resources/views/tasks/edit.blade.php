@extends('layouts.app')

@section('content')
    <div class="card card-narrow">
        <div class="card-header card-header-split">
            <span>Edit task</span>
            <span class="badge">{{ $task->project->name }}</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.update', $task) }}">
                @csrf
                @method('PUT')

                <div class="field">
                    <label for="name">Task name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $task->name) }}" maxlength="255" required
                           autofocus class="form-control">
                    @error('name')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <dl class="meta">
                    <div>
                        <dt>Priority</dt>
                        <dd>{{ $task->priority }}</dd>
                    </div>
                    <div>
                        <dt>Created</dt>
                        <dd>{{ $task->created_at->format('d M Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt>Updated</dt>
                        <dd>{{ $task->updated_at->format('d M Y H:i') }}</dd>
                    </div>
                </dl>

                <div class="form-actions">
                    <a href="{{ route('tasks.index', ['project' => $task->project_id]) }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
@endsection

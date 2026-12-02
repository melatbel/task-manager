@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">Edit task</div>
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.update', $task) }}">
                @csrf
                @method('PUT')
                <div class="form-row">
                    <label for="name">Task name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $task->name) }}" maxlength="255" required
                           class="form-control form-grow">
                </div>
                @error('name')
                    <p class="text-danger">{{ $message }}</p>
                @enderror

                <div class="form-row">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('tasks.index', ['project' => $task->project_id]) }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">Projects</div>
        <div class="card-body">
            <form method="GET" action="{{ route('tasks.index') }}" class="form-row">
                <label for="project">Select project</label>
                <select id="project" name="project" class="form-control form-grow" onchange="this.form.submit()">
                    @forelse ($projects as $item)
                        <option value="{{ $item->id }}" @selected($project?->is($item))>{{ $item->name }}</option>
                    @empty
                        <option>No projects yet</option>
                    @endforelse
                </select>
            </form>

            <form method="POST" action="{{ route('projects.store') }}" class="form-row">
                @csrf
                <label for="project-name">New project</label>
                <input id="project-name" type="text" name="name" value="{{ old('name') }}" maxlength="255" required
                       class="form-control form-grow">
                <button type="submit" class="btn btn-primary">Add project</button>
            </form>
            @error('name')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
    </div>

    @if ($project)
        <div class="card">
            <div class="card-header">Tasks &ndash; {{ $project->name }}</div>
            <div class="card-body">
                <form method="POST" action="{{ route('tasks.store') }}" class="form-row">
                    @csrf
                    <input type="hidden" name="project_id" value="{{ $project->id }}">
                    <label for="task-name">New task</label>
                    <input id="task-name" type="text" name="name" maxlength="255" required class="form-control form-grow">
                    <button type="submit" class="btn btn-primary">Add task</button>
                </form>
                @error('name')
                    <p class="text-danger">{{ $message }}</p>
                @enderror

                @if ($tasks->isEmpty())
                    <p class="empty">No tasks in this project yet.</p>
                @else
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="col-handle"></th>
                                <th class="col-priority">Priority</th>
                                <th>Task</th>
                                <th class="col-date">Created</th>
                                <th class="col-date">Updated</th>
                                <th class="col-actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="task-list" data-url="{{ route('tasks.reorder') }}" data-project="{{ $project->id }}">
                            @foreach ($tasks as $task)
                                <tr data-id="{{ $task->id }}">
                                    <td class="col-handle drag-handle" title="Drag to reorder">&#9776;</td>
                                    <td class="priority">#{{ $task->priority }}</td>
                                    <td>{{ $task->name }}</td>
                                    <td class="col-date">{{ $task->created_at->format('d M Y H:i') }}</td>
                                    <td class="col-date">{{ $task->updated_at->format('d M Y H:i') }}</td>
                                    <td class="col-actions">
                                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                              onsubmit="return confirm('Delete this task?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <p class="hint">Drag a row by the &#9776; handle to change its priority. #1 is the highest.</p>
                @endif
            </div>
        </div>
    @else
        <p class="empty">Create a project to start adding tasks.</p>
    @endif
@endsection

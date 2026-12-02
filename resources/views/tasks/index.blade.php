@extends('layouts.app')

@section('content')
    <div class="mb-6 grid gap-4 sm:grid-cols-2">
        <form method="GET" action="{{ route('tasks.index') }}" class="rounded-lg bg-white p-4 shadow-sm">
            <label for="project" class="mb-1 block text-sm font-medium">Project</label>
            <select id="project" name="project" onchange="this.form.submit()"
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                @forelse ($projects as $item)
                    <option value="{{ $item->id }}" @selected($project?->is($item))>{{ $item->name }}</option>
                @empty
                    <option>No projects yet</option>
                @endforelse
            </select>
        </form>

        <form method="POST" action="{{ route('projects.store') }}" class="rounded-lg bg-white p-4 shadow-sm">
            @csrf
            <label for="project-name" class="mb-1 block text-sm font-medium">New project</label>
            <div class="flex gap-2">
                <input id="project-name" type="text" name="name" value="{{ old('name') }}" maxlength="255" required
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                <button type="submit" class="rounded-md bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
                    Add
                </button>
            </div>
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </form>
    </div>

    @if ($project)
        <form method="POST" action="{{ route('tasks.store') }}" class="mb-6 rounded-lg bg-white p-4 shadow-sm">
            @csrf
            <input type="hidden" name="project_id" value="{{ $project->id }}">
            <label for="task-name" class="mb-1 block text-sm font-medium">New task in {{ $project->name }}</label>
            <div class="flex gap-2">
                <input id="task-name" type="text" name="name" maxlength="255" required
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                <button type="submit" class="whitespace-nowrap rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                    Add task
                </button>
            </div>
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </form>

        @if ($tasks->isEmpty())
            <p class="rounded-lg bg-white p-6 text-center text-sm text-slate-500 shadow-sm">
                No tasks in this project yet.
            </p>
        @else
            <p class="mb-2 text-sm text-slate-500">Drag the handle to change the priority.</p>

            <ul id="task-list" data-url="{{ route('tasks.reorder') }}" data-project="{{ $project->id }}" class="space-y-2">
                @foreach ($tasks as $task)
                    <li data-id="{{ $task->id }}" class="flex items-center gap-3 rounded-lg bg-white p-4 shadow-sm">
                        <span class="drag-handle cursor-grab touch-none select-none text-xl text-slate-400">&#x2630;</span>
                        <span class="priority w-10 shrink-0 text-sm font-semibold text-indigo-600">#{{ $task->priority }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium">{{ $task->name }}</p>
                            <p class="text-xs text-slate-500">
                                Created {{ $task->created_at->format('d M Y H:i') }}
                                &middot; Updated {{ $task->updated_at->format('d M Y H:i') }}
                            </p>
                        </div>
                        <a href="{{ route('tasks.edit', $task) }}" class="text-sm text-indigo-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                              onsubmit="return confirm('Delete this task?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:underline">Delete</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    @else
        <p class="rounded-lg bg-white p-6 text-center text-sm text-slate-500 shadow-sm">
            Create a project to start adding tasks.
        </p>
    @endif
@endsection

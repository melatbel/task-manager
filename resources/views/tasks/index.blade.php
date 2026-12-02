@extends('layouts.app')

@section('content')
    <section class="rounded-2xl bg-white p-5 shadow-lg shadow-slate-200/70 ring-1 ring-slate-100">
        <div class="grid gap-4 sm:grid-cols-2">
            <form method="GET" action="{{ route('tasks.index') }}">
                <label for="project" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Project</label>
                <select id="project" name="project" onchange="this.form.submit()"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    @forelse ($projects as $item)
                        <option value="{{ $item->id }}" @selected($project?->is($item))>{{ $item->name }}</option>
                    @empty
                        <option>No projects yet</option>
                    @endforelse
                </select>
            </form>

            <form method="POST" action="{{ route('projects.store') }}">
                @csrf
                <label for="project-name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">New project</label>
                <div class="flex gap-2">
                    <input id="project-name" type="text" name="name" value="{{ old('name') }}" maxlength="255" required placeholder="Project name"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    <button type="submit" class="whitespace-nowrap rounded-lg bg-slate-800 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-700">
                        Add
                    </button>
                </div>
                @error('name')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </form>
        </div>
    </section>

    @if ($project)
        <section class="mt-6">
            <form method="POST" action="{{ route('tasks.store') }}" class="flex gap-2">
                @csrf
                <input type="hidden" name="project_id" value="{{ $project->id }}">
                <input type="text" name="name" maxlength="255" required placeholder="Add a task to {{ $project->name }}..."
                       aria-label="Task name"
                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <button type="submit" class="whitespace-nowrap rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                    Add task
                </button>
            </form>
            @error('name')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </section>

        <section class="mt-8">
            <div class="mb-3 flex items-end justify-between">
                <h2 class="text-lg font-semibold">{{ $project->name }}</h2>
                <span class="text-sm text-slate-500">{{ $tasks->count() }} {{ Str::plural('task', $tasks->count()) }}</span>
            </div>

            @if ($tasks->isEmpty())
                <div class="rounded-2xl border-2 border-dashed border-slate-300 px-6 py-12 text-center">
                    <p class="font-medium text-slate-600">Nothing to do yet</p>
                    <p class="mt-1 text-sm text-slate-500">Add your first task above.</p>
                </div>
            @else
                <ul id="task-list" data-url="{{ route('tasks.reorder') }}" data-project="{{ $project->id }}" class="space-y-2.5">
                    @foreach ($tasks as $task)
                        <li data-id="{{ $task->id }}"
                            class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-3.5 shadow-sm transition hover:border-indigo-200">
                            <span class="drag-handle cursor-grab touch-none select-none rounded-md p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600" title="Drag to reorder">
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M7 4a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm0 6a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm-1.5 7.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3ZM16 4a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm-1.5 7.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3ZM16 16a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z"/></svg>
                            </span>
                            <span class="priority w-12 shrink-0 rounded-full bg-indigo-50 py-1 text-center text-sm font-bold text-indigo-600">#{{ $task->priority }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-medium">{{ $task->name }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    Created {{ $task->created_at->format('d M Y, H:i') }}
                                    <span class="mx-1 text-slate-300">|</span>
                                    Updated {{ $task->updated_at->format('d M Y, H:i') }}
                                </p>
                            </div>
                            <a href="{{ route('tasks.edit', $task) }}" title="Edit"
                               class="rounded-lg p-2 text-slate-500 transition hover:bg-indigo-50 hover:text-indigo-600">
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M13.6 2.9a2 2 0 0 1 2.8 2.8l-.9.9-2.8-2.8.9-.9ZM11.3 5.2 3 13.5V17h3.5l8.3-8.3-3.5-3.5Z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Delete"
                                        class="rounded-lg p-2 text-slate-500 transition hover:bg-red-50 hover:text-red-600">
                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd"/></svg>
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-3 text-center text-xs text-slate-400">Drag the handle on the left to change a task's priority.</p>
            @endif
        </section>
    @else
        <div class="mt-6 rounded-2xl border-2 border-dashed border-slate-300 px-6 py-12 text-center">
            <p class="font-medium text-slate-600">No projects yet</p>
            <p class="mt-1 text-sm text-slate-500">Create a project above to start adding tasks.</p>
        </div>
    @endif
@endsection

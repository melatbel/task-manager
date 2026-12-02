@extends('layouts.app')

@section('content')
    <form method="POST" action="{{ route('tasks.update', $task) }}"
          class="rounded-2xl bg-white p-6 shadow-lg shadow-slate-200/70 ring-1 ring-slate-100">
        @csrf
        @method('PUT')
        <h2 class="mb-4 text-lg font-semibold">Edit task</h2>

        <label for="name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Task name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $task->name) }}" maxlength="255" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        @error('name')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div class="mt-6 flex items-center gap-4">
            <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-500">
                Save changes
            </button>
            <a href="{{ route('tasks.index', ['project' => $task->project_id]) }}" class="text-sm text-slate-600 hover:underline">
                Cancel
            </a>
        </div>
    </form>
@endsection

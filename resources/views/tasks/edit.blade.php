@extends('layouts.app')

@section('content')
    <form method="POST" action="{{ route('tasks.update', $task) }}" class="rounded-lg bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <label for="name" class="mb-1 block text-sm font-medium">Task name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $task->name) }}" maxlength="255" required
               class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div class="mt-4 flex items-center gap-4">
            <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                Save
            </button>
            <a href="{{ route('tasks.index', ['project' => $task->project_id]) }}" class="text-sm text-slate-600 hover:underline">
                Cancel
            </a>
        </div>
    </form>
@endsection

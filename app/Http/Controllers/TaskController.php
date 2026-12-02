<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::orderBy('name')->get();
        $project = $projects->firstWhere('id', $request->integer('project')) ?? $projects->first();

        return view('tasks.index', [
            'projects' => $projects,
            'project' => $project,
            'tasks' => $project ? $project->tasks()->byPriority()->get() : collect(),
        ]);
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $project = Project::findOrFail($request->validated('project_id'));

        $project->tasks()->create([
            'name' => $request->validated('name'),
            'priority' => $project->tasks()->max('priority') + 1,
        ]);

        return redirect()
            ->route('tasks.index', ['project' => $project->id])
            ->with('status', 'Task created.');
    }

    public function edit(Task $task): View
    {
        return view('tasks.edit', ['task' => $task]);
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $task->update($request->validated());

        return redirect()
            ->route('tasks.index', ['project' => $task->project_id])
            ->with('status', 'Task updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        DB::transaction(function () use ($task) {
            $task->delete();

            Task::withoutTimestamps(function () use ($task) {
                Task::where('project_id', $task->project_id)
                    ->where('priority', '>', $task->priority)
                    ->decrement('priority');
            });
        });

        return redirect()
            ->route('tasks.index', ['project' => $task->project_id])
            ->with('status', 'Task deleted.');
    }
}

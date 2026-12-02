<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReorderTasksRequest;
use App\Models\Task;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class TaskReorderController extends Controller
{
    public function __invoke(ReorderTasksRequest $request): Response
    {
        DB::transaction(function () use ($request) {
            Task::withoutTimestamps(function () use ($request) {
                foreach ($request->validated('tasks') as $position => $id) {
                    Task::where('project_id', $request->validated('project_id'))
                        ->whereKey($id)
                        ->update(['priority' => $position + 1]);
                }
            });
        });

        return response()->noContent();
    }
}

<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_to_tasks(): void
    {
        $this->get('/')->assertRedirect('/tasks');
    }

    public function test_tasks_page_lists_tasks_of_the_selected_project_only(): void
    {
        $work = Project::factory()->create();
        $home = Project::factory()->create();
        Task::factory()->for($work)->create(['name' => 'Write report', 'priority' => 1]);
        Task::factory()->for($home)->create(['name' => 'Buy milk', 'priority' => 1]);

        $this->get(route('tasks.index', ['project' => $work->id]))
            ->assertOk()
            ->assertSee('Write report')
            ->assertDontSee('Buy milk');
    }

    public function test_tasks_are_created_at_the_bottom_of_the_project(): void
    {
        $project = Project::factory()->create();

        $this->post(route('tasks.store'), ['project_id' => $project->id, 'name' => 'First']);
        $this->post(route('tasks.store'), ['project_id' => $project->id, 'name' => 'Second']);

        $this->assertSame(1, Task::where('name', 'First')->value('priority'));
        $this->assertSame(2, Task::where('name', 'Second')->value('priority'));
    }

    public function test_priority_starts_from_one_in_every_project(): void
    {
        $first = Project::factory()->create();
        $second = Project::factory()->create();
        Task::factory()->for($first)->create(['priority' => 1]);

        $this->post(route('tasks.store'), ['project_id' => $second->id, 'name' => 'Other']);

        $this->assertSame(1, Task::where('name', 'Other')->value('priority'));
    }

    public function test_task_name_is_required(): void
    {
        $project = Project::factory()->create();

        $this->post(route('tasks.store'), ['project_id' => $project->id, 'name' => ''])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_task_can_be_edited(): void
    {
        $task = Task::factory()->create(['name' => 'Old name', 'priority' => 1]);

        $this->put(route('tasks.update', $task), ['name' => 'New name'])
            ->assertRedirect(route('tasks.index', ['project' => $task->project_id]));

        $this->assertSame('New name', $task->fresh()->name);
        $this->assertSame(1, $task->fresh()->priority);
    }

    public function test_deleting_a_task_closes_the_gap_in_priorities(): void
    {
        $project = Project::factory()->create();
        $first = Task::factory()->for($project)->create(['priority' => 1]);
        $second = Task::factory()->for($project)->create(['priority' => 2]);
        $third = Task::factory()->for($project)->create(['priority' => 3]);

        $this->delete(route('tasks.destroy', $second));

        $this->assertModelMissing($second);
        $this->assertSame(1, $first->fresh()->priority);
        $this->assertSame(2, $third->fresh()->priority);
    }

    public function test_tasks_can_be_reordered(): void
    {
        $project = Project::factory()->create();
        $first = Task::factory()->for($project)->create(['priority' => 1]);
        $second = Task::factory()->for($project)->create(['priority' => 2]);
        $third = Task::factory()->for($project)->create(['priority' => 3]);

        $this->patch(route('tasks.reorder'), [
            'project_id' => $project->id,
            'tasks' => [$third->id, $first->id, $second->id],
        ])->assertNoContent();

        $this->assertSame(1, $third->fresh()->priority);
        $this->assertSame(2, $first->fresh()->priority);
        $this->assertSame(3, $second->fresh()->priority);
    }

    public function test_reordering_does_not_touch_tasks_of_other_projects(): void
    {
        $project = Project::factory()->create();
        $other = Task::factory()->create(['priority' => 7]);
        $task = Task::factory()->for($project)->create(['priority' => 1]);

        $this->patchJson(route('tasks.reorder'), [
            'project_id' => $project->id,
            'tasks' => [$other->id, $task->id],
        ])->assertNoContent();

        $this->assertSame(7, $other->fresh()->priority);
        $this->assertSame(2, $task->fresh()->priority);
    }

    public function test_reorder_rejects_unknown_tasks(): void
    {
        $project = Project::factory()->create();

        $this->patchJson(route('tasks.reorder'), [
            'project_id' => $project->id,
            'tasks' => [999],
        ])->assertUnprocessable();
    }

    public function test_project_can_be_created_and_names_are_unique(): void
    {
        $this->post(route('projects.store'), ['name' => 'Garden'])->assertRedirect();
        $this->assertDatabaseHas('projects', ['name' => 'Garden']);

        $this->post(route('projects.store'), ['name' => 'Garden'])->assertSessionHasErrors('name', null, 'project');
    }
}

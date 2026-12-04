<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_task_can_be_added_listed_toggled_and_deleted(): void
    {
        $this->post('/tasks', ['title' => 'Learn routing'])->assertRedirect('/');
        $this->get('/')->assertOk()->assertSee('Learn routing');

        $task = Task::sole();
        $this->patch("/tasks/{$task->id}")->assertRedirect('/');
        $this->assertTrue($task->fresh()->is_done);

        $this->delete("/tasks/{$task->id}")->assertRedirect('/');
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_an_empty_or_too_long_title_is_rejected(): void
    {
        $this->post('/tasks', ['title' => ''])->assertSessionHasErrors('title');
        $this->post('/tasks', ['title' => str_repeat('a', 256)])->assertSessionHasErrors('title');
        $this->assertDatabaseCount('tasks', 0);
    }
}

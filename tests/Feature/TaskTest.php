<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test keep-alive ping route.
     */
    public function test_ping_route(): void
    {
        $response = $this->get('/ping');

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'OK',
        ]);
    }

    /**
     * Test dashboard index route.
     */
    public function test_dashboard_route(): void
    {
        // Create some tasks in the database
        Task::create([
            'title' => 'Test Task 1',
            'description' => 'Test Description 1',
            'priority' => 'High',
            'status' => 'To-Do',
        ]);

        Task::create([
            'title' => 'Test Task 2',
            'description' => 'Test Description 2',
            'priority' => 'Medium',
            'status' => 'In Progress',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Test Task 1');
        $response->assertSee('Test Task 2');
        $response->assertSee('High');
        $response->assertSee('Medium');
    }

    /**
     * Test updating a task.
     */
    public function test_task_update_route(): void
    {
        $task = Task::create([
            'title' => 'Initial Task',
            'description' => 'Initial Description',
            'priority' => 'Low',
            'status' => 'To-Do',
        ]);

        $response = $this->patch("/tasks/{$task->id}", [
            'status' => 'In Progress',
        ]);

        $response->assertRedirect();
        
        $task->refresh();
        $this->assertEquals('In Progress', $task->status);
    }

    /**
     * Test deleting a task.
     */
    public function test_task_delete_route(): void
    {
        $task = Task::create([
            'title' => 'Task to delete',
            'description' => 'To delete description',
            'priority' => 'High',
            'status' => 'Done',
        ]);

        $response = $this->delete("/tasks/{$task->id}");

        $response->assertRedirect();
        
        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }
}

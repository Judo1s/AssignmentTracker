<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_assignments()
    {
        $user = User::factory()->create();
        $assignment = Assignment::create([
            'user_id' => $user->id,
            'title' => 'Test Assignment',
            'course_code' => 'CS101',
            'due_date' => now()->addDays(2),
            'priority' => 'High',
            'status' => 'To Do',
            'description' => 'Test Description'
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Test Assignment');
        $response->assertSee('CS101');
    }

    public function test_user_can_create_assignment()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/assignments', [
            'title' => 'New Assignment',
            'course_code' => 'MATH200',
            'due_date' => now()->addWeek()->format('Y-m-d'),
            'priority' => 'Medium',
            'description' => 'Math Homework'
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('assignments', [
            'title' => 'New Assignment',
            'user_id' => $user->id
        ]);
    }

    public function test_user_can_update_assignment()
    {
        $user = User::factory()->create();
        $assignment = Assignment::create([
            'user_id' => $user->id,
            'title' => 'Old Title',
            'course_code' => 'CS101',
            'due_date' => now()->addDays(2),
            'priority' => 'High',
            'status' => 'To Do'
        ]);

        $response = $this->actingAs($user)->putJson("/assignments/{$assignment->id}", [
            'title' => 'New Title',
            'status' => 'In Progress'
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('assignments', [
            'id' => $assignment->id,
            'title' => 'New Title',
            'status' => 'In Progress'
        ]);
    }

    public function test_user_can_delete_assignment()
    {
        $user = User::factory()->create();
        $assignment = Assignment::create([
            'user_id' => $user->id,
            'title' => 'To Delete',
            'course_code' => 'CS101',
            'due_date' => now()->addDays(2),
            'priority' => 'High',
            'status' => 'To Do'
        ]);

        $response = $this->actingAs($user)->deleteJson("/assignments/{$assignment->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('assignments', [
            'id' => $assignment->id
        ]);
    }

    public function test_user_cannot_access_others_assignments()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $assignment = Assignment::create([
            'user_id' => $user1->id,
            'title' => 'User1 Assignment',
            'course_code' => 'CS101',
            'due_date' => now()->addDays(2),
            'priority' => 'High',
            'status' => 'To Do'
        ]);

        $response = $this->actingAs($user2)->putJson("/assignments/{$assignment->id}", [
            'title' => 'Hacked Title'
        ]);

        $response->assertStatus(404); // Or 403 depending on implementation, here we used findOrFail() on user relationship so it returns 404

        $this->assertDatabaseHas('assignments', [
            'id' => $assignment->id,
            'title' => 'User1 Assignment'
        ]);
    }
}

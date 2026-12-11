<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStudentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_read_update_and_delete_a_student(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.students.store'), [
                'name' => 'Test Student',
                'email' => 'student@example.com',
            ])
            ->assertRedirect(route('admin.students'));

        $student = User::query()->where('email', 'student@example.com')->firstOrFail();
        $this->assertSame('student', $student->role);

        $this->actingAs($admin)
            ->get(route('admin.students'))
            ->assertOk()
            ->assertSee('Test Student')
            ->assertSee(
                'data-update-route="' . route('admin.students.update', ['user' => '__STUDENT_ID__']) . '"',
                false,
            );

        $this->actingAs($admin)
            ->patch(route('admin.students.update', $student), [
                'name' => 'Updated Student',
                'email' => 'updated@example.com',
            ])
            ->assertRedirect(route('admin.students'));

        $this->assertDatabaseHas('User', [
            'id' => $student->id,
            'name' => 'Updated Student',
            'email' => 'updated@example.com',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.students.delete', $student))
            ->assertRedirect(route('admin.students'));

        $this->assertDatabaseMissing('User', ['id' => $student->id]);
    }
}

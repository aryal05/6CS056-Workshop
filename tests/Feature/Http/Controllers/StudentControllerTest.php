<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Student;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_renders_students_with_shared_navigation_and_footer(): void
    {
        Student::factory()->create(['name' => 'Aisha Khan']);

        $response = $this->get(route('students.index'));

        $response
            ->assertOk()
            ->assertSee('Aisha Khan')
            ->assertSee('Training Institute')
            ->assertSee('Courses')
            ->assertSee('Training Institute Management System');
    }

    public function test_create_renders_the_shared_student_form(): void
    {
        $response = $this->get(route('students.create'));

        $response
            ->assertOk()
            ->assertSee('Create Student')
            ->assertSee('Date of Birth');
    }

    public function test_valid_payload_creates_student_and_redirects_to_list(): void
    {
        $payload = [
            'name' => 'Daniel Smith',
            'email' => 'daniel@example.com',
            'phone' => '07123456789',
            'address' => 'Wolverhampton',
            'date_of_birth' => '2001-09-23',
        ];

        $response = $this->post(route('students.store'), $payload);

        $response
            ->assertRedirectToRoute('students.index')
            ->assertSessionHas('success', 'Student Daniel Smith created successfully!');
        $this->assertDatabaseHas('students', [
            ...$payload,
            'date_of_birth' => '2001-09-23 00:00:00',
        ]);
    }

    public function test_empty_payload_returns_required_field_errors_without_creating_student(): void
    {
        $response = $this->from(route('students.create'))
            ->post(route('students.store'), []);

        $response
            ->assertRedirect(route('students.create'))
            ->assertInvalid(['name', 'email', 'phone'])
            ->assertSessionHasErrors([
                'name' => 'The name field is required.',
                'email' => 'The email field is required.',
                'phone' => 'The phone field is required.',
            ]);
        $this->assertDatabaseCount('students', 0);
    }

    public function test_duplicate_email_returns_validation_error_without_creating_student(): void
    {
        Student::factory()->create(['email' => 'existing@example.com']);

        $response = $this->post(route('students.store'), [
            'name' => 'Second Student',
            'email' => 'existing@example.com',
            'phone' => '07123456780',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'The email has already been taken.',
        ]);
        $this->assertDatabaseCount('students', 1);
    }

    public function test_show_renders_student_details_and_calculated_age(): void
    {
        $this->travelTo('2026-11-29');
        $student = Student::factory()->create([
            'name' => 'Priya Patel',
            'date_of_birth' => '2000-11-20',
        ]);

        $response = $this->get(route('students.show', $student));

        $response
            ->assertOk()
            ->assertSee('Priya Patel')
            ->assertSee('20 Nov 2000')
            ->assertSee('26');
    }

    public function test_edit_renders_existing_student_values(): void
    {
        $student = Student::factory()->create([
            'name' => 'Existing Student',
            'email' => 'existing@example.com',
        ]);

        $response = $this->get(route('students.edit', $student));

        $response
            ->assertOk()
            ->assertSee('Existing Student')
            ->assertSee('existing@example.com');
    }

    public function test_valid_payload_updates_student_while_retaining_same_email(): void
    {
        $student = Student::factory()->create(['email' => 'same@example.com']);
        $payload = [
            'name' => 'Updated Student',
            'email' => 'same@example.com',
            'phone' => '07000000000',
            'address' => 'Birmingham',
            'date_of_birth' => '2002-04-15',
        ];

        $response = $this->put(route('students.update', $student), $payload);

        $response
            ->assertRedirectToRoute('students.show', $student)
            ->assertSessionHas('success', 'Student updated successfully!');
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            ...$payload,
            'date_of_birth' => '2002-04-15 00:00:00',
        ]);
    }

    public function test_destroy_deletes_student_and_redirects_to_list(): void
    {
        $student = Student::factory()->create();

        $response = $this->delete(route('students.destroy', $student));

        $response
            ->assertRedirectToRoute('students.index')
            ->assertSessionHas('success', 'Student deleted successfully!');
        $this->assertModelMissing($student);
    }

    public function test_missing_student_returns_not_found(): void
    {
        $response = $this->get(route('students.show', 9999));

        $response->assertNotFound();
    }

    public function test_index_escapes_student_supplied_html(): void
    {
        Student::factory()->create([
            'name' => '<script>alert("student")</script>',
        ]);

        $response = $this->get(route('students.index'));

        $response
            ->assertOk()
            ->assertSeeText('<script>alert("student")</script>')
            ->assertDontSee('<script>alert("student")</script>', false);
    }
}

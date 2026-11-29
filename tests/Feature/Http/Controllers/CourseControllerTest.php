<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Course;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CourseControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_renders_courses_and_the_shared_layout(): void
    {
        Course::factory()->create([
            'name' => 'Web Development',
            'duration' => 12,
        ]);

        $response = $this->get(route('courses.index'));

        $response
            ->assertOk()
            ->assertSee('Web Development')
            ->assertSee('12 weeks')
            ->assertSee('Students')
            ->assertSee('Training Institute Management System');
    }

    public function test_create_renders_the_shared_course_form(): void
    {
        $response = $this->get(route('courses.create'));

        $response
            ->assertOk()
            ->assertSee('Create Course')
            ->assertSee('Difficulty')
            ->assertSee('Active');
    }

    public function test_valid_payload_creates_course_and_redirects_to_list(): void
    {
        $payload = [
            'name' => 'Database Design',
            'description' => 'Relational database principles.',
            'duration' => 10,
            'fee' => 950.50,
            'difficulty' => 'Medium',
            'is_active' => true,
        ];

        $response = $this->post(route('courses.store'), $payload);

        $response
            ->assertRedirectToRoute('courses.index')
            ->assertSessionHas('success', 'Course Database Design created successfully!');
        $this->assertDatabaseHas('courses', $payload);
    }

    public function test_empty_payload_returns_required_field_errors_without_creating_course(): void
    {
        $response = $this->from(route('courses.create'))
            ->post(route('courses.store'), []);

        $response
            ->assertRedirect(route('courses.create'))
            ->assertInvalid(['name', 'duration', 'fee', 'difficulty', 'is_active'])
            ->assertSessionHasErrors([
                'name' => 'The name field is required.',
                'duration' => 'The duration field is required.',
                'fee' => 'The fee field is required.',
                'difficulty' => 'The difficulty field is required.',
                'is_active' => 'The is active field is required.',
            ]);
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_invalid_course_values_return_validation_errors_without_creating_course(): void
    {
        $response = $this->post(route('courses.store'), [
            'name' => 'Invalid Course',
            'duration' => 0,
            'fee' => -1,
            'difficulty' => 'Expert',
            'is_active' => 'sometimes',
        ]);

        $response->assertInvalid(['duration', 'fee', 'difficulty', 'is_active']);
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_show_renders_course_details(): void
    {
        $course = Course::factory()->create([
            'name' => 'Software Engineering',
            'description' => 'Development processes and testing.',
            'duration' => 14,
            'fee' => 1500,
            'difficulty' => 'Hard',
            'is_active' => true,
        ]);

        $response = $this->get(route('courses.show', $course));

        $response
            ->assertOk()
            ->assertSee('Software Engineering')
            ->assertSee('Development processes and testing.')
            ->assertSee('14 weeks')
            ->assertSee('Hard')
            ->assertSee('Yes');
    }

    public function test_edit_renders_existing_course_values(): void
    {
        $course = Course::factory()->create([
            'name' => 'Existing Course',
            'difficulty' => 'Medium',
        ]);

        $response = $this->get(route('courses.edit', $course));

        $response
            ->assertOk()
            ->assertSee('Existing Course')
            ->assertSee('value="Medium"', false);
    }

    public function test_valid_payload_updates_course(): void
    {
        $course = Course::factory()->create();
        $payload = [
            'name' => 'Updated Course',
            'description' => 'Updated description.',
            'duration' => 8,
            'fee' => 700,
            'difficulty' => 'Easy',
            'is_active' => false,
        ];

        $response = $this->put(route('courses.update', $course), $payload);

        $response
            ->assertRedirectToRoute('courses.show', $course)
            ->assertSessionHas('success', 'Course updated successfully!');
        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            ...$payload,
        ]);
    }

    public function test_destroy_deletes_course_and_redirects_to_list(): void
    {
        $course = Course::factory()->create();

        $response = $this->delete(route('courses.destroy', $course));

        $response
            ->assertRedirectToRoute('courses.index')
            ->assertSessionHas('success', 'Course deleted successfully!');
        $this->assertModelMissing($course);
    }

    public function test_missing_course_returns_not_found(): void
    {
        $response = $this->get(route('courses.show', 9999));

        $response->assertNotFound();
    }

    public function test_index_escapes_course_supplied_html(): void
    {
        Course::factory()->create([
            'name' => '<script>alert("course")</script>',
        ]);

        $response = $this->get(route('courses.index'));

        $response
            ->assertOk()
            ->assertSeeText('<script>alert("course")</script>')
            ->assertDontSee('<script>alert("course")</script>', false);
    }
}

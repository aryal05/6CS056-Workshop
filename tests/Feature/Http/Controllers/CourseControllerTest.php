<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CourseControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_unauthenticated_request_redirects_to_login(): void
    {
        $this->get(route('courses.index'))->assertRedirectToRoute('login');
    }

    public function test_regular_user_sees_only_their_courses(): void
    {
        $user = User::factory()->create();
        Course::factory()->for($user)->create(['name' => 'Owned Course']);
        Course::factory()->create(['name' => 'Another Course']);

        $response = $this->actingAs($user)->get(route('courses.index'));

        $response
            ->assertOk()
            ->assertSee('Owned Course')
            ->assertSee('Fee (NPR)')
            ->assertDontSee('Another Course');
    }

    public function test_admin_sees_courses_from_every_user(): void
    {
        $admin = User::factory()->admin()->create();
        Course::factory()->create(['name' => 'First User Course']);
        Course::factory()->create(['name' => 'Second User Course']);

        $response = $this->actingAs($admin)->get(route('courses.index'));

        $response->assertOk()->assertSee('First User Course')->assertSee('Second User Course');
    }

    public function test_create_renders_the_shared_course_form(): void
    {
        $response = $this->actingAs(User::factory()->create())->get(route('courses.create'));

        $response
            ->assertOk()
            ->assertSee('Create Course')
            ->assertSee('Fee (NPR)')
            ->assertSee('Difficulty')
            ->assertSee('Active');
    }

    public function test_valid_payload_creates_course_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $payload = $this->validPayload();

        $response = $this->actingAs($user)->post(route('courses.store'), $payload);

        $response
            ->assertRedirectToRoute('courses.index')
            ->assertSessionHas('success', 'Course Database Design created successfully!');
        $this->assertDatabaseHas('courses', [
            ...$payload,
            'currency' => 'NPR',
            'user_id' => $user->id,
        ]);
    }

    public function test_browser_supplied_owner_id_cannot_change_course_owner(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($user)->post(route('courses.store'), [
            ...$this->validPayload(),
            'user_id' => $otherUser->id,
            'currency' => 'GBP',
        ]);

        $this->assertDatabaseHas('courses', [
            'name' => 'Database Design',
            'user_id' => $user->id,
            'currency' => 'NPR',
        ]);
        $this->assertDatabaseMissing('courses', ['name' => 'Database Design', 'user_id' => $otherUser->id]);
        $this->assertDatabaseMissing('courses', ['name' => 'Database Design', 'currency' => 'GBP']);
    }

    public function test_empty_payload_returns_required_errors_without_creating_course(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('courses.create'))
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

    public function test_owner_can_view_edit_update_and_delete_their_course(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->for($user)->create(['name' => 'Owned Course']);

        $this->actingAs($user)
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Owned Course')
            ->assertSee('Fee (NPR)')
            ->assertSee('NPR '.number_format((float) $course->fee, 2));
        $this->get(route('courses.edit', $course))->assertOk()->assertSee('Owned Course');

        $this->put(route('courses.update', $course), [
            ...$this->validPayload(),
            'name' => 'Updated Course',
        ])->assertRedirectToRoute('courses.show', $course);
        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated Course',
            'user_id' => $user->id,
        ]);

        $this->delete(route('courses.destroy', $course))->assertRedirectToRoute('courses.index');
        $this->assertModelMissing($course);
    }

    public function test_regular_user_cannot_manage_another_users_course(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create();

        $this->actingAs($user)->get(route('courses.show', $course))->assertForbidden();
        $this->get(route('courses.edit', $course))->assertForbidden();
        $this->put(route('courses.update', $course), $this->validPayload())->assertForbidden();
        $this->delete(route('courses.destroy', $course))->assertForbidden();
        $this->assertModelExists($course);
    }

    public function test_admin_can_manage_another_users_course(): void
    {
        $admin = User::factory()->admin()->create();
        $course = Course::factory()->create();

        $this->actingAs($admin)->get(route('courses.show', $course))->assertOk();
        $this->get(route('courses.edit', $course))->assertOk();
        $this->put(route('courses.update', $course), [
            ...$this->validPayload(),
            'name' => 'Admin Updated Course',
        ])->assertRedirectToRoute('courses.show', $course);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Admin Updated Course']);

        $this->delete(route('courses.destroy', $course))->assertRedirectToRoute('courses.index');
        $this->assertModelMissing($course);
    }

    public function test_missing_course_returns_not_found(): void
    {
        $response = $this->actingAs(User::factory()->create())->get(route('courses.show', 9999));

        $response->assertNotFound();
    }

    public function test_index_escapes_course_supplied_html(): void
    {
        $user = User::factory()->create();
        Course::factory()->for($user)->create(['name' => '<script>alert("course")</script>']);

        $response = $this->actingAs($user)->get(route('courses.index'));

        $response
            ->assertOk()
            ->assertSeeText('<script>alert("course")</script>')
            ->assertDontSee('<script>alert("course")</script>', false);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(): array
    {
        return [
            'name' => 'Database Design',
            'description' => 'Relational database principles.',
            'duration' => 10,
            'fee' => 950.50,
            'difficulty' => 'Medium',
            'is_active' => true,
        ];
    }
}

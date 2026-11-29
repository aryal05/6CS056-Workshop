<?php

namespace Tests\Feature\Providers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AppServiceProviderTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_manage_course_gate_allows_owner(): void
    {
        $owner = User::factory()->create();
        $course = Course::factory()->for($owner)->create();

        $this->assertTrue(Gate::forUser($owner)->allows('manage-course', $course));
    }

    public function test_manage_course_gate_denies_other_regular_user(): void
    {
        $otherUser = User::factory()->create();
        $course = Course::factory()->create();

        $this->assertFalse(Gate::forUser($otherUser)->allows('manage-course', $course));
    }

    public function test_manage_course_gate_allows_admin_for_any_course(): void
    {
        $admin = User::factory()->admin()->create();
        $course = Course::factory()->create();

        $this->assertTrue(Gate::forUser($admin)->allows('manage-course', $course));
    }
}

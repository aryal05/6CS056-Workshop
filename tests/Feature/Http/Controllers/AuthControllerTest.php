<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_can_render_login_and_registration_forms(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Log In');
        $this->get(route('register'))->assertOk()->assertSee('Register');
    }

    public function test_valid_registration_creates_and_authenticates_standard_user(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Rita Sharma',
            'email' => 'rita@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirectToRoute('courses.index');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Rita Sharma',
            'email' => 'rita@example.com',
            'role' => 'user',
        ]);
        $this->assertTrue(Hash::check('Password123!', User::firstOrFail()->password));
        $this->assertNotSame('Password123!', User::firstOrFail()->password);
    }

    public function test_registration_rejects_missing_fields(): void
    {
        $response = $this->post(route('register.store'), []);

        $response
            ->assertInvalid(['name', 'email', 'password'])
            ->assertSessionHasErrors([
                'name' => 'The name field is required.',
                'email' => 'The email field is required.',
                'password' => 'The password field is required.',
            ]);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $response = $this->post(route('register.store'), [
            'name' => 'Duplicate User',
            'email' => 'taken@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertSessionHasErrors(['email' => 'The email has already been taken.']);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_rejects_invalid_email_and_mismatched_password(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Invalid User',
            'email' => 'invalid-email',
            'password' => 'Password123!',
            'password_confirmation' => 'Different123!',
        ]);

        $response
            ->assertInvalid(['email', 'password'])
            ->assertSessionHasErrors([
                'email' => 'The email field must be a valid email address.',
                'password' => 'The password field confirmation does not match.',
            ]);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_cannot_assign_admin_role_from_request(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Standard User',
            'email' => 'standard@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ])->assertRedirectToRoute('courses.index');

        $this->assertDatabaseHas('users', [
            'email' => 'standard@example.com',
            'role' => 'user',
        ]);
    }

    public function test_valid_credentials_authenticate_user_and_regenerate_session(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'Password123!',
        ]);
        $oldSessionId = session()->getId();

        $response = $this->post(route('login.store'), [
            'email' => 'login@example.com',
            'password' => 'Password123!',
        ]);

        $response->assertRedirectToRoute('courses.index');
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($oldSessionId, session()->getId());
    }

    public function test_invalid_credentials_return_generic_error_without_authentication(): void
    {
        User::factory()->create(['email' => 'login@example.com']);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'login@example.com',
            'password' => 'wrong-password',
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);
        $this->assertGuest();
    }

    public function test_logout_ends_session_and_protected_routes_become_inaccessible(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirectToRoute('home');
        $this->assertGuest();
        $this->get(route('courses.index'))->assertRedirectToRoute('login');
        $this->get(route('students.index'))->assertRedirectToRoute('login');
    }

    public function test_authenticated_user_cannot_open_guest_pages(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('login'))
            ->assertRedirectToRoute('home');
        $this->get(route('register'))->assertRedirectToRoute('home');
    }
}

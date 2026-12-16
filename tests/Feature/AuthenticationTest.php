<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders(): void
    {
        $this->get('/login')->assertOk()->assertSee('Sign in');
    }

    public function test_guests_are_redirected_to_login_from_protected_pages(): void
    {
        foreach (['/', '/employees', '/employees/create', '/departments', '/departments/create'] as $uri) {
            $this->followingRedirects()->get($uri)->assertOk()->assertSee('Employee Management');
            $this->assertGuest();
        }

        $this->post('/employees')->assertRedirect('/login');
        $this->delete('/departments/1')->assertRedirect('/login');
    }

    public function test_admin_can_log_in_and_is_sent_to_the_page_they_requested(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass']);

        $this->get('/employees')->assertRedirect('/login');

        $this->post('/login', ['email' => $user->email, 'password' => 'secret-pass'])
            ->assertRedirect('/employees');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass']);

        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'nope'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_failures(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass']);

        foreach (range(1, 5) as $_) {
            $this->post('/login', ['email' => $user->email, 'password' => 'nope']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'secret-pass'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logged_in_admin_is_redirected_away_from_login(): void
    {
        $this->actingAs(User::factory()->create())->get('/login')->assertRedirect('/employees');
    }

    public function test_admin_can_log_out(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
        $this->get('/employees')->assertRedirect('/login');
    }
}

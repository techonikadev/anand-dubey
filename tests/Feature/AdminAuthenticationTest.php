<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders_for_guests(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSeeLivewire('pages::admin.login')
            ->assertSee('Welcome back');
    }

    public function test_guests_are_redirected_to_login_from_admin_pages(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.enquiries'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_sign_in_with_valid_credentials(): void
    {
        $user = User::factory()->create();

        Livewire::test('pages::admin.login')
            ->set('email', $user->email)
            ->set('password', 'password')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_is_returned_to_the_admin_page_they_originally_requested(): void
    {
        $user = User::factory()->create();

        $this->get(route('admin.settings'))->assertRedirect(route('admin.login'));

        Livewire::test('pages::admin.login')
            ->set('email', $user->email)
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('admin.settings'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_sign_in_ignores_an_intended_url_outside_the_admin_area(): void
    {
        $user = User::factory()->create();

        foreach (['https://evil.example.com/admin', url('/contact'), route('admin.login'), url('/admin-fake')] as $unsafeUrl) {
            session()->put('url.intended', $unsafeUrl);

            Livewire::test('pages::admin.login')
                ->set('email', $user->email)
                ->set('password', 'password')
                ->call('login')
                ->assertRedirect(route('admin.dashboard'));

            auth()->logout();
        }
    }

    public function test_sign_in_fails_with_wrong_password(): void
    {
        $user = User::factory()->create();

        Livewire::test('pages::admin.login')
            ->set('email', $user->email)
            ->set('password', 'wrong-password')
            ->call('login')
            ->assertHasErrors('email');

        $this->assertGuest();
    }

    public function test_sign_in_is_throttled_after_repeated_failures(): void
    {
        $user = User::factory()->create();

        $component = Livewire::test('pages::admin.login')->set('email', $user->email);

        foreach (range(1, 5) as $attempt) {
            $component->set('password', 'wrong-password')->call('login');
        }

        $component->set('password', 'password')
            ->call('login')
            ->assertHasErrors('email')
            ->assertSee('Too many login attempts');

        $this->assertGuest();
    }

    public function test_signed_in_admin_is_redirected_away_from_login(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_can_sign_out(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_admin_create_command_creates_a_user_who_can_sign_in(): void
    {
        $this->artisan('admin:create', ['--name' => 'Anand Dubey', '--email' => 'admin@example.com', '--password' => 'secret-pass'])
            ->assertSuccessful();

        $this->assertDatabaseHas('users', ['email' => 'admin@example.com', 'name' => 'Anand Dubey']);
        $this->assertTrue(auth()->attempt(['email' => 'admin@example.com', 'password' => 'secret-pass']));
    }
}

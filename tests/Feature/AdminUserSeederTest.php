<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminUserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_admin_can_sign_in(): void
    {
        config(['auth.admin.email' => 'owner@example.com', 'auth.admin.password' => 'secret-pass-123']);

        $this->seed(AdminUserSeeder::class);

        Livewire::test('pages::admin.login')
            ->set('email', 'owner@example.com')
            ->set('password', 'secret-pass-123')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs(User::where('email', 'owner@example.com')->sole());
    }

    public function test_reseeding_keeps_the_existing_password(): void
    {
        $admin = User::factory()->create(['email' => 'owner@example.com', 'password' => 'changed-later-1']);
        config(['auth.admin.email' => 'owner@example.com', 'auth.admin.password' => 'secret-pass-123']);

        $this->seed(AdminUserSeeder::class);

        $this->assertSame(1, User::count());
        $this->assertTrue(Hash::check('changed-later-1', $admin->fresh()->password));
    }

    public function test_falls_back_to_the_default_password_outside_production(): void
    {
        config(['auth.admin.email' => 'owner@example.com', 'auth.admin.password' => null]);

        $this->seed(AdminUserSeeder::class);

        $this->assertTrue(Hash::check(AdminUserSeeder::DEFAULT_PASSWORD, User::sole()->password));
    }

    public function test_skips_in_production_without_a_password(): void
    {
        config(['auth.admin.password' => null]);
        $this->app->detectEnvironment(fn (): string => 'production');

        (new AdminUserSeeder)->run();

        $this->assertSame(0, User::count());
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Password used outside production when ADMIN_PASSWORD is not set.
     */
    public const DEFAULT_PASSWORD = 'password';

    /**
     * Seed the admin login. An existing admin keeps their current password.
     */
    public function run(): void
    {
        $password = config('auth.admin.password');

        if (blank($password)) {
            if (app()->isProduction()) {
                $this->command?->warn('Skipped admin user: set ADMIN_PASSWORD in production.');

                return;
            }

            $password = self::DEFAULT_PASSWORD;
        }

        $admin = User::firstOrCreate(
            ['email' => config('auth.admin.email')],
            ['name' => config('auth.admin.name'), 'password' => $password, 'email_verified_at' => now()],
        );

        $this->command?->info(($admin->wasRecentlyCreated ? 'Admin created' : 'Admin already exists').": {$admin->email}");
    }
}

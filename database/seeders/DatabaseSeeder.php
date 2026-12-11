<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin-seed.email');
        $password = config('admin-seed.password');

        if (blank($email) && blank($password)) {
            return;
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || ! is_string($password) || strlen($password) < 16) {
            throw new RuntimeException('Set ADMIN_SEED_EMAIL and an ADMIN_SEED_PASSWORD of at least 16 characters.');
        }

        $guard = config('admin-auth.defaults.guard');
        $provider = config("auth.guards.{$guard}.provider");
        $model = config("auth.providers.{$provider}.model");

        DB::transaction(function () use ($email, $password, $model) {
            $admin = $model::firstOrNew(['email' => $email]);

            if (! $admin->exists) {
                $admin->first_name = 'Administrator';
                $admin->last_name = 'Administrator';
                $admin->password = Hash::make($password);
            }

            // Upgrade the starter kit's old default password when seeding its existing account.
            if ($admin->exists && $email === 'admin@admin.com' && Hash::check('admin', $admin->password)) {
                $admin->password = Hash::make($password);
            }

            $admin->activated = true;
            $admin->saveQuietly();
            $admin->assignRole('Administrator');
        });
    }
}

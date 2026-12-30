<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('admin.password') ?: Str::password(16);

        $admin = User::firstOrCreate(
            ['email' => config('admin.email')],
            [
                'name' => config('admin.name'),
                'password' => $password,
                'email_verified_at' => now(),
            ],
        );
        $admin->assignRole('super_admin');

        if ($admin->wasRecentlyCreated && ! config('admin.password')) {
            $this->command?->warn("Admin: {$admin->email}, password: {$password}");
        }
    }
}

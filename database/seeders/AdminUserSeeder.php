<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = env('ADMIN_NAME');
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (!$name || !$email || !$password) {
            throw new RuntimeException(
                'Please configure ADMIN_NAME, ADMIN_EMAIL and ADMIN_PASSWORD in .env'
            );
        }

        // Create admin role if it does not exist
        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        // Generate member ID before inserting the user
        $nextId = (User::max('id') ?? 0) + 1;

        $memberId = 'T0001-' . str_pad(
            (string) $nextId,
            6,
            '0',
            STR_PAD_LEFT
        );

        // Create admin user if not already present
        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'member_id' => $memberId,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        // Assign admin role
        if (!$admin->hasRole('admin')) {
            $admin->assignRole($adminRole);
        }
    }
}

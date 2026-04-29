<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call(RolesSeeder::class);
        $this->call(TestingDataSeeder::class);

        $defaultRole = array_key_first(User::availableRoles()) ?? 'admin';

        $testUser = User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
                'email_verified_at' => now(),
                'role' => $defaultRole,
            ],
        );

        $testUser->update([
            'name' => 'Test User',
            'role' => $defaultRole,
        ]);

        $this->call(RoleUsersSeeder::class);
    }
}

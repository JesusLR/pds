<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleUsersSeeder extends Seeder
{
    /**
     * Seed users for each configured role.
     */
    public function run(): void
    {
        $password = Hash::make('password');
        $roles = User::availableRoles();
        $preferredOrder = ['admin', 'tester', 'viewer'];
        $seedOrder = array_values(array_unique(array_merge(
            array_values(array_intersect($preferredOrder, array_keys($roles))),
            array_keys($roles),
        )));

        foreach ($seedOrder as $roleKey) {
            $label = $roles[$roleKey]['label'];

            User::query()->updateOrCreate(
                ['email' => $roleKey.'@pds.local'],
                [
                    'name' => $label.' PDS',
                    'password' => $password,
                    'email_verified_at' => now(),
                    'role' => $roleKey,
                ],
            );
        }
    }
}
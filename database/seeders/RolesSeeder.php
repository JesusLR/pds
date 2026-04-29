<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    /**
     * Seed the roles table with default definitions.
     */
    public function run(): void
    {
        foreach (User::defaultRoles() as $roleKey => $role) {
            Role::query()->updateOrCreate(
                ['key' => $roleKey],
                [
                    'label' => $role['label'],
                    'sections' => $role['sections'],
                ],
            );
        }
    }
}
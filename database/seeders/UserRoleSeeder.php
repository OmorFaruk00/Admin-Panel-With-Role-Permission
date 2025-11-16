<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Get roles
        $adminRole = Role::where('slug', 'admin')->first();
        $userRole   = Role::where('slug', 'user')->first();

        // Get users
        $adminUser = User::where('email', 'admin@gmail.com')->first();
        $basicUser = User::where('email', 'user@gmail.com')->first();

        // Assign fixed roles
        if ($adminUser && $adminRole) {
            $adminUser->roles()->sync([$adminRole->id]);
        }

        if ($basicUser && $userRole) {
            $basicUser->roles()->sync([$userRole->id]);
        }

        // Assign random roles to other users
        $allRoles = Role::pluck('id')->toArray();

        User::whereNotIn('email', ['admin@gmail.com', 'user@gmail.com'])
            ->get()
            ->each(function ($user) use ($allRoles) {
                $user->roles()->sync([collect($allRoles)->random()]);
            });
    }
}


<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name'        => 'Admin',
                'slug'        => 'su',
                'permissions' => json_encode(['user.create', 'user.edit', 'user.delete', 'settings.view']),
                'created_by'  => 1,
            ],      
            [
                'name'        => 'User',
                'slug'        => 'user',
                'permissions' => json_encode(['profile.view']),
                'created_by'  => 1,
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}

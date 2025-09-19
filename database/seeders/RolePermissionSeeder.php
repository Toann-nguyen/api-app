<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $rolePermissions = [
            'admin' => [
                'users.view', 'users.create', 'users.update', 'users.delete',
                'users.restore', 'users.force-delete', 'users.lock', 'users.unlock',
                'system.settings', 'reports.all'
            ],
            'moderator' => [
                'users.view', 'users.update', 'users.lock', 'users.unlock',
                'content.moderate', 'reports.basic'
            ],
            'user' => [
                'profile.view', 'profile.update'
            ]
        ];

        foreach ($rolePermissions as $roleName => $permissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);

            foreach ($permissions as $perm) {
                $permission = Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
                $role->givePermissionTo($permission);
            }
        }

        // Gán role admin cho user đầu tiên
        $admin = User::first();
        if ($admin) {
            $admin->assignRole('admin');
        }

    }
}

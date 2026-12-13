<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $operatorRole = Role::firstOrCreate(['name' => 'operator', 'guard_name' => 'web']);
        $memberRole = Role::firstOrCreate(['name' => 'member', 'guard_name' => 'web']);

        // Assign roles to users
        $admin = User::where('email', 'carlos@email.com')->first();
        $operator = User::where('email', 'pedro@email.com')->first();
        $member1 = User::where('email', 'joao@email.com')->first();
        $member2 = User::where('email', 'maria@email.com')->first();
        $pending1 = User::where('email', 'patricia@email.com')->first();
        $pending2 = User::where('email', 'lucas@email.com')->first();

        if ($admin) $admin->assignRole($adminRole);
        if ($operator) $operator->assignRole($operatorRole);
        if ($member1) $member1->assignRole($memberRole);
        if ($member2) $member2->assignRole($memberRole);
        if ($pending1) $pending1->assignRole($memberRole);
        if ($pending2) $pending2->assignRole($memberRole);

        // Give all permissions to admin role
        $permissions = Permission::all();
        $adminRole->syncPermissions($permissions);

        // Give specific permissions to operator role
        $operatorPermissions = Permission::whereIn('name', [
            'view_any_role',
            'view_role',
            // Add more as needed for operators
        ])->get();
        $operatorRole->syncPermissions($operatorPermissions);

        $this->command->info('Roles and permissions assigned successfully.');
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Crear rol administrador
        $admin = Role::firstOrCreate(['name' => 'administrador', 'guard_name' => 'web']);

        // Asignar todos los permisos al rol administrador
        $allPermissions = Permission::all()->pluck('name')->toArray();
        $admin->syncPermissions($allPermissions);

        // Asignar rol administrador al usuario con ID 1
        $user1 = User::find(1);
        if ($user1) {
            $user1->syncRoles(['administrador']);
        }
    }
}
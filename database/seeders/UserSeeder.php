<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buscar usuario o crearlo si no existe
        $user = User::firstOrCreate(
            ['email' => 'josue@gmail.com'],
            [
                'name' => 'Josue Rangel',
                'password' => Hash::make('Alibey/65')
            ]
        );

        // Crear rol si no existe
        $role = Role::firstOrCreate(['name' => 'administrador']);

        // Obtener todos los permisos
        $permissions = Permission::pluck('id');

        // Asignar todos los permisos al rol
        $role->syncPermissions($permissions);

        // Asignar rol al usuario si aún no lo tiene
        if (!$user->hasRole('administrador')) {
            $user->assignRole('administrador');
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DocumentoSeeder::class,
            ComprobanteSeeder::class,
            UserSeeder::class,
            PermissionSeeder::class,
            UserSeeder::class,
            RolePermissionSeeder::class,
            CuentasBancariasSeeder::class,
            
            
        ]);
    }
}
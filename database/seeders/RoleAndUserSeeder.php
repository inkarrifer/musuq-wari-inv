<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear los roles
        $adminRole = Role::create(['name' => 'Admin']);
        $artisanRole = Role::create(['name' => 'Artesano']);

        // 2. Crear tu usuario principal
        $admin = User::create([
            'name' => 'Administrador Musuq Wari',
            'email' => 'admin@musuqwari.com',
            'password' => Hash::make('12345678'), // Cambia esto luego
        ]);

        // 3. Asignarle el rol de Admin
        $admin->assignRole('Admin');
    }
}

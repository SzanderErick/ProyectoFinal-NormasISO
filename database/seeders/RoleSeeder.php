<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'Administrador']);
        $userRole = Role::firstOrCreate(['name' => 'Usuario']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@normas.com'],
            [
                'name' => 'Administrador Sistema',
                'password' => Hash::make('admin123'),
            ]
        );
        $admin->roles()->syncWithoutDetaching([$adminRole->id]);

        $usuario = User::firstOrCreate(
            ['email' => 'usuario@test.com'],
            [
                'name' => 'Usuario Test',
                'password' => Hash::make('user123'),
            ]
        );
        $usuario->roles()->syncWithoutDetaching([$userRole->id]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@ceemac.mx'],
            ['name' => 'Administrador CEEMAC', 'password' => 'Admin1234!'],
        );
        $admin->assignRole('admin');

        $docente = User::query()->firstOrCreate(
            ['email' => 'docente@ceemac.mx'],
            ['name' => 'Docente Demo', 'password' => 'Docente1234!'],
        );
        $docente->assignRole('docente');
    }
}

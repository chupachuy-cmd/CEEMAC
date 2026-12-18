<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'students.view',
            'students.create',
            'students.update',
            'students.delete',
            'documents.view',
            'documents.upload',
            'documents.validate',
            'grades.manage',
            'kardex.view',
            'catalogs.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions($permissions);

        $docente = Role::firstOrCreate(['name' => 'docente', 'guard_name' => 'web']);
        $docente->syncPermissions([
            'students.view',
            'documents.view',
            'grades.manage',
            'kardex.view',
        ]);

        $alumno = Role::firstOrCreate(['name' => 'alumno', 'guard_name' => 'web']);
        $alumno->syncPermissions(['kardex.view']);
    }
}

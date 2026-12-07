<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['rolename' => 'admin', 'roledisplay' => 'Administrador', 'guard_name' => 'admin'],
            ['rolename' => 'user',  'roledisplay' => 'Usuario',       'guard_name' => 'user'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['rolename' => $role['rolename']], $role);
        }
    }
}

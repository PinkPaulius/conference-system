<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            ['name' => 'admin', 'display_name' => 'Administratorius'],
            ['name' => 'employee', 'display_name' => 'Darbuotojas'],
            ['name' => 'client', 'display_name' => 'Klientas'],
        ];

        foreach ($roles as $role) {
            Role::create($role);

        }
    }
}

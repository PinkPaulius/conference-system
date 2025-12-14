<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        $admin = User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
        ]);
        $admin->roles()->attach(Role::where('name', 'admin')->first());

        // Create employee user
        $employee = User::create([
            'first_name' => 'Darbuotojas',
            'last_name' => 'Testas',
            'email' => 'employee@test.com',
            'password' => Hash::make('password'),
        ]);
        $employee->roles()->attach(Role::where('name', 'employee')->first());

        // Create client user
        $client = User::create([
            'first_name' => 'Klientas',
            'last_name' => 'Testas',
            'email' => 'client@test.com',
            'password' => Hash::make('password'),
        ]);
        $client->roles()->attach(Role::where('name', 'client')->first());
    }
}

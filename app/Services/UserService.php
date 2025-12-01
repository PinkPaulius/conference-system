<?php

namespace App\Services;

class UserService
{
    public function __construct()
    {
        $this->seed();
    }

    private function seed(): void
    {
        if (!session()->has('users')) {
            session([
                'users' => [
                    ['id' => 1, 'first_name' => 'Rokas',  'last_name' => 'Rokauskis', 'email' => 'client1@example.com',  'role' => 'client'],
                    ['id' => 2, 'first_name' => 'Laura',   'last_name' => 'Lauraityte',    'email' => 'employee1@example.com','role' => 'employee'],
                    ['id' => 3, 'first_name' => 'Admin',  'last_name' => 'User',       'email' => 'admin@example.com',   'role' => 'admin'],
                    ['id' => 4, 'first_name' => 'Mantas', 'last_name' => 'Mantaitis',  'email' => 'client2@example.com', 'role' => 'client'],
                ]
            ]);
        }
    }

    public function all(): array
    {
        return session('users', []);
    }

    public function find(int $id): ?array
    {
        foreach ($this->all() as $u) {
            if ($u['id'] === $id) {
                return $u;
            }
        }
        return null;
    }

    public function firstByRole(string $role): ?array
    {
        foreach ($this->all() as $u) {
            if ($u['role'] === $role) {
                return $u;
            }
        }
        return null;
    }

    public function update(int $id, array $data): ?array
    {
        $users = $this->all();
        foreach ($users as &$u) {
            if ($u['id'] === $id) {
                $u['first_name'] = $data['first_name'];
                $u['last_name']  = $data['last_name'];
                $u['email']      = $data['email'];
                session(['users' => $users]);
                return $u;
            }
        }
        return null;
    }
}

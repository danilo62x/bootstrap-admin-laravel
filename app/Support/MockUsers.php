<?php

namespace App\Support;

class MockUsers
{
    /** @var array<int, array{id:int, email:string, password:string, name:string, role:string}> */
    private array $users = [
        ['id' => 1, 'email' => 'admin@template.com', 'password' => 'admin123', 'name' => 'Admin Usuário', 'role' => 'Administrador'],
        ['id' => 2, 'email' => 'user@template.com',  'password' => 'user123',  'name' => 'Usuário Comum', 'role' => 'Operador'],
    ];

    /** @return array{id:int, email:string, name:string, role:string}|null */
    public function authenticate(string $email, string $password): ?array
    {
        foreach ($this->users as $u) {
            if ($u['email'] === $email && $u['password'] === $password) {
                return ['id' => $u['id'], 'name' => $u['name'], 'email' => $u['email'], 'role' => $u['role']];
            }
        }
        return null;
    }
}

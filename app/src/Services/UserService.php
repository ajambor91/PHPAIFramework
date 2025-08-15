<?php

namespace App\Services;

use Core\Attributes\Service;

#[Service]
class UserService
{
    public function getUser(): string
    {
        header('Content-Type: application/json');
        return json_encode(['name' => 'John', 'lastName' => 'Doe']);
    }

    public function addUser(): string
    {
        header('Content-Type: application/json');
        return json_encode(['name' => 'John', 'lastName' => 'Doe']);
    }

    public function updateUser(): string
    {
        header('Content-Type: application/json');
        return json_encode(['name' => 'John', 'lastName' => 'Doe']);
    }
}
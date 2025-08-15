<?php

namespace App\Services;

use Core\Attributes\Service;

#[Service]
class AuthService
{
    public function loginUser(): string
    {
        header('Content-Type: application/json');
        return json_encode(['name' => 'John', 'lastName' => 'Doe']);
    }
}
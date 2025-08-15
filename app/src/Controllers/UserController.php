<?php

namespace App\Controllers;

use Core\Attributes\Controller;
use Core\Attributes\GET;
use Core\Attributes\POST;
use Core\Attributes\PUT;
use App\Services\AuthService;
use App\Services\UserService;

#[Controller]
class UserController
{
    public function __construct(
        private readonly UserService $userService,
        private readonly AuthService $authService
    ) {
    }

    #[GET('/user')]
    public function getUser(): string
    {
        return $this->userService->getUser();
    }

    #[POST('/user')]
    public function addUser(): string
    {
        return $this->userService->addUser();
    }

    #[POST('/login')]
    public function loginUser(): string
    {
        return $this->authService->loginUser();
    }

    #[PUT('/user')]
    public function updateUser(): string
    {
        return $this->userService->updateUser();
    }
}
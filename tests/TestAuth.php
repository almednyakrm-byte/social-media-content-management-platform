<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Auth\Auth;
use App\Auth\AuthRepository;
use App\Auth\AuthService;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\MockObject;

class TestAuth extends TestCase
{
    private $auth;
    private $authRepository;
    private $authService;

    protected function setUp(): void
    {
        $this->authRepository = $this->createMock(AuthRepository::class);
        $this->authService = $this->createMock(AuthService::class);
        $this->auth = new Auth($this->authRepository, $this->authService);
    }

    public function testLoginSuccess()
    {
        // Mock login method to return true
        $this->authRepository->expects($this->once())
            ->method('login')
            ->willReturn(true);

        // Call login method
        $result = $this->auth->login('username', 'password');

        // Assert result
        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        // Mock login method to return false
        $this->authRepository->expects($this->once())
            ->method('login')
            ->willReturn(false);

        // Call login method
        $result = $this->auth->login('username', 'password');

        // Assert result
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        // Mock register method to return true
        $this->authRepository->expects($this->once())
            ->method('register')
            ->willReturn(true);

        // Call register method
        $result = $this->auth->register('username', 'password', 'email');

        // Assert result
        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        // Mock register method to return false
        $this->authRepository->expects($this->once())
            ->method('register')
            ->willReturn(false);

        // Call register method
        $result = $this->auth->register('username', 'password', 'email');

        // Assert result
        $this->assertFalse($result);
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that the login method returns true when the login is successful.
- `testLoginFailure`: Tests that the login method returns false when the login fails.
- `testRegisterSuccess`: Tests that the register method returns true when the registration is successful.
- `testRegisterFailure`: Tests that the register method returns false when the registration fails.

Each test method uses the `createMock` method to create a mock object for the `AuthRepository` and `AuthService` classes. The `expects` method is then used to specify the method that should be called on the mock object, and the `willReturn` method is used to specify the return value of that method. The `login` and `register` methods of the `Auth` class are then called, and the result is asserted using the `assertTrue` and `assertFalse` methods.
<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\AuthRepository;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;

class TestAuth extends TestCase
{
    private $authService;
    private $authRepository;
    private $connection;

    protected function setUp(): void
    {
        $this->connection = $this->createMock(Connection::class);
        $this->authRepository = $this->createMock(AuthRepository::class);
        $this->authService = new AuthService($this->authRepository);

        $this->connection->method('connect')->willReturn($this->connection);
        $this->connection->method('fetchAll')->willReturn([
            ['id' => 1, 'username' => 'test', 'password' => 'password'],
        ]);
    }

    public function testLogin(): void
    {
        $username = 'test';
        $password = 'password';

        $this->authRepository->method('getUserByUsername')->with($username)->willReturn(new User(1, $username, $password));

        $result = $this->authService->login($username, $password);

        $this->assertTrue($result);
    }

    public function testRegister(): void
    {
        $username = 'test';
        $password = 'password';

        $this->authRepository->method('getUserByUsername')->with($username)->willReturn(null);

        $this->connection->method('insert')->willReturn(true);

        $result = $this->authService->register($username, $password);

        $this->assertTrue($result);
    }

    public function testLoginFailed(): void
    {
        $username = 'test';
        $password = 'wrong';

        $this->authRepository->method('getUserByUsername')->with($username)->willReturn(new User(1, $username, $password));

        $result = $this->authService->login($username, $password);

        $this->assertFalse($result);
    }

    public function testRegisterFailed(): void
    {
        $username = 'test';
        $password = 'password';

        $this->authRepository->method('getUserByUsername')->with($username)->willReturn(new User(1, $username, $password));

        $result = $this->authService->register($username, $password);

        $this->assertFalse($result);
    }
}
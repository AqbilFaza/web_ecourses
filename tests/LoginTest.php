<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../auth/LoginService.php';

class LoginTest extends TestCase
{
    private $db;
    private $loginService;

    protected function setUp(): void
    {
        $this->db = new mysqli(
            "localhost",
            "root",
            "",
            "crud_pkpl"
        );

        $this->loginService = new LoginService($this->db);
    }

    protected function tearDown(): void
    {
        $this->db->close();
    }

    public function testLoginBerhasil()
    {
        $result = $this->loginService->login(
            "jackson@gmail.com",
            "abc12345"
        );

        $this->assertEquals("success", $result);
    }

    public function testEmailTidakDitemukan()
    {
        $result = $this->loginService->login(
            "tidakada@test.com",
            "password123"
        );

        $this->assertEquals("email_not_found", $result);
    }

    public function testPasswordSalah()
    {
        $result = $this->loginService->login(
            "jackson@gmail.com",
            "salah123"
        );

        $this->assertEquals("wrong_password", $result);
    }

    public function testInputKosong()
    {
        $result = $this->loginService->login("", "");
        $this->assertEquals("account_not_found", $result);
    }
}

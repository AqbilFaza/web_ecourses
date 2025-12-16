<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../auth/RegisterService.php';

class RegisterTest extends TestCase
{
    private $db;
    private $registerService;

    protected function setUp(): void
    {
        $this->db = new mysqli(
            "localhost",
            "root",
            "",
            "crud_pkpl"
        );

        $this->registerService = new RegisterService($this->db);
    }

    protected function tearDown(): void
    {
        // HAPUS user test agar test bisa diulang
        $this->db->query("DELETE FROM users WHERE email LIKE '%@test.com'");
        $this->db->close();
    }

    public function testRegisterBerhasil()
    {
        $result = $this->registerService->register(
            "User Test",
            "register@test.com",
            "Password123"
        );

        $this->assertEquals("success", $result);
    }

    public function testEmailSudahTerdaftar()
    {
        // Insert dummy
        $this->registerService->register(
            "User Test",
            "jackson@gmail.com",
            "Password123"
        );

        $result = $this->registerService->register(
            "User Test",
            "jackson@gmail.com",
            "Password123"
        );

        $this->assertEquals("email_exists", $result);
    }

    public function testPasswordPendek()
    {
        $result = $this->registerService->register(
            "User Test",
            "shortpass@test.com",
            "abc12"
        );

        $this->assertEquals("password_too_short", $result);
    }

    public function testPasswordTidakKuat()
    {
        $result = $this->registerService->register(
            "User Test",
            "weakpass@test.com",
            "abcdefgh"
        );

        $this->assertEquals("password_not_strong", $result);
    }

    public function testEmailTidakValid()
    {
        $result = $this->registerService->register(
            "User Test",
            "email_salah",
            "Password123"
        );

        $this->assertEquals("invalid_email", $result);
    }

    public function testFieldKosong()
    {
        $result = $this->registerService->register("", "", "");

        $this->assertEquals("empty_field", $result);
    }
}

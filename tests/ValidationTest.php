<?php

use PHPUnit\Framework\TestCase;

class ValidationTest extends TestCase
{
    public function testPasswordValid()
    {
        $password = "abc12345";
        $this->assertTrue(strlen($password) >= 8);
        $this->assertMatchesRegularExpression('/[A-Za-z]/', $password);
        $this->assertMatchesRegularExpression('/[0-9]/', $password);
    }

    public function testPasswordKurangDari8()
    {
        $password = "abc12";
        $this->assertTrue(strlen($password) < 8);
    }
}

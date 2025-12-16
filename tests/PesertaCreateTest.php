<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../services/PesertaService.php';

class PesertaCreateTest extends TestCase
{
    private mysqli $db;
    private PesertaService $service;

    protected function setUp(): void
    {
        $this->db = new mysqli(
            'localhost',
            'root',
            '',
            'crud_pkpl'
        );

        $this->service = new PesertaService($this->db);
    }

    protected function tearDown(): void
    {
        // Hapus data dummy test
        $this->db->query("DELETE FROM peserta WHERE nama LIKE 'Test%'");
        $this->db->close();
    }

    public function testCreatePesertaBerhasil()
    {
        $data = [
            'nama' => 'Test Peserta',
            'sekolah' => 'SMK Testing',
            'jurusan' => 'IPA',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Unit Test'
        ];

        $result = $this->service->create($data, 'dummy.jpg');

        $this->assertEquals('success', $result['status']);
    }

    public function testNamaKosong()
    {
        $data = [
            'nama' => '',
            'sekolah' => 'SMK Testing',
            'jurusan' => 'IPA',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Unit Test'
        ];

        $result = $this->service->create($data, 'dummy.jpg');

        $this->assertEquals('error', $result['status']);
        $this->assertArrayHasKey('nama', $result['errors']);
    }

    public function testNoHpTidakValid()
    {
        $data = [
            'nama' => 'Test Peserta',
            'sekolah' => 'SMK Testing',
            'jurusan' => 'IPA',
            'no_hp' => '08ABC',
            'alamat' => 'Jl. Unit Test'
        ];

        $result = $this->service->create($data, 'dummy.jpg');

        $this->assertArrayHasKey('no_hp', $result['errors']);
    }

    public function testNoHpKurangDari10Digit()
    {
        $data = [
            'nama' => 'Test Peserta',
            'sekolah' => 'SMK Testing',
            'jurusan' => 'IPA',
            'no_hp' => '081234', // < 10 digit
            'alamat' => 'Jl. Unit Test'
        ];

        $result = $this->service->create($data, 'dummy.jpg');

        $this->assertEquals('error', $result['status']);
        $this->assertArrayHasKey('no_hp', $result['errors']);
        $this->assertEquals('Minimal 10 digit', $result['errors']['no_hp']);
    }

    public function testNoHpLebihDari13Digit()
    {
        $data = [
            'nama' => 'Test Peserta',
            'sekolah' => 'SMK Testing',
            'jurusan' => 'IPA',
            'no_hp' => '081234567890123', // > 13 digit
            'alamat' => 'Jl. Unit Test'
        ];

        $result = $this->service->create($data, 'dummy.jpg');

        $this->assertEquals('error', $result['status']);
        $this->assertArrayHasKey('no_hp', $result['errors']);
        $this->assertEquals('Maksimal 13 digit', $result['errors']['no_hp']);
    }

    public function testTanpaFoto()
    {
        $data = [
            'nama' => 'Test Peserta',
            'sekolah' => 'SMK Testing',
            'jurusan' => 'IPA',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Unit Test'
        ];

        $result = $this->service->create($data);

        $this->assertArrayHasKey('foto', $result['errors']);
    }
}
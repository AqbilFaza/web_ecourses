<?php

class PesertaService
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    /**
     * @param array $data
     * @param string|null $fotoNama (opsional, untuk unit test)
     */
    public function create(array $data, ?string $fotoNama = null): array
    {
        $errors = [];

        // ================= VALIDASI =================
        if (trim($data['nama'] ?? '') === '') {
            $errors['nama'] = 'Nama wajib diisi';
        }

        if (trim($data['sekolah'] ?? '') === '') {
            $errors['sekolah'] = 'Sekolah wajib diisi';
        }

        if (trim($data['jurusan'] ?? '') === '') {
            $errors['jurusan'] = 'Jurusan wajib dipilih';
        }

        if (trim($data['alamat'] ?? '') === '') {
            $errors['alamat'] = 'Alamat wajib diisi';
        }

        $noHp = trim($data['no_hp'] ?? '');
        if ($noHp === '') {
            $errors['no_hp'] = 'No HP wajib diisi';
        } elseif (!preg_match('/^[0-9]+$/', $noHp)) {
            $errors['no_hp'] = 'No HP hanya boleh angka';
        } elseif (strlen($noHp) < 10) {
            $errors['no_hp'] = 'Minimal 10 digit';
        } elseif (strlen($noHp) > 13) {
            $errors['no_hp'] = 'Maksimal 13 digit';
        }

        // Foto wajib (kecuali unit test)
        if ($fotoNama === null) {
            $errors['foto'] = 'Foto wajib diupload';
        }

        // Jika ada error
        if (!empty($errors)) {
            return [
                'status' => 'error',
                'errors' => $errors
            ];
        }

        // ================= SIMPAN =================
        $nama    = mysqli_real_escape_string($this->db, $data['nama']);
        $sekolah = mysqli_real_escape_string($this->db, $data['sekolah']);
        $jurusan = mysqli_real_escape_string($this->db, $data['jurusan']);
        $noHpDb  = mysqli_real_escape_string($this->db, $noHp);
        $alamat  = mysqli_real_escape_string($this->db, $data['alamat']);
        $foto    = mysqli_real_escape_string($this->db, $fotoNama);

        mysqli_query(
            $this->db,
            "INSERT INTO peserta (nama, sekolah, jurusan, no_hp, alamat, foto)
             VALUES ('$nama','$sekolah','$jurusan','$noHpDb','$alamat','$foto')"
        );

        return [
            'status' => 'success'
        ];
    }
}

<?php

class RegisterService
{
    private $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function register($nama, $email, $password)
    {
        // ===== VALIDASI =====
        if ($nama === "" || $email === "" || $password === "") {
            return "empty_field";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "invalid_email";
        }

        if (strlen($password) < 8) {
            return "password_too_short";
        }

        if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            return "password_not_strong";
        }

        // ===== CEK EMAIL =====
        $email_safe = mysqli_real_escape_string($this->db, $email);
        $query = mysqli_query(
            $this->db,
            "SELECT id FROM users WHERE email='$email_safe'"
        );

        if (mysqli_num_rows($query) > 0) {
            return "email_exists";
        }

        // ===== SIMPAN =====
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $nama_safe = mysqli_real_escape_string($this->db, $nama);

        mysqli_query(
            $this->db,
            "INSERT INTO users (nama, email, password)
             VALUES ('$nama_safe', '$email_safe', '$hashed')"
        );

        return "success";
    }
}

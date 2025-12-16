<?php

class LoginService
{
    private $db;

    public function __construct($koneksi)
    {
        $this->db = $koneksi;
    }

    public function login($email, $password)
    {
        if (empty($email) || empty($password)) {
            return "account_not_found";
        }

        $email = mysqli_real_escape_string($this->db, $email);
        $query = mysqli_query($this->db, "SELECT * FROM users WHERE email='$email'");

        if (mysqli_num_rows($query) === 0) {
            return "email_not_found";
        }

        $user = mysqli_fetch_assoc($query);

        if (!password_verify($password, $user['password'])) {
            return "wrong_password";
        }

        return "success";
    }
}

<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Login & Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #e91e63, #9c27b0);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            border-radius: 20px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
        }
        .nav-tabs .nav-link.active {
            background: linear-gradient(135deg, #9c27b0, #e91e63);
            color: #fff !important;
            border-radius: 20px;
        }
        .btn-custom {
            background: linear-gradient(135deg, #e91e63, #9c27b0);
            color: #fff;
            border-radius: 10px;
        }
        small.text-danger {
            display: block;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<div class="card p-4" style="width: 380px;">
    <h3 class="text-center mb-4">Form Login</h3>
    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#login">Login</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#register">Registrasi</a>
        </li>
    </ul>

    <div class="tab-content">
        <!-- LOGIN -->
        <div id="login" class="tab-pane fade show active">
            <form id="loginForm" method="post" novalidate>
                <div class="form-group">
                    <input type="email" id="login_email" name="email" class="form-control" placeholder="Masukan Email">
                    <small id="error_login_email" class="text-danger"></small>
                </div>
                <div class="form-group">
                    <input type="password" id="login_password" name="password" class="form-control" placeholder="Masukan Password">
                    <small id="error_login_password" class="text-danger"></small>
                </div>
                <p><a href="#">Lupa password?</a></p>
                <button type="submit" class="btn btn-custom btn-block">Login</button>
            </form>
        </div>


        <!-- REGISTER -->
        <div id="register" class="tab-pane fade">
            <form id="registerForm" action="proses_register.php" method="post" novalidate>
                <div class="form-group">
                    <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukan Nama Lengkap">
                    <small id="error_nama" class="text-danger"></small>
                </div>
                <div class="form-group">
                    <input type="email" id="email" name="email" class="form-control" placeholder="Masukan Email">
                    <small id="error_email" class="text-danger"></small>
                </div>
                <div class="form-group">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukan Password">
                    <small id="error_password" class="text-danger"></small>
                </div>
                <button type="submit" class="btn btn-custom btn-block">Daftar</button>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>

<!--  VALIDASI REAL-TIME + AJAX CEK EMAIL -->
<script>
$(document).ready(function() {
    const nama = $("#nama");
    const email = $("#email");
    const password = $("#password");

    const errorNama = $("#error_nama");
    const errorEmail = $("#error_email");
    const errorPassword = $("#error_password");

    // Fungsi validasi individual
    function validateNama() {
        if (nama.val().trim() === "") {
            errorNama.text("Nama wajib diisi.");
            return false;
        }
        errorNama.text("");
        return true;
    }

    function validateEmail() {
        const value = email.val().trim();
        if (value === "") {
            errorEmail.text("Email wajib diisi.");
            return false;
        }
        const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
        if (!emailPattern.test(value)) {
            errorEmail.text("Format email tidak valid.");
            return false;
        }

        // Cek email sudah terdaftar via AJAX
        $.ajax({
            url: "cek_email.php",
            method: "POST",
            data: { email: value },
            success: function(response) {
                if (response === "exists") {
                    errorEmail.text("Email sudah terdaftar.");
                } else {
                    if (errorEmail.text() === "Email sudah terdaftar.") {
                        errorEmail.text("");
                    }
                }
            }
        });
        return true;
    }

    function validatePassword() {
        const value = password.val().trim();
        if (value === "") {
            errorPassword.text("Password wajib diisi.");
            return false;
        }
        if (value.length < 8) {
            errorPassword.text("Password minimal 8 karakter.");
            return false;
        }
        if (!/[A-Za-z]/.test(value) || !/[0-9]/.test(value)) {
            errorPassword.text("Password harus mengandung huruf dan angka.");
            return false;
        }
        errorPassword.text("");
        return true;
    }

    // Real-time validation
    nama.on("input", validateNama);
    email.on("input", validateEmail);
    password.on("input", validatePassword);

    // Cegah submit jika ada error
    $("#registerForm").on("submit", function(e) {
        let valid = true;
        if (!validateNama()) valid = false;
        if (!validateEmail()) valid = false;
        if (!validatePassword()) valid = false;

        if (errorEmail.text() === "Email sudah terdaftar.") valid = false;

        if (!valid) e.preventDefault();
    });
});
</script>

<script>
$(document).ready(function() {
    // === LOGIN VALIDATION ===
    const loginEmail = $("#login_email");
    const loginPassword = $("#login_password");
    const errorEmailLogin = $("#error_login_email");
    const errorPassLogin = $("#error_login_password");

    // Ketika form login dikirim
    $("#loginForm").on("submit", function(e) {
        e.preventDefault(); // cegah reload

        let email = loginEmail.val().trim();
        let password = loginPassword.val().trim();
        let valid = true;

        // Validasi dasar
        if (email === "") {
            errorEmailLogin.text("Email wajib diisi.");
            valid = false;
        } else {
            errorEmailLogin.text("");
        }

        if (password === "") {
            errorPassLogin.text("Password wajib diisi.");
            valid = false;
        } else {
            errorPassLogin.text("");
        }

        if (!valid) return;

        // Kirim ke cek_login.php pakai AJAX
        $.ajax({
            url: "cek_login.php",
            method: "POST",
            data: { email: email, password: password },
            dataType: "json",
            success: function(response) {
                if (response.status === "success") {
                    //  Redirect ke index.php
                    window.location.href = "index.php";
                } else if (response.status === "email_not_found") {
                    errorEmailLogin.text("Email tidak ditemukan.");
                    errorPassLogin.text("");
                } else if (response.status === "wrong_password") {
                    errorPassLogin.text("Password salah.");
                    errorEmailLogin.text("");
                } else if (response.status === "account_not_found") {
                    errorEmailLogin.text("Akun tidak ditemukan.");
                    errorPassLogin.text("");
                }
            },
            error: function() {
                alert("Terjadi kesalahan server.");
            }
        });
    });
});
</script>


</body>
</html>

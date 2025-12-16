<?php
require_once "koneksi.php";
require_once "auth/RegisterService.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

// ================= AMBIL INPUT =================
$nama     = trim($_POST['nama'] ?? "");
$email    = trim($_POST['email'] ?? "");
$password = trim($_POST['password'] ?? "");

// ================= PROSES REGISTER =================
$registerService = new RegisterService($kon);
$result = $registerService->register($nama, $email, $password);

// ================= HANDLE RESPONSE =================
switch ($result) {

    case "success":
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Pendaftaran Berhasil</title>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
            <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
        </head>
        <body>

        <div class="modal fade show" style="display:block;" aria-modal="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content text-center p-4">
                    <h4 class="text-success">🎉 Pendaftaran Berhasil!</h4>
                    <p>Anda akan diarahkan ke halaman login dalam <span id="countdown">3</span> detik</p>
                    <a href="login.php" class="btn btn-success">Login Sekarang</a>
                </div>
            </div>
        </div>

        <script>
            let s = 3;
            const el = document.getElementById("countdown");
            setInterval(() => {
                s--;
                el.textContent = s;
                if (s === 0) window.location.href = "login.php";
            }, 1000);
        </script>

        </body>
        </html>
        <?php
        exit;

    case "email_exists":
        $msg = "Email sudah terdaftar.";
        break;

    case "invalid_email":
        $msg = "Format email tidak valid.";
        break;

    case "password_too_short":
        $msg = "Password minimal 8 karakter.";
        break;

    case "password_not_strong":
        $msg = "Password harus mengandung huruf dan angka.";
        break;

    case "empty_field":
    default:
        $msg = "Semua field wajib diisi.";
        break;
}

// ================= ERROR RESPONSE =================
echo "<script>alert('$msg'); window.history.back();</script>";
exit;

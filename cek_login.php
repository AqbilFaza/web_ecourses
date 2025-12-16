<?php
session_start();
include "koneksi.php";

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        echo json_encode(["status" => "account_not_found"]);
        exit;
    }

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($kon, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "wrong_password"]);
        }
    } else {
        echo json_encode(["status" => "email_not_found"]);
    }
}
?>

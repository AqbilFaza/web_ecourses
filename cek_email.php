<?php
include "koneksi.php";

if (isset($_POST['email'])) {
    $email = mysqli_real_escape_string($kon, $_POST['email']);
    $query = mysqli_query($kon, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($query) > 0) {
        echo "exists";
    } else {
        echo "available";
    }
}
?>

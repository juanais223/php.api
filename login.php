<?php
include "config.php";
session_start();

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo "Email dan password harus diisi!";
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM userstm WHERE email='$email'");
$user = mysqli_fetch_assoc($query);

if ($user) {
    if (password_verify($password, $user['pass_users'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        echo "Login berhasil!<br>";
        echo "User ID = " . $user['id'];

    } else {
        echo "Password salah!";
    }
} else {
    echo "Email tidak ditemukan!";
}
?>

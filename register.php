<?php
include "config.php";

// ambil data dari form atau Postman
$username = $_POST['username'];
$email = $_POST['email'];
$pass_users = $_POST['password'];

// hash password
$hash = password_hash($pass_users, PASSWORD_DEFAULT);

// query sesuai nama tabel & kolom versi kamu
$sql = "INSERT INTO userstm (username, email, pass_users) 
        VALUES ('$username', '$email', '$hash')";

// koneksi pakai variabel $conn dari config.php
mysqli_query($koneksi, $sql);

// pesan berhasil
echo "Register berhasil!";
?>

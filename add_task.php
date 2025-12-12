<?php
include "config.php";
session_start();

// Ambil data POST
$user_id = $_POST['user_id'] ?? '';
$title = $_POST['title'] ?? '';
$task_desc = $_POST['task_desc'] ?? '';

// Validasi simple
if (empty($user_id) || empty($title)) {
    echo "User ID atau title tidak boleh kosong!";
    exit;
}

// Query insert ke tabel tasks
$query = "INSERT INTO tasks (user_id, title, task_desc) 
          VALUES ('$user_id', '$title', '$task_desc')";

if (mysqli_query($koneksi, $query)) {
    echo "Task berhasil ditambahkan!";
} else {
    echo "Gagal menambah task: " . mysqli_error($koneksi);
}
?>

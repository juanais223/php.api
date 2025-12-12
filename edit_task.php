<?php
include "config.php";

$task_id   = $_POST['task_id'] ?? null;
$title     = $_POST['title'] ?? null;
$task_desc = $_POST['task_desc'] ?? null;
$task_status = $_POST['task_status'] ?? null;

if (!$task_id) {
    echo "Task ID wajib diisi!";
    exit;
}

// ambil task
$cek = mysqli_query($koneksi, "SELECT * FROM tasks WHERE id='$task_id'");
$task = mysqli_fetch_assoc($cek);

if (!$task) {
    echo "Task tidak ditemukan!";
    exit;
}

// update task
$query = mysqli_query($koneksi, "
    UPDATE tasks 
    SET 
        title='$title',
        task_desc='$task_desc',
        task_status='$task_status'
    WHERE id='$task_id'
");

if ($query) {
    echo "Task berhasil diperbarui!";
} else {
    echo "Gagal update task!";
}
?>

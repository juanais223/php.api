<?php
include "config.php";

if (!isset($_POST['task_id'])) {
    echo "task_id wajib diisi!";
    exit;
}

$task_id = $_POST['task_id'];

$query = mysqli_query($koneksi, "DELETE FROM tasks WHERE id='$task_id'");

if ($query) {
    echo "Tugas berhasil dihapus!";
} else {
    echo "Gagal menghapus tugas!";
}
?>

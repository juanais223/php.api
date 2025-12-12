<?php
include "config.php";

$user_id = $_GET['user_id'];
$data = mysqli_query($koneksi, "SELECT * FROM tasks WHERE user_id='$user_id'");

while ($row = mysqli_fetch_assoc($data)) {
    print_r($row);
}
?>

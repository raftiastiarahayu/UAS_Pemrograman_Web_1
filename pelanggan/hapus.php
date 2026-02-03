<?php
include "../includes/session_check.php";
include "../config/database.php";

$user_id = $_SESSION['user_id'];
$id = $_GET['id'];

// Hapus hanya data milik user yang login
$delete = mysqli_query($conn, "
    DELETE FROM pelanggan 
    WHERE id = '$id' AND user_id = $user_id
");

if ($delete) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus data";
}

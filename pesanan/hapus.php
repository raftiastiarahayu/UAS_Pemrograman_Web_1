<?php
include "../includes/session_check.php";
include "../config/database.php";

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// hapus hanya milik user
mysqli_query($conn, "
    DELETE FROM pesanan 
    WHERE id='$id' AND user_id=$user_id
");

header("Location: index.php");
exit;

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SUTURA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- TOPBAR -->
<nav class="topbar">
    <span class="fw-bold fs-5">SUTURA</span>

    <div class="d-flex align-items-center gap-3">
        <span class="fw-semibold">
            <?= $_SESSION['nama'] ?? 'Admin'; ?>
        </span>

        <div class="avatar">
            <?= strtoupper(substr($_SESSION['nama'] ?? 'A', 0, 1)); ?>
        </div>

        <a href="../auth/logout.php" class="btn btn-sm btn-outline-danger">
            Logout
        </a>
    </div>
</nav>

<!-- APP WRAPPER -->
<div class="app-wrapper">

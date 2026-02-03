<!-- C:\xampp\htdocs\web-app\includes\sidebar.php -->
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <!-- PROFILE -->
    <div class="sidebar-profile text-center mb-4">
        <div class="sidebar-avatar">
            <?= strtoupper(substr($_SESSION['nama'] ?? 'A', 0, 1)); ?>
        </div>
        <div class="sidebar-name">
            <?= $_SESSION['nama'] ?? 'Admin'; ?>
        </div>
    </div>

    <ul class="nav flex-column gap-1">

        <li class="nav-item">
            <a href="../dashboard/index.php"
                class="nav-link sidebar-link <?= ($currentPage == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false) ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="../pelanggan/index.php"
                class="nav-link sidebar-link <?= ($currentPage == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'pelanggan') !== false) ? 'active' : '' ?>">
                <i class="bi bi-people"></i>
                Pelanggan
            </a>
        </li>

        <li class="nav-item">
            <a href="../pesanan/index.php"
                class="nav-link sidebar-link <?= ($currentPage == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'pesanan') !== false) ? 'active' : '' ?>">
                <i class="bi bi-receipt"></i>
                Pesanan
            </a>

        </li>

        <li class="nav-item">
            <a href="../laporan/index.php"
                class="nav-link sidebar-link <?= ($currentPage == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'laporan') !== false) ? 'active' : '' ?>">
                <i class="bi bi-file-earmark-text"></i>
                Laporan
            </a>
        </li>

    </ul>
</div>

<!-- MAIN CONTENT -->
<main class="main-content d-flex flex-column">

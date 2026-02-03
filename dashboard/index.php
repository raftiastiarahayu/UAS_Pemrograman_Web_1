<?php 
include "../includes/session_check.php";
include "../includes/header.php";
include "../includes/sidebar.php";
include "../config/database.php";

$user_id = $_SESSION["user_id"];

/* =========================
   STATISTIK DASHBOARD (USER-AWARE)
========================= */

// Pesanan bulan ini
$q_bulan_ini = mysqli_query($conn, "
    SELECT COUNT(*) as total
    FROM pesanan
    WHERE user_id = $user_id
    AND MONTH(tanggal) = MONTH(CURDATE())
    AND YEAR(tanggal) = YEAR(CURDATE())
");
$bulan_ini = mysqli_fetch_assoc($q_bulan_ini)['total'];

// Pesanan diproses
$q_proses = mysqli_query($conn, "
    SELECT COUNT(*) as total
    FROM pesanan
    WHERE user_id = $user_id
    AND status = 'Diproses'
");
$diproses = mysqli_fetch_assoc($q_proses)['total'];

// Pesanan selesai
$q_selesai = mysqli_query($conn, "
    SELECT COUNT(*) as total
    FROM pesanan
    WHERE user_id = $user_id
    AND status = 'Selesai'
");
$selesai = mysqli_fetch_assoc($q_selesai)['total'];

/* =========================
   DEADLINE TERDEKAT (USER-AWARE)
========================= */
$q_deadline = mysqli_query($conn, "
    SELECT pesanan.*, pelanggan.nama
    FROM pesanan
    JOIN pelanggan ON pesanan.pelanggan_id = pelanggan.id
    WHERE pesanan.user_id = $user_id
    AND status != 'Selesai'
    ORDER BY tanggal ASC
    LIMIT 5
");
?>

<div class="container-fluid px-4">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Dashboard</h3>
        <p class="text-muted mb-0">
            Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama']); ?></strong>
        </p>
        <p class="text-muted">USER ID AKTIF: <?= $user_id ?></p>
    </div>

    <!-- CARD STATISTIK -->
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1">Pesanan Bulan Ini</p>
                        <h3 class="mb-0"><?= $bulan_ini ?></h3>
                    </div>
                    <div class="icon-box bg-primary bg-opacity-10">
                        <i class="bi bi-calendar-check fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1">Pesanan Diproses</p>
                        <h3 class="mb-0"><?= $diproses ?></h3>
                    </div>
                    <div class="icon-box bg-warning bg-opacity-10">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1">Pesanan Selesai</p>
                        <h3 class="mb-0"><?= $selesai ?></h3>
                    </div>
                    <div class="icon-box bg-success bg-opacity-10">
                        <i class="bi bi-check-circle fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- TABEL DEADLINE -->
    <div class="card">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Pesanan Terdekat</h5>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Jenis Jahit</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php if (mysqli_num_rows($q_deadline) > 0): ?>
                        <?php $no=1; while($row=mysqli_fetch_assoc($q_deadline)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['jenis_jahit']) ?></td>
                            <td><?= $row['tanggal'] ?></td>
                            <td>
                                <span class="badge <?= $row['status']=='Selesai'?'bg-success':'bg-warning text-dark' ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Tidak ada data
                            </td>
                        </tr>
                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<?php
include "../includes/footer.php";
?>

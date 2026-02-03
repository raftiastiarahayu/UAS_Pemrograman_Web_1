<?php
include "../includes/session_check.php";
include "../includes/header.php";
include "../includes/sidebar.php";
include "../config/database.php";

// Ambil user_id dari session
$user_id = $_SESSION['user_id'];

// Query pesanan hanya milik user yang login
$query = mysqli_query($conn, "
    SELECT pesanan.*, pelanggan.nama 
    FROM pesanan 
    JOIN pelanggan ON pesanan.pelanggan_id = pelanggan.id
    WHERE pesanan.user_id = $user_id
    ORDER BY pesanan.id DESC
");
?>

<!-- MAIN CONTENT -->
<div class="main-content">

    <h3 class="mb-4">Data Pesanan</h3>

    <div class="card">
        <div class="card-body">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Jenis Jahit</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php if (mysqli_num_rows($query) > 0): ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($query)) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['jenis_jahit']) ?></td>
                            <td><?= $row['tanggal'] ?></td>
                            <td>
                                <?php if ($row['status'] == 'Proses'): ?>
                                    <span class="badge bg-warning text-dark">Proses</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Selesai</span>
                                <?php endif; ?>
                            </td>
                            <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                            <td>
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="hapus.php?id=<?= $row['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Hapus pesanan?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada data pesanan
                        </td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>

    <br>

    <a href="tambah.php" class="btn btn-sutura">
        <i class="bi bi-plus-circle"></i> Tambah Pesanan
    </a>

</div>
<!-- END MAIN CONTENT -->

<?php include "../includes/footer.php"; ?>

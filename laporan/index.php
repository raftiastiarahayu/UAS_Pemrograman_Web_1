<?php
include "../includes/session_check.php";
include "../includes/header.php";
include "../includes/sidebar.php";
include "../config/database.php";

$user_id = $_SESSION['user_id']; // ambil user id dari session

/* =====================
   FILTER BULAN & TAHUN
===================== */
$bulan = $_GET['bulan'] ?? '';
$tahun = $_GET['tahun'] ?? '';

$where = "WHERE pesanan.user_id = $user_id"; // wajib filter user_id dulu

if ($bulan && $tahun) {
    $where .= " AND MONTH(pesanan.tanggal) = '$bulan' 
                AND YEAR(pesanan.tanggal) = '$tahun'";
} elseif ($tahun) {
    $where .= " AND YEAR(pesanan.tanggal) = '$tahun'";
}

$query = mysqli_query($conn, "
    SELECT pesanan.*, pelanggan.nama 
    FROM pesanan
    JOIN pelanggan ON pesanan.pelanggan_id = pelanggan.id
    $where
    ORDER BY pesanan.tanggal DESC
");
?>

<div class="main-content">

<h3 class="mb-4">Laporan Pesanan</h3>

<div class="card mb-4">
    <div class="card-body">
        <form class="row g-3" method="GET">

            <!-- BULAN -->
            <div class="col-md-4">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-control">
                    <option value="">Semua Bulan</option>
                    <?php
                    $bulanList = [
                        "01"=>"Januari","02"=>"Februari","03"=>"Maret",
                        "04"=>"April","05"=>"Mei","06"=>"Juni",
                        "07"=>"Juli","08"=>"Agustus","09"=>"September",
                        "10"=>"Oktober","11"=>"November","12"=>"Desember"
                    ];
                    foreach ($bulanList as $key=>$val):
                    ?>
                        <option value="<?= $key ?>" <?= $bulan==$key?'selected':'' ?>>
                            <?= $val ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- TAHUN -->
            <div class="col-md-4">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-control">
                    <option value="">Semua Tahun</option>
                    <?php for($t=2023;$t<=2026;$t++): ?>
                        <option value="<?= $t ?>" <?= $tahun==$t?'selected':'' ?>>
                            <?= $t ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <!-- ACTION -->
            <div class="col-md-4 d-flex align-items-end gap-2">

                <!-- FILTER -->
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Filter
                </button>

                <!-- PDF -->
                <a href="export_pdf.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&user_id=<?= $user_id ?>"
                   class="btn btn-danger">
                    <i class="bi bi-file-earmark-pdf"></i> PDF
                </a>

                <!-- EXCEL -->
                <a href="export_excel.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&user_id=<?= $user_id ?>"
                   class="btn btn-success">
                    <i class="bi bi-file-earmark-excel"></i> Excel
                </a>

            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Jenis Jahit</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query) > 0): ?>
                    <?php $no=1; while($row=mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['tanggal'] ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['jenis_jahit']) ?></td>
                        <td>
                            <span class="badge <?= $row['status']=='Selesai'?'bg-success':'bg-warning text-dark' ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td>Rp <?= number_format($row['total'],0,',','.') ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Tidak ada data
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</div>

<?php include "../includes/footer.php"; ?>

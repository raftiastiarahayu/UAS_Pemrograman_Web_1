<?php
include "../includes/session_check.php";
include "../config/database.php";

$user_id = $_SESSION['user_id'];

$dari   = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';

$where = "WHERE pesanan.user_id = $user_id";

if ($dari && $sampai) {
    $where .= " AND pesanan.tanggal BETWEEN '$dari' AND '$sampai'";
}

$data = mysqli_query($conn, "
    SELECT pesanan.*, pelanggan.nama
    FROM pesanan
    JOIN pelanggan ON pesanan.pelanggan_id = pelanggan.id
    $where
    ORDER BY pesanan.tanggal DESC
");
?>


<!DOCTYPE html>
<html>
<head>
<title>Laporan Pesanan</title>
<style>
body{font-family:Arial}
h2{text-align:center}
table{width:100%;border-collapse:collapse}
th,td{border:1px solid #000;padding:8px;font-size:12px}
th{background:#3f5f5b;color:#fff}
@media print{button{display:none}}
</style>
</head>
<body>

<button onclick="window.print()">🖨 Cetak / Save PDF</button>

<h2>Laporan Pesanan</h2>

<table>
<tr>
<th>No</th><th>Tanggal</th><th>Pelanggan</th>
<th>Jenis Jahit</th><th>Status</th><th>Total</th>
</tr>

<?php $no=1; while($r=mysqli_fetch_assoc($data)): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $r['tanggal'] ?></td>
<td><?= $r['nama'] ?></td>
<td><?= $r['jenis_jahit'] ?></td>
<td><?= $r['status'] ?></td>
<td>Rp <?= number_format($r['total'],0,',','.') ?></td>
</tr>
<?php endwhile; ?>

</table>
</body>
</html>

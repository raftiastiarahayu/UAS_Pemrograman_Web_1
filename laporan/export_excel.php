<?php
include "../includes/session_check.php";
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/* =====================
   USER LOGIN
===================== */
$user_id = $_SESSION['user_id'];

/* =====================
   FILTER BULAN & TAHUN
===================== */
$bulan = $_GET['bulan'] ?? '';
$tahun = $_GET['tahun'] ?? '';

$where = "WHERE pesanan.user_id = $user_id";

if ($bulan && $tahun) {
    $where .= " AND MONTH(pesanan.tanggal) = '$bulan'
                AND YEAR(pesanan.tanggal) = '$tahun'";
} elseif ($tahun) {
    $where .= " AND YEAR(pesanan.tanggal) = '$tahun'";
}

/* =====================
   QUERY DATA
===================== */
$query = mysqli_query($conn, "
    SELECT pesanan.*, pelanggan.nama
    FROM pesanan
    JOIN pelanggan ON pesanan.pelanggan_id = pelanggan.id
    $where
    ORDER BY pesanan.tanggal DESC
");

/* =====================
   BUAT FILE EXCEL
===================== */
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Laporan Pesanan');

/* HEADER */
$sheet->fromArray([
    ['No', 'Tanggal', 'Pelanggan', 'Jenis Jahit', 'Status', 'Total']
], null, 'A1');

/* DATA */
$rowExcel = 2;
$no = 1;

while ($row = mysqli_fetch_assoc($query)) {
    $sheet->fromArray([
        $no++,
        $row['tanggal'],
        $row['nama'],
        $row['jenis_jahit'],
        $row['status'],
        $row['total']
    ], null, 'A' . $rowExcel);
    $rowExcel++;
}

/* AUTO WIDTH */
foreach (range('A', 'F') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

/* FORMAT RUPIAH */
$sheet->getStyle('F2:F' . ($rowExcel - 1))
      ->getNumberFormat()
      ->setFormatCode('#,##0');

/* =====================
   OUTPUT DOWNLOAD
===================== */
$filename = "Laporan_Pesanan.xlsx";
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;

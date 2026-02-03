<?php
include "../includes/session_check.php";
include "../includes/header.php";
include "../includes/sidebar.php";
include "../config/database.php";

$user_id = $_SESSION['user_id'];

// pelanggan hanya milik user
$pelanggan = mysqli_query($conn, "
    SELECT * FROM pelanggan 
    WHERE user_id = $user_id 
    ORDER BY nama ASC
");

if (isset($_POST['simpan'])) {
    $pelanggan_id = $_POST['pelanggan_id'];
    $jenis_jahit  = $_POST['jenis_jahit'];
    $tanggal      = $_POST['tanggal'];
    $status       = $_POST['status'];
    $total        = $_POST['total'];

    mysqli_query($conn, "
        INSERT INTO pesanan 
        (user_id, pelanggan_id, jenis_jahit, tanggal, status, total)
        VALUES 
        ($user_id, '$pelanggan_id', '$jenis_jahit', '$tanggal', '$status', '$total')
    ");

    header("Location: index.php");
    exit;
}
?>

<h3 class="mb-4">Tambah Pesanan</h3>

<div class="card">
    <div class="card-body">
        <form method="post">

            <div class="mb-3">
                <label class="form-label">Pelanggan</label>
                <select name="pelanggan_id" class="form-select" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php while ($p = mysqli_fetch_assoc($pelanggan)) : ?>
                        <option value="<?= $p['id'] ?>">
                            <?= $p['nama'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Jahit</label>
                <input type="text" name="jenis_jahit" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="Proses">Proses</option>
                    <option value="Selesai">Selesai</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Total (Rp)</label>
                <input type="number" name="total" class="form-control" required>
            </div>

            <button type="submit" name="simpan" class="btn btn-sutura">
                <i class="bi bi-save"></i> Simpan
            </button>

            <a href="index.php" class="btn btn-secondary ms-2">Batal</a>
        </form>
    </div>
</div>

</div></div>

<?php include "../includes/footer.php"; ?>

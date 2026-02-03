<?php
include "../includes/session_check.php";
include "../includes/header.php";
include "../includes/sidebar.php";
include "../config/database.php";

$user_id = $_SESSION['user_id'];
$id = $_GET['id'] ?? 0;

// ambil pesanan MILIK user
$pesanan = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT * FROM pesanan 
        WHERE id='$id' AND user_id=$user_id
    ")
);

if (!$pesanan) {
    header("Location: index.php");
    exit;
}

// pelanggan milik user
$pelanggan = mysqli_query($conn, "
    SELECT * FROM pelanggan 
    WHERE user_id = $user_id 
    ORDER BY nama ASC
");

if (isset($_POST['update'])) {
    $pelanggan_id = $_POST['pelanggan_id'];
    $jenis_jahit  = $_POST['jenis_jahit'];
    $tanggal      = $_POST['tanggal'];
    $status       = $_POST['status'];
    $total        = $_POST['total'];

    mysqli_query($conn, "
        UPDATE pesanan SET
            pelanggan_id='$pelanggan_id',
            jenis_jahit='$jenis_jahit',
            tanggal='$tanggal',
            status='$status',
            total='$total'
        WHERE id='$id' AND user_id=$user_id
    ");

    header("Location: index.php");
    exit;
}
?>

<h3 class="mb-4">Edit Pesanan</h3>

<div class="card">
    <div class="card-body">
        <form method="post">

            <div class="mb-3">
                <label class="form-label">Pelanggan</label>
                <select name="pelanggan_id" class="form-select" required>
                    <?php while ($p = mysqli_fetch_assoc($pelanggan)) : ?>
                        <option value="<?= $p['id'] ?>"
                            <?= $p['id'] == $pesanan['pelanggan_id'] ? 'selected' : '' ?>>
                            <?= $p['nama'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Jahit</label>
                <input type="text" name="jenis_jahit" class="form-control"
                       value="<?= $pesanan['jenis_jahit'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control"
                       value="<?= $pesanan['tanggal'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="Proses" <?= $pesanan['status']=='Proses'?'selected':'' ?>>Proses</option>
                    <option value="Selesai" <?= $pesanan['status']=='Selesai'?'selected':'' ?>>Selesai</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Total (Rp)</label>
                <input type="number" name="total" class="form-control"
                       value="<?= $pesanan['total'] ?>" required>
            </div>

            <button type="submit" name="update" class="btn btn-sutura">
                <i class="bi bi-save"></i> Update
            </button>

            <a href="index.php" class="btn btn-secondary ms-2">Batal</a>
        </form>
    </div>
</div>

</div></div>

<?php include "../includes/footer.php"; ?>

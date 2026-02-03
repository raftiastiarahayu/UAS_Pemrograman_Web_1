<?php
include "../includes/session_check.php";
include "../includes/header.php";
include "../includes/sidebar.php";
include "../config/database.php";

$user_id = $_SESSION['user_id']; // WAJIB

if (isset($_POST['simpan'])) {
    $nama    = $_POST['nama'];
    $no_telp = $_POST['no_telp'];
    $alamat  = $_POST['alamat'];

    $query = mysqli_query($conn, "
        INSERT INTO pelanggan (user_id, nama, no_telp, alamat)
        VALUES ($user_id, '$nama', '$no_telp', '$alamat')
    ");

    if ($query) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menyimpan data";
    }
}
?>

<h3 class="mb-4">Tambah Pelanggan</h3>

<div class="card">
    <div class="card-body">
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telp" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" required></textarea>
            </div>

            <button type="submit" name="simpan" class="btn btn-sutura">
                <i class="bi bi-save"></i> Simpan
            </button>

            <a href="index.php" class="btn btn-secondary ms-2">Batal</a>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>

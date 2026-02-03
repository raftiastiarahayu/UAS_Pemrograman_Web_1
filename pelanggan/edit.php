<?php
include "../includes/session_check.php";
include "../includes/header.php";
include "../includes/sidebar.php";
include "../config/database.php";

$user_id = $_SESSION['user_id'];
$id = $_GET['id'];

// AMBIL DATA HANYA MILIK USER LOGIN
$query_data = mysqli_query($conn, "
    SELECT * FROM pelanggan 
    WHERE id = '$id' AND user_id = $user_id
");

$data = mysqli_fetch_assoc($query_data);

// JIKA DATA TIDAK DITEMUKAN → STOP
if (!$data) {
    echo "<script>alert('Data tidak ditemukan');window.location='index.php';</script>";
    exit;
}

if (isset($_POST['update'])) {
    $nama    = $_POST['nama'];
    $no_telp = $_POST['no_telp'];
    $alamat  = $_POST['alamat'];

    $update = mysqli_query($conn, "
        UPDATE pelanggan SET
            nama    = '$nama',
            no_telp = '$no_telp',
            alamat  = '$alamat'
        WHERE id = '$id' AND user_id = $user_id
    ");

    if ($update) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal update data";
    }
}
?>

<h3 class="mb-4">Edit Pelanggan</h3>

<div class="card">
    <div class="card-body">
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control"
                       value="<?= htmlspecialchars($data['nama']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telp" class="form-control"
                       value="<?= htmlspecialchars($data['no_telp']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($data['alamat']) ?></textarea>
            </div>

            <button type="submit" name="update" class="btn btn-sutura">
                <i class="bi bi-save"></i> Update
            </button>

            <a href="index.php" class="btn btn-secondary ms-2">Batal</a>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>

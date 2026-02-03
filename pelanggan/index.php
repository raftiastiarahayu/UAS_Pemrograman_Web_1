<?php 
include "../includes/session_check.php";
include "../includes/header.php";
include "../includes/sidebar.php";
include "../config/database.php";

// Ambil user_id dari session
$user_id = $_SESSION['user_id'];

// Query pelanggan hanya untuk akun yang login
$query = mysqli_query($conn, "
    SELECT * 
    FROM pelanggan 
    WHERE user_id = $user_id
    ORDER BY id DESC
");
?>

<h3 class="mb-4">Data Pelanggan</h3>

<div class="card">
    <div class="card-body">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query) > 0): ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($query)) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['no_telp']) ?></td>
                            <td><?= htmlspecialchars($row['alamat']) ?></td>
                            <td>
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="hapus.php?id=<?= $row['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus data?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Belum ada data pelanggan
                        </td>
                    </tr>
                <?php endif; ?>                
            </tbody>
        </table>
    </div>
</div>
<br>
<a href="tambah.php" class="btn btn-sutura">
    <i class="bi bi-plus-circle"></i> Tambah Pelanggan
</a>

<?php include "../includes/footer.php"; ?>
</body>
</html>

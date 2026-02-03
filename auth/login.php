<?php
session_start();
include "../config/database.php";

if (isset($_POST['login'])) {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");
    $user  = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['login']   = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama']    = $user['nama'];

        header("Location: ../dashboard/index.php");
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | SUTURA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-login">

<div class="container">
    <div class="row justify-content-center align-items-center vh-100">
        <div class="col-md-5">

            <div class="card border-0">
                <div class="card-body p-4">

                    <!-- TITLE -->
                    <div class="text-center mb-4">
                        <h2 class="fw-bold" style="color:var(--sage-dark)">SUTURA</h2>
                        <p class="text-muted mb-0">Sistem Manajemen Jasa Jahit</p>
                    </div>

                    <!-- FORM -->
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" name="login" class="btn btn-sutura w-100 mt-2">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <small>
                            Belum punya akun?
                            <a href="register.php" class="text-decoration-none fw-semibold">
                                Daftar sekarang
                            </a>
                        </small>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- MODAL ERROR -->
<?php if (isset($error)) : ?>
<div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-body text-center p-4">
                <i class="bi bi-x-circle-fill text-danger fs-1"></i>
                <h5 class="mt-3">Login Gagal</h5>
                <p class="text-muted"><?= $error ?></p>
                <button class="btn btn-sutura-outline mt-2" data-bs-dismiss="modal">
                    Coba Lagi
                </button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php if (isset($error)) : ?>
<script>
    new bootstrap.Modal(document.getElementById('loginModal')).show();
</script>
<?php endif; ?>

</body>
</html>

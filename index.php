<?php 
session_start(); 
if(isset($_SESSION['id_user'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Tugas | Autentikasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="login-body d-flex align-items-center">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card login-card p-4">
                <div class="card-body">
                    <h4 class="text-center mb-4 fw-bold text-primary">To-Do List System</h4>
                    
                    <?php if(isset($_GET['pesan'])): ?>
                        <div class="alert alert-info py-2 small text-center"><?= htmlspecialchars($_GET['pesan']) ?></div>
                    <?php endif; ?>

                    <ul class="nav nav-pills nav-justified mb-4" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-login-tab" data-bs-toggle="pill" data-bs-target="#pills-login" type="button" role="tab">Masuk</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-register-tab" data-bs-toggle="pill" data-bs-target="#pills-register" type="button" role="tab">Daftar Akun</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-login" role="tabpanel">
                            <form action="aksi.php?action=login" method="POST">
                                <div class="mb-3">
                                    <label class="form-label small fw-medium">Username</label>
                                    <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label small fw-medium">Password</label>
                                    <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Masuk ke Dashboard</button>
                            </form>
                        </div>

                        <div class="tab-pane fade" id="pills-register" role="tabpanel">
                            <form action="aksi.php?action=register" method="POST">
                                <div class="mb-3">
                                    <label class="form-label small fw-medium">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control" required placeholder="Nama lengkap Anda">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-medium">Username</label>
                                    <input type="text" name="username" class="form-control" required placeholder="Buat nama pengguna">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label small fw-medium">Password</label>
                                    <input type="password" name="password" class="form-control" required placeholder="Buat sandi rumit">
                                </div>
                                <button type="submit" class="btn btn-success w-100">Registrasi Sekarang</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
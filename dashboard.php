<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// READ: Ambil data Kategori milik user
$stmtKat = $pdo->prepare("SELECT * FROM kategori WHERE id_user = ?");
$stmtKat->execute([$id_user]);
$kategori = $stmtKat->fetchAll();

// READ: Ambil data Tugas (JOIN dengan kategori) milik user
$stmtTugas = $pdo->prepare("
    SELECT t.*, k.nama_kategori 
    FROM tugas t 
    JOIN kategori k ON t.id_kategori = k.id_kategori 
    WHERE t.id_user = ? 
    ORDER BY t.status_tugas ASC, t.tenggat_waktu ASC
");
$stmtTugas->execute([$id_user]);
$tugas = $stmtTugas->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Kerja | To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">✎TO DO LIST</a>
        <div class="d-flex text-white align-items-center">
            <span class="me-3 bg-white text-dark btn btn-sm rounded-pill py-1 px-3 fs-7 fw-medium">👤 <?= htmlspecialchars($_SESSION['nama_lengkap']) ?></span>
            <a href="logout.php" class="btn btn-sm btn-danger px-3 py-1 m-0">Keluar</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row">
        
        <div class="col-lg-4 col-md-5 mb-4">
            <div class="card p-3 shadow-sm border-0">
                <div class="card-body">
                    
                    <h5 class="card-title text-dark mb-3 fw-bold">Buat Tugas Baru</h5>
                    <form action="aksi.php?action=tambah_tugas" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Nama Agenda</label>
                            <input type="text" name="judul_tugas" class="form-control" required placeholder="Mengerjakan tugas...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Klasifikasi / Kategori</label>
                            <select name="id_kategori" class="form-select" required>
                                <?php foreach($kategori as $k): ?>
                                    <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Deskripsi Detail</label>
                            <textarea name="deskripsi" class="form-control" rows="2" placeholder="Catatan tambahan..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-medium">Batas Waktu (Due Date)</label>
                            <input type="date" name="tenggat_waktu" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100 mt-2">Tambahkan Tugas</button>
                    </form>

                    <hr class="text-muted my-4" style="opacity: 0.15;">

                    <h5 class="card-title text-dark mb-2 fw-bold" style="font-size: 1.05rem;">Kelola Kategori</h5>
                    <p class="text-muted small mb-3">Tambahkan kategori jika tidak ada pada pilihan di atas.</p>
                    
                    <form action="aksi.php?action=tambah_kategori" method="POST" class="mb-3">
                        <div class="input-group">
                            <input type="text" name="nama_kategori" class="form-control form-control-sm" placeholder="Nama kategori baru..." required>
                            <button class="btn btn-sm btn-primary px-3" type="submit">Tambah</button>
                        </div>
                    </form>
                    
                    <div class="d-flex flex-wrap gap-2 pt-1 custom-scroll" style="max-height: 150px; overflow-y: auto;">
                        <?php foreach($kategori as $k): ?>
                            <div class="badge bg-light text-dark border d-flex align-items-center gap-2 py-2 px-3 rounded-pill" style="font-weight: 500; font-size: 0.85rem;">
                                <span>🏷️ <?= htmlspecialchars($k['nama_kategori']) ?></span>
                                <a href="aksi.php?action=hapus_kategori&id=<?= $k['id_kategori'] ?>" 
                                   class="text-danger fw-bold text-decoration-none" 
                                   style="font-size: 1.1rem; line-height: 1;"
                                   onclick="return confirm('Menghapus kategori akan menghapus semua tugas di dalamnya. Lanjutkan?')">&times;</a>
                            </div>
                        <?php endforeach; ?>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-8 col-md-7">
            <div class="card p-3 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">Daftar Agenda Kegiatan</h5>
                    <div class="list-group">
                        <?php if(count($tugas) == 0): ?>
                            <div class="text-center p-5 text-muted bg-white border rounded-3">
                                <p class="mb-0 small">Belum ada agenda terdaftar. Semua urusan telah selesai!</p>
                            </div>
                        <?php endif; ?>

                        <?php foreach($tugas as $t): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center <?= $t['status_tugas'] == 'Selesai' ? 'task-done' : '' ?>">
                                <div class="pe-3">
                                    <h6 class="mb-1 fw-semibold <?= $t['status_tugas'] == 'Selesai' ? 'text-decoration-line-through text-muted' : '' ?>">
                                        <?= htmlspecialchars($t['judul_tugas']) ?>
                                    </h6>
                                    <span class="badge-cate"><?= htmlspecialchars($t['nama_kategori']) ?></span>
                                    <small class="ms-2 text-danger fw-medium">📅 Target: <?= htmlspecialchars($t['tenggat_waktu']) ?></small>
                                    <p class="mb-0 small mt-2 text-secondary"><?= htmlspecialchars($t['deskripsi']) ?></p>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <?php if($t['status_tugas'] == 'Belum'): ?>
                                        <a href="aksi.php?action=selesai&id=<?= $t['id_tugas'] ?>" class="btn btn-sm btn-success py-1 px-2 fs-7">Selesai</a>
                                    <?php endif; ?>
                                    <button class="btn btn-sm btn-warning py-1 px-2 fs-7" data-bs-toggle="modal" data-bs-target="#editModal<?= $t['id_tugas'] ?>">Edit</button>
                                    <a href="aksi.php?action=hapus&id=<?= $t['id_tugas'] ?>" class="btn btn-sm btn-danger py-1 px-2 fs-7" onclick="return confirm('Hapus permanen tugas ini?')">Hapus</a>
                                </div>
                            </div>

                            <div class="modal fade" id="editModal<?= $t['id_tugas'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title fw-bold">Modifikasi Data Tugas</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="aksi.php?action=edit_tugas&id=<?= $t['id_tugas'] ?>" method="POST">
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small">Nama Agenda</label>
                                                    <input type="text" name="judul_tugas" class="form-control" value="<?= htmlspecialchars($t['judul_tugas']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small">Kategori</label>
                                                    <select name="id_kategori" class="form-select" required>
                                                        <?php foreach($kategori as $k): ?>
                                                            <option value="<?= $k['id_kategori'] ?>" <?= $k['id_kategori'] == $t['id_kategori'] ? 'selected' : '' ?>><?= htmlspecialchars($k['nama_kategori']) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small">Deskripsi</label>
                                                    <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($t['deskripsi']) ?></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small">Tenggat Waktu</label>
                                                    <input type="date" name="tenggat_waktu" class="form-control" value="<?= htmlspecialchars($t['tenggat_waktu']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small">Status Penyelesaian</label>
                                                    <select name="status_tugas" class="form-select">
                                                        <option value="Belum" <?= $t['status_tugas'] == 'Belum' ? 'selected' : '' ?>>Belum Selesai</option>
                                                        <option value="Selesai" <?= $t['status_tugas'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                <button type="submit" class="btn btn-sm btn-primary">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
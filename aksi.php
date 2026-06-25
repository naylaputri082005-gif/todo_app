<?php
session_start();
require 'koneksi.php';

$action = $_GET['action'] ?? '';

// 1. PROSES REGISTRASI
if ($action == 'register') {
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hash_pass = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO pengguna (nama_lengkap, username, password) VALUES (?, ?, ?)");
        $stmt->execute([$nama_lengkap, $username, $hash_pass]);
        $id_user_baru = $pdo->lastInsertId();

        // Otomatis buat kategori default pas pertama daftar
        $stmtKat = $pdo->prepare("INSERT INTO kategori (id_user, nama_kategori) VALUES (?, 'Umum'), (?, 'Tugas')");
        $stmtKat->execute([$id_user_baru, $id_user_baru]);

        header("Location: index.php?pesan=Registrasi Berhasil! Silakan Login.");
    } catch (PDOException $e) {
        header("Location: index.php?pesan=Gagal, username sudah terpakai.");
    }
}

// 2. PROSES LOGIN
if ($action == 'login') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM pengguna WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        header("Location: dashboard.php");
    } else {
        header("Location: index.php?pesan=Gagal, kombinasi akun keliru.");
    }
}

// Proteksi Keamanan Sesi untuk Akses Data di bawah ini
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

// 3. CREATE TUGAS
if ($action == 'tambah_tugas') {
    $id_kategori = $_POST['id_kategori'];
    $judul_tugas = $_POST['judul_tugas'];
    $deskripsi = $_POST['deskripsi'];
    $tenggat_waktu = $_POST['tenggat_waktu'];

    $stmt = $pdo->prepare("INSERT INTO tugas (id_user, id_kategori, judul_tugas, deskripsi, tenggat_waktu) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['id_user'], $id_kategori, $judul_tugas, $deskripsi, $tenggat_waktu]);
    header("Location: dashboard.php");
}

// 4. UPDATE TUGAS LENGKAP VIA MODAL
if ($action == 'edit_tugas') {
    $id_tugas = $_GET['id'];
    $judul_tugas = $_POST['judul_tugas'];
    $id_kategori = $_POST['id_kategori'];
    $deskripsi = $_POST['deskripsi'];
    $tenggat_waktu = $_POST['tenggat_waktu'];
    $status_tugas = $_POST['status_tugas'];

    $stmt = $pdo->prepare("UPDATE tugas SET id_kategori = ?, judul_tugas = ?, deskripsi = ?, tenggat_waktu = ?, status_tugas = ? WHERE id_tugas = ? AND id_user = ?");
    $stmt->execute([$id_kategori, $judul_tugas, $deskripsi, $tenggat_waktu, $status_tugas, $id_tugas, $_SESSION['id_user']]);
    header("Location: dashboard.php");
}

// 5. UPDATE QUICK STATUS (CEKLIS)
if ($action == 'selesai') {
    $id_tugas = $_GET['id'];
    $stmt = $pdo->prepare("UPDATE tugas SET status_tugas = 'Selesai' WHERE id_tugas = ? AND id_user = ?");
    $stmt->execute([$id_tugas, $_SESSION['id_user']]);
    header("Location: dashboard.php");
}

// 6. DELETE TUGAS
if ($action == 'hapus') {
    $id_tugas = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM tugas WHERE id_tugas = ? AND id_user = ?");
    $stmt->execute([$id_tugas, $_SESSION['id_user']]);
    header("Location: dashboard.php");
}

// 7. CREATE KATEGORI
if ($action == 'tambah_kategori') {
    $nama_kategori = $_POST['nama_kategori'];
    $stmt = $pdo->prepare("INSERT INTO kategori (id_user, nama_kategori) VALUES (?, ?)");
    $stmt->execute([$_SESSION['id_user'], $nama_kategori]);
    header("Location: dashboard.php");
}

// 8. DELETE KATEGORI
if ($action == 'hapus_kategori') {
    $id_kategori = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM kategori WHERE id_kategori = ? AND id_user = ?");
    $stmt->execute([$id_kategori, $_SESSION['id_user']]);
    header("Location: dashboard.php");
}
?>
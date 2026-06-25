<?php
// Gunakan data ini sesuai dengan yang tertera di cPanel kamu
$host = "sql105.infinityfree.com"; 
$user = "if0_42266635";             
$pass = "5VYRRkUrsDUr";          
$db   = "if0_42266635_db_todolist";    

try {
    // Membuat koneksi ke database menggunakan PDO
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    
    // Mengatur mode error ke Exception agar mudah didebug
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Jika kode sampai di sini, artinya koneksi berhasil
    // echo "Koneksi ke database berhasil!"; 
} catch(PDOException $e) {
    // Jika ada error, akan muncul pesan di bawah ini
    die("Koneksi database gagal: " . $e->getMessage());
}
?>
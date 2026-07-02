<?php
// Setup database dan tabel otomatis
$host     = "localhost";
$user     = "root";
$password = "";

$conn = mysqli_connect($host, $user, $password);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Buat database
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS tugas6_login");
mysqli_select_db($conn, "tugas6_login");

// Buat tabel users
$sql_table = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(32) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

mysqli_query($conn, $sql_table);

// Cek apakah sudah ada user
$cek = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$row = mysqli_fetch_assoc($cek);

if ($row['total'] == 0) {
    // Insert user default (password: admin123 → md5)
    $pass_md5 = md5("admin123");
    mysqli_query($conn, "INSERT INTO users (nama, username, password) VALUES ('Administrator', 'admin', '$pass_md5')");
    
    // Insert user tambahan
    $pass2 = md5("user123");
    mysqli_query($conn, "INSERT INTO users (nama, username, password) VALUES ('Bagus M. Ridwan', 'bagus', '$pass2')");
    
    echo "<div style='font-family:sans-serif; padding:20px; background:#d4edda; color:#155724; border-radius:8px;'>
        ✅ <strong>Setup berhasil!</strong><br><br>
        Database <strong>tugas6_login</strong> dan tabel <strong>users</strong> sudah dibuat.<br><br>
        <strong>Akun tersedia:</strong><br>
        👤 Username: <code>admin</code> | Password: <code>admin123</code><br>
        👤 Username: <code>bagus</code> | Password: <code>user123</code><br><br>
        <a href='login.php' style='background:#28a745; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>→ Pergi ke Halaman Login</a>
    </div>";
} else {
    echo "<div style='font-family:sans-serif; padding:20px; background:#fff3cd; color:#856404; border-radius:8px;'>
        ⚠️ Database sudah ada sebelumnya.<br>
        <a href='login.php' style='background:#ffc107; color:#333; padding:10px 20px; text-decoration:none; border-radius:5px; display:inline-block; margin-top:10px;'>→ Pergi ke Halaman Login</a>
    </div>";
}

mysqli_close($conn);
?>

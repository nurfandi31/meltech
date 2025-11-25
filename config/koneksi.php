<?php
$host = "localhost"; // Ganti dengan nama server Anda
$user = "meltechs_solusindo"; // Ganti dengan nama pengguna database Anda
$pass = "meltechs_solusindo"; // Ganti dengan kata sandi database Anda
$db = "meltechs_solusindo"; // Ganti dengan nama database Anda

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// echo "Koneksi berhasil";

// Menutup koneksi
mysqli_select_db($conn, $db);
?>

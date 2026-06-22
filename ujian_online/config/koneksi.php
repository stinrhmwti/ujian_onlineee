<?php
// config/koneksi.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ujian_online";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
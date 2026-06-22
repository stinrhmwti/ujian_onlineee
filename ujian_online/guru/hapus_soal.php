<?php
// guru/hapus_soal.php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'guru') {
    header("Location: ../auth/login.php");
    exit;
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("DELETE FROM soal WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
header("Location: soal.php");
exit;
?>
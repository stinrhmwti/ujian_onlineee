<?php
// murid/hasil.php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'murid') {
    header("Location: ../auth/login.php");
    exit;
}

$id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT h.*, m.nama_mapel, k.nama_kategori 
        FROM hasil_ujian h 
        JOIN mapel m ON h.mapel_id = m.id 
        JOIN kategori_ujian k ON h.kategori_id = k.id 
        WHERE h.id = ? AND h.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$hasil = $stmt->get_result()->fetch_assoc();

if (!$hasil) { header("Location: dashboard.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Ujian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white text-center">
            <h2><i class="bi bi-trophy-fill"></i> Hasil Ujian</h2>
        </div>
        <div class="card-body text-center">
            <h4><?= $hasil['nama_mapel'] ?></h4>
            <h5 class="text-muted"><?= $hasil['nama_kategori'] ?></h5>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <h5 class="text-success"><i class="bi bi-check-circle"></i> Benar</h5>
                    <h2><?= $hasil['jumlah_benar'] ?></h2>
                </div>
                <div class="col-md-4">
                    <h5 class="text-danger"><i class="bi bi-x-circle"></i> Salah</h5>
                    <h2><?= $hasil['jumlah_salah'] ?></h2>
                </div>
                <div class="col-md-4">
                    <h5 class="text-primary"><i class="bi bi-graph-up"></i> Nilai</h5>
                    <h2><?= $hasil['nilai'] ?></h2>
                </div>
            </div>
            <hr>
            <p class="text-muted"><i class="bi bi-calendar"></i> <?= date('d-m-Y H:i', strtotime($hasil['tanggal'])) ?></p>
            <a href="dashboard.php" class="btn btn-primary"><i class="bi bi-house"></i> Dashboard</a>
            <a href="raport.php" class="btn btn-info"><i class="bi bi-file-earmark-medical"></i> Lihat Raport</a>
        </div>
    </div>
</div>
</body>
</html>
<?php
// guru/nilai.php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'guru') {
    header("Location: ../auth/login.php");
    exit;
}

$sql = "SELECT h.*, u.nama, u.username, m.nama_mapel, k.nama_kategori 
        FROM hasil_ujian h 
        JOIN users u ON h.user_id = u.id 
        JOIN mapel m ON h.mapel_id = m.id 
        JOIN kategori_ujian k ON h.kategori_id = k.id 
        ORDER BY h.tanggal DESC";
$hasil = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nilai Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand"><i class="bi bi-graph-up"></i> Nilai Siswa</span>
        <a href="dashboard.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Dashboard</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Mapel</th>
                        <th>Kategori</th>
                        <th class="text-center">Benar</th>
                        <th class="text-center">Salah</th>
                        <th class="text-center">Nilai</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($hasil->num_rows == 0): ?>
                        <tr><td colspan="8" class="text-center">Belum ada data</td></tr>
                    <?php else: $no=1; while($h = $hasil->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $h['nama'] ?></td>
                            <td><?= $h['nama_mapel'] ?></td>
                            <td><span class="badge bg-info"><?= $h['nama_kategori'] ?></span></td>
                            <td class="text-center"><span class="badge bg-success"><?= $h['jumlah_benar'] ?></span></td>
                            <td class="text-center"><span class="badge bg-danger"><?= $h['jumlah_salah'] ?></span></td>
                            <td class="text-center"><strong><?= $h['nilai'] ?></strong></td>
                            <td><?= date('d-m-Y H:i', strtotime($h['tanggal'])) ?></td>
                        </tr>
                    <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
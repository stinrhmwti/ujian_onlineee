<?php
// murid/raport.php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'murid') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$siswa = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

// Ambil data raport per mapel per kategori
$sql = "SELECT 
            m.nama_mapel,
            k.nama_kategori,
            COUNT(h.id) AS jumlah_ujian,
            COALESCE(ROUND(AVG(h.nilai), 2), 0) AS rata_rata,
            COALESCE(MAX(h.nilai), 0) AS nilai_tertinggi,
            COALESCE(MIN(h.nilai), 0) AS nilai_terendah
        FROM mapel m
        CROSS JOIN kategori_ujian k
        LEFT JOIN hasil_ujian h ON h.mapel_id = m.id AND h.kategori_id = k.id AND h.user_id = $user_id
        GROUP BY m.id, k.id
        ORDER BY m.nama_mapel, k.id";
$raport = $conn->query($sql);

function getPredikat($nilai) {
    if ($nilai >= 85) return ['A', 'Sangat Baik', 'success'];
    if ($nilai >= 75) return ['B', 'Baik', 'primary'];
    if ($nilai >= 65) return ['C', 'Cukup', 'warning'];
    if ($nilai > 0)   return ['D', 'Kurang', 'danger'];
    return ['-', 'Belum Ujian', 'secondary'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Raport Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @media print {
            .no-print { display: none !important; }
        }
        .raport-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px 10px 0 0;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success no-print">
    <div class="container">
        <span class="navbar-brand"><i class="bi bi-file-earmark-medical"></i> Raport Saya</span>
        <div>
            <a href="dashboard.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Dashboard</a>
            <button onclick="window.print()" class="btn btn-warning btn-sm"><i class="bi bi-printer"></i> Cetak</button>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <div class="card shadow">
        <div class="raport-header text-center">
            <h2><i class="bi bi-journal-bookmark"></i> RAPORT PESERTA DIDIK</h2>
            <p class="mb-0">Tahun Ajaran 2025/2026 - Semester Genap</p>
        </div>
        
        <div class="card-body p-4">
            <div class="row mb-4">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr><td width="120"><strong>Nama</strong></td><td>: <?= $siswa['nama'] ?></td></tr>
                        <tr><td><strong>NIS</strong></td><td>: <?= $siswa['nis'] ?? '-' ?></td></tr>
                        <tr><td><strong>Username</strong></td><td>: <?= $siswa['username'] ?></td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr><td width="120"><strong>Kelas</strong></td><td>: <?= $siswa['kelas'] ?? '-' ?></td></tr>
                        <tr><td><strong>Tanggal Cetak</strong></td><td>: <?= date('d F Y') ?></td></tr>
                    </table>
                </div>
            </div>

            <h4 class="mb-3"><i class="bi bi-table"></i> Nilai Per Mata Pelajaran & Kategori</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Mata Pelajaran</th>
                            <th>Kategori</th>
                            <th class="text-center">Jml Ujian</th>
                            <th class="text-center">Rata-rata</th>
                            <th class="text-center">Tertinggi</th>
                            <th class="text-center">Terendah</th>
                            <th class="text-center">Predikat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        $total_rata = 0;
                        $jumlah_aktif = 0;
                        while($r = $raport->fetch_assoc()): 
                            $p = getPredikat($r['rata_rata']);
                            if ($r['jumlah_ujian'] > 0) {
                                $total_rata += $r['rata_rata'];
                                $jumlah_aktif++;
                            }
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= $r['nama_mapel'] ?></strong></td>
                                <td><span class="badge bg-info"><?= $r['nama_kategori'] ?></span></td>
                                <td class="text-center"><?= $r['jumlah_ujian'] ?>x</td>
                                <td class="text-center">
                                    <?php if ($r['jumlah_ujian'] > 0): ?>
                                        <span class="badge bg-<?= $p[2] ?>"><?= $r['rata_rata'] ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center"><?= $r['jumlah_ujian'] > 0 ? $r['nilai_tertinggi'] : '-' ?></td>
                                <td class="text-center"><?= $r['jumlah_ujian'] > 0 ? $r['nilai_terendah'] : '-' ?></td>
                                <td class="text-center"><span class="badge bg-<?= $p[2] ?>"><?= $p[0] ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-warning">
                            <td colspan="4" class="text-end"><strong>RATA-RATA KESELURUHAN</strong></td>
                            <td colspan="4" class="text-center">
                                <strong class="fs-5"><?= $jumlah_aktif > 0 ? round($total_rata / $jumlah_aktif, 2) : '-' ?></strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="alert alert-info mt-4">
                <strong><i class="bi bi-info-circle"></i> Keterangan Predikat:</strong><br>
                <span class="badge bg-success">A</span> = Sangat Baik (85-100) &nbsp;
                <span class="badge bg-primary">B</span> = Baik (75-84) &nbsp;
                <span class="badge bg-warning">C</span> = Cukup (65-74) &nbsp;
                <span class="badge bg-danger">D</span> = Kurang (&lt;65)
            </div>
        </div>
    </div>
</div>

</body>
</html>
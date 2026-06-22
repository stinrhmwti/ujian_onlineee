<?php
// murid/dashboard.php
session_start();
require_once '../config/koneksi.php';

// Cek apakah sudah login sebagai murid
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'murid') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data murid
$siswa = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

// Hitung statistik
$total_ujian = $conn->query("SELECT COUNT(*) as jml FROM hasil_ujian WHERE user_id=$user_id")->fetch_assoc()['jml'];
$rata_nilai = $conn->query("SELECT AVG(nilai) as rata FROM hasil_ujian WHERE user_id=$user_id")->fetch_assoc()['rata'];
$rata_nilai = $rata_nilai ? round($rata_nilai, 2) : 0;

// Hitung mapel yang sudah diikuti
$mapel_diikuti = $conn->query("SELECT COUNT(DISTINCT mapel_id) as jml FROM hasil_ujian WHERE user_id=$user_id")->fetch_assoc()['jml'];
$total_mapel = $conn->query("SELECT COUNT(*) as jml FROM mapel")->fetch_assoc()['jml'];

// Hitung total benar & salah
$total_benar = $conn->query("SELECT SUM(jumlah_benar) as jml FROM hasil_ujian WHERE user_id=$user_id")->fetch_assoc()['jml'];
$total_benar = $total_benar ? $total_benar : 0;
$total_salah = $conn->query("SELECT SUM(jumlah_salah) as jml FROM hasil_ujian WHERE user_id=$user_id")->fetch_assoc()['jml'];
$total_salah = $total_salah ? $total_salah : 0;

// Ambil ujian terakhir
$ujian_terakhir = $conn->query("
    SELECT h.*, m.nama_mapel 
    FROM hasil_ujian h 
    JOIN mapel m ON h.mapel_id = m.id 
    WHERE h.user_id = $user_id 
    ORDER BY h.tanggal DESC 
    LIMIT 1
")->fetch_assoc();

// Ambil nilai per mapel
$nilai_per_mapel = $conn->query("
    SELECT m.nama_mapel, m.kode_mapel, 
           COUNT(h.id) as jml_ujian,
           ROUND(AVG(h.nilai), 2) as rata_nilai
    FROM mapel m
    LEFT JOIN hasil_ujian h ON h.mapel_id = m.id AND h.user_id = $user_id
    GROUP BY m.id
    ORDER BY m.nama_mapel
");

// Hitung predikat
function getPredikat($nilai) {
    if ($nilai >= 85) return ['A', 'Sangat Baik', 'success'];
    if ($nilai >= 75) return ['B', 'Baik', 'primary'];
    if ($nilai >= 65) return ['C', 'Cukup', 'warning'];
    if ($nilai > 0)   return ['D', 'Kurang', 'danger'];
    return ['-', 'Belum Ujian', 'secondary'];
}

$predikat = getPredikat($rata_nilai);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Murid - Sistem Ujian Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            min-height: 100vh;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            color: #11998e !important;
            font-weight: bold;
        }
        .card-stat {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
        }
        .card-stat:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .card-stat .card-body {
            padding: 25px;
        }
        .card-stat .icon {
            font-size: 3rem;
            opacity: 0.3;
            position: absolute;
            right: 20px;
            top: 20px;
        }
        .card-stat h2 {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 0;
        }
        .card-stat h5 {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        .card-menu {
            border: none;
            border-radius: 15px;
            transition: all 0.3s;
            overflow: hidden;
        }
        .card-menu:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .card-menu .card-body {
            padding: 30px;
            text-align: center;
        }
        .card-menu .icon-menu {
            font-size: 4rem;
            margin-bottom: 15px;
        }
        .welcome-card {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }
        .progress-custom {
            height: 25px;
            border-radius: 15px;
        }
        .badge-custom {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 500;
        }
        .table-modern thead {
            background: #11998e;
            color: white;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="bi bi-mortarboard-fill"></i> Sistem Ujian Online
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted">
                <i class="bi bi-person-circle"></i> 
                <?= $_SESSION['nama'] ?> (Murid)
            </span>
            <a href="../auth/logout.php" class="btn btn-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">
    
    <!-- WELCOME CARD -->
    <div class="welcome-card">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="mb-2">🎓 Halo, <?= $siswa['nama'] ?>!</h1>
                <p class="mb-0">Kelas: <strong><?= $siswa['kelas'] ?? '-' ?></strong> | NIS: <strong><?= $siswa['nis'] ?? '-' ?></strong></p>
                <p class="mb-0">Semangat belajar dan raih nilai terbaik! 💪</p>
            </div>
            <div class="col-md-4 text-end">
                <div class="fs-1">
                    <i class="bi bi-calendar3"></i>
                    <?= date('d F Y') ?>
                </div>
            </div>
        </div>
    </div>

    <!-- STATISTIK CARDS -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card card-stat bg-primary text-white position-relative">
                <i class="bi bi-clipboard-check icon"></i>
                <div class="card-body">
                    <h5>Ujian Dikerjakan</h5>
                    <h2><?= $total_ujian ?></h2>
                    <small>Kali ujian</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat bg-success text-white position-relative">
                <i class="bi bi-graph-up icon"></i>
                <div class="card-body">
                    <h5>Rata-rata Nilai</h5>
                    <h2><?= $rata_nilai ?></h2>
                    <span class="badge bg-white text-<?= $predikat[2] ?> badge-custom"><?= $predikat[0] ?></span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat bg-info text-white position-relative">
                <i class="bi bi-check-circle icon"></i>
                <div class="card-body">
                    <h5>Total Benar</h5>
                    <h2><?= $total_benar ?></h2>
                    <small>Jawaban benar</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat bg-warning text-white position-relative">
                <i class="bi bi-x-circle icon"></i>
                <div class="card-body">
                    <h5>Total Salah</h5>
                    <h2><?= $total_salah ?></h2>
                    <small>Jawaban salah</small>
                </div>
            </div>
        </div>
    </div>

    <!-- PROGRESS MAPEL -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3"><i class="bi bi-bar-chart-fill"></i> Progress Mata Pelajaran</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Mapel yang sudah diikuti</span>
                        <strong><?= $mapel_diikuti ?> dari <?= $total_mapel ?> mapel</strong>
                    </div>
                    <div class="progress progress-custom">
                        <?php 
                        $persen = $total_mapel > 0 ? round(($mapel_diikuti / $total_mapel) * 100) : 0;
                        ?>
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: <?= $persen ?>%" 
                             aria-valuenow="<?= $persen ?>" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                            <?= $persen ?>%
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MENU AKSI -->
    <h4 class="mb-3 text-white"><i class="bi bi-grid-fill"></i> Menu Utama</h4>
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card card-menu bg-white">
                <div class="card-body">
                    <div class="icon-menu text-success">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <h4>Mulai Ujian</h4>
                    <p class="text-muted">Pilih mata pelajaran dan kerjakan soal ujian</p>
                    <a href="pilih_mapel.php" class="btn btn-success btn-lg w-100">
                        <i class="bi bi-play-circle"></i> Kerjakan Ujian
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-menu bg-white">
                <div class="card-body">
                    <div class="icon-menu text-info">
                        <i class="bi bi-file-earmark-medical"></i>
                    </div>
                    <h4>Raport Saya</h4>
                    <p class="text-muted">Lihat nilai dan raport lengkap per mata pelajaran</p>
                    <a href="raport.php" class="btn btn-info text-white btn-lg w-100">
                        <i class="bi bi-eye"></i> Lihat Raport
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW: NILAI PER MAPEL & UJIAN TERAKHIR -->
    <div class="row g-4">
        
        <!-- NILAI PER MAPEL -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-book-fill"></i> Nilai Per Mata Pelajaran</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-modern">
                            <thead>
                                <tr>
                                    <th>Mata Pelajaran</th>
                                    <th class="text-center">Jml Ujian</th>
                                    <th class="text-center">Rata-rata</th>
                                    <th class="text-center">Predikat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($m = $nilai_per_mapel->fetch_assoc()): 
                                    $p = getPredikat($m['rata_nilai']);
                                ?>
                                    <tr>
                                        <td><strong><?= $m['nama_mapel'] ?></strong></td>
                                        <td class="text-center"><?= $m['jml_ujian'] ?>x</td>
                                        <td class="text-center">
                                            <?php if ($m['jml_ujian'] > 0): ?>
                                                <span class="badge bg-<?= $p[2] ?> badge-custom"><?= $m['rata_nilai'] ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-<?= $p[2] ?>"><?= $p[0] ?></span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- UJIAN TERAKHIR -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Ujian Terakhir</h5>
                </div>
                <div class="card-body">
                    <?php if (!$ujian_terakhir): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-inbox display-1 text-muted"></i>
                            <p class="text-muted mt-3">Belum ada ujian yang dikerjakan</p>
                            <a href="pilih_mapel.php" class="btn btn-success">Mulai Ujian Pertama</a>
                        </div>
                    <?php else: 
                        $warna = $ujian_terakhir['nilai'] >= 75 ? 'success' : 'danger';
                    ?>
                        <div class="text-center">
                            <h5 class="mb-3"><?= $ujian_terakhir['nama_mapel'] ?></h5>
                            <div class="mb-3">
                                <span class="badge bg-<?= $warna ?> badge-custom fs-3 px-4 py-3">
                                    Nilai: <?= $ujian_terakhir['nilai'] ?>
                                </span>
                            </div>
                            <div class="row text-center">
                                <div class="col-6">
                                    <h4 class="text-success mb-0"><?= $ujian_terakhir['jumlah_benar'] ?></h4>
                                    <small class="text-muted">Benar</small>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-danger mb-0"><?= $ujian_terakhir['jumlah_salah'] ?></h4>
                                    <small class="text-muted">Salah</small>
                                </div>
                            </div>
                            <hr>
                            <small class="text-muted">
                                <i class="bi bi-calendar"></i> 
                                <?= date('d F Y, H:i', strtotime($ujian_terakhir['tanggal'])) ?>
                            </small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>

    <!-- MOTIVASI -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body text-center">
                    <h5 class="text-muted mb-2">💡 Tips Belajar</h5>
                    <p class="mb-0">
                        <?php 
                        $tips = [
                            "Belajar secara rutin setiap hari lebih baik daripada belajar dadakan.",
                            "Pahami konsep, bukan hanya menghafal.",
                            "Istirahat yang cukup agar otak segar saat belajar.",
                            "Diskusi dengan teman dapat membantu memahami materi.",
                            "Jangan takut bertanya jika ada yang tidak dipahami."
                        ];
                        echo $tips[array_rand($tips)];
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
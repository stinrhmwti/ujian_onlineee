<?php
// murid/pilih_mapel.php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'murid') {
    header("Location: ../auth/login.php");
    exit;
}

$mapel_list = $conn->query("SELECT m.*, COUNT(s.id) as jml_soal 
                            FROM mapel m 
                            LEFT JOIN soal s ON s.mapel_id = m.id 
                            GROUP BY m.id 
                            ORDER BY m.nama_mapel");

$kategori_list = $conn->query("SELECT * FROM kategori_ujian ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Mata Pelajaran & Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            min-height: 100vh;
        }
        .card-mapel {
            border: none;
            border-radius: 15px;
            transition: all 0.3s;
            overflow: hidden;
        }
        .card-mapel:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .card-kategori {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            transition: all 0.3s;
            cursor: pointer;
        }
        .card-kategori:hover {
            border-color: #11998e;
            background: #f0fff0;
        }
        .card-kategori.selected {
            border-color: #11998e;
            background: #e0f7f0;
        }
        .badge-soal {
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <span class="navbar-brand"><i class="bi bi-book-fill"></i> Pilih Mata Pelajaran & Kategori</span>
        <a href="dashboard.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Dashboard</a>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <h2 class="text-white mb-4"><i class="bi bi-journal-bookmark-fill"></i> Pilih Mata Pelajaran</h2>
    
    <div class="row g-4">
        <?php while($m = $mapel_list->fetch_assoc()): ?>
            <div class="col-md-6">
                <div class="card card-mapel bg-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="mb-0"><?= $m['nama_mapel'] ?></h3>
                            <span class="badge bg-success"><?= $m['jml_soal'] ?> soal</span>
                        </div>
                        
                        <h6 class="text-muted mb-3">Pilih Kategori Ujian:</h6>
                        <div class="row g-2">
                            <?php 
                            $kat_list = $conn->query("SELECT * FROM kategori_ujian ORDER BY id");
                            while($k = $kat_list->fetch_assoc()): 
                                $jml = $conn->query("SELECT COUNT(*) as jml FROM soal WHERE mapel_id={$m['id']} AND kategori_id={$k['id']}")->fetch_assoc()['jml'];
                            ?>
                                <div class="col-6">
                                    <?php if ($jml > 0): ?>
                                        <a href="ujian.php?mapel=<?= $m['id'] ?>&kategori=<?= $k['id'] ?>" 
                                           class="card card-kategori p-3 text-decoration-none text-dark d-block">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong><?= $k['nama_kategori'] ?></strong>
                                                    <br><small class="text-muted"><?= $k['kode_kategori'] ?></small>
                                                </div>
                                                <span class="badge bg-primary badge-soal"><?= $jml ?> soal</span>
                                            </div>
                                        </a>
                                    <?php else: ?>
                                        <div class="card card-kategori p-3 text-center text-muted">
                                            <strong><?= $k['nama_kategori'] ?></strong>
                                            <br><small>Belum ada soal</small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
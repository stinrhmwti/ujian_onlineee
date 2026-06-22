<?php
// murid/ujian.php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'murid') {
    header("Location: ../auth/login.php");
    exit;
}

$mapel_id = (int)$_GET['mapel'];
$kategori_id = (int)$_GET['kategori'];
$user_id = $_SESSION['user_id'];

// Ambil info mapel dan kategori
$mapel = $conn->query("SELECT * FROM mapel WHERE id=$mapel_id")->fetch_assoc();
$kategori = $conn->query("SELECT * FROM kategori_ujian WHERE id=$kategori_id")->fetch_assoc();

if (!$mapel || !$kategori) { 
    header("Location: pilih_mapel.php"); 
    exit; 
}

// Proses submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $soal_list = $conn->query("SELECT id, jawaban_benar FROM soal WHERE mapel_id=$mapel_id AND kategori_id=$kategori_id");
    
    $benar = 0;
    $total = $soal_list->num_rows;
    
    while ($s = $soal_list->fetch_assoc()) {
        $jawaban_siswa = $_POST['jawaban_'.$s['id']] ?? '';
        if ($jawaban_siswa == $s['jawaban_benar']) {
            $benar++;
        }
    }
    
    $salah = $total - $benar;
    $nilai = $total > 0 ? round(($benar / $total) * 100, 2) : 0;
    
    $stmt = $conn->prepare("INSERT INTO hasil_ujian (user_id, mapel_id, kategori_id, jumlah_benar, jumlah_salah, nilai) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiiid", $user_id, $mapel_id, $kategori_id, $benar, $salah, $nilai);
    $stmt->execute();
    
    header("Location: hasil.php?id=" . $conn->insert_id);
    exit;
}

$soal_list = $conn->query("SELECT * FROM soal WHERE mapel_id=$mapel_id AND kategori_id=$kategori_id ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian <?= htmlspecialchars($mapel['nama_mapel']) ?> - <?= htmlspecialchars($kategori['nama_kategori']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
        }
        .soal-card {
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            background: white;
        }
        .soal-card:hover {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .pilihan-label {
            display: block;
            padding: 8px 12px;
            margin: 5px 0;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .pilihan-label:hover {
            background: #e9ecef;
        }
        .header-ujian {
            background: linear-gradient(135deg, #198754 0%, #157347 100%);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
        }
    </style>
</head>
<body>

<div class="container mt-4 mb-5">
    <div class="card shadow">
        <div class="header-ujian">
            <h3 class="mb-0">
                <i class="bi bi-pencil-square"></i> 
                Ujian: <?= htmlspecialchars($mapel['nama_mapel']) ?> - <?= htmlspecialchars($kategori['nama_kategori']) ?>
            </h3>
            <small>Total: <?= $soal_list->num_rows ?> soal</small>
        </div>
        <div class="card-body">
            <form method="POST">
                <?php if ($soal_list->num_rows == 0): ?>
                    <p class="text-center text-muted">Belum ada soal untuk kategori ini.</p>
                <?php else: 
                    $no = 1; 
                    while($s = $soal_list->fetch_assoc()): 
                ?>
                    <div class="soal-card">
                        <h5><?= $no++ ?>. <?= htmlspecialchars($s['pertanyaan']) ?></h5>
                        <div class="form-check">
                            <input type="radio" name="jawaban_<?= $s['id'] ?>" value="A" class="form-check-input" id="a_<?= $s['id'] ?>" required>
                            <label class="form-check-label pilihan-label" for="a_<?= $s['id'] ?>">
                                A. <?= htmlspecialchars($s['pilihan_a']) ?>
                            </label>
                        </div>
                        <div class="form-check">
                            <input type="radio" name="jawaban_<?= $s['id'] ?>" value="B" class="form-check-input" id="b_<?= $s['id'] ?>">
                            <label class="form-check-label pilihan-label" for="b_<?= $s['id'] ?>">
                                B. <?= htmlspecialchars($s['pilihan_b']) ?>
                            </label>
                        </div>
                        <div class="form-check">
                            <input type="radio" name="jawaban_<?= $s['id'] ?>" value="C" class="form-check-input" id="c_<?= $s['id'] ?>">
                            <label class="form-check-label pilihan-label" for="c_<?= $s['id'] ?>">
                                C. <?= htmlspecialchars($s['pilihan_c']) ?>
                            </label>
                        </div>
                        <div class="form-check">
                            <input type="radio" name="jawaban_<?= $s['id'] ?>" value="D" class="form-check-input" id="d_<?= $s['id'] ?>">
                            <label class="form-check-label pilihan-label" for="d_<?= $s['id'] ?>">
                                D. <?= htmlspecialchars($s['pilihan_d']) ?>
                            </label>
                        </div>
                    </div>
                <?php endwhile; ?>
                
                <div class="d-flex justify-content-between mt-4">
                    <a href="pilih_mapel.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="bi bi-send"></i> Kirim Jawaban
                    </button>
                </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

</body>
</html>
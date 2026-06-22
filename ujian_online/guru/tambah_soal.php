<?php
// guru/tambah_soal.php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'guru') {
    header("Location: ../auth/login.php");
    exit;
}

$error = "";
$mapel_list = $conn->query("SELECT * FROM mapel ORDER BY nama_mapel");
$kategori_list = $conn->query("SELECT * FROM kategori_ujian ORDER BY id");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mapel_id = (int)$_POST['mapel_id'];
    $kategori_id = (int)$_POST['kategori_id'];
    $pertanyaan = trim($_POST['pertanyaan']);
    $pilihan_a = trim($_POST['pilihan_a']);
    $pilihan_b = trim($_POST['pilihan_b']);
    $pilihan_c = trim($_POST['pilihan_c']);
    $pilihan_d = trim($_POST['pilihan_d']);
    $jawaban_benar = strtoupper(trim($_POST['jawaban_benar']));

    // Validasi lengkap
    if (empty($pertanyaan)) {
        $error = "Pertanyaan wajib diisi!";
    } elseif (empty($pilihan_a) || empty($pilihan_b) || empty($pilihan_c) || empty($pilihan_d)) {
        $error = "Semua pilihan jawaban (A, B, C, D) wajib diisi!";
    } elseif (!in_array($jawaban_benar, ['A','B','C','D'])) {
        $error = "Jawaban benar harus A, B, C, atau D!";
    } else {
        $stmt = $conn->prepare("INSERT INTO soal (mapel_id, kategori_id, pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, jawaban_benar) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissssss", $mapel_id, $kategori_id, $pertanyaan, $pilihan_a, $pilihan_b, $pilihan_c, $pilihan_d, $jawaban_benar);
        
        if ($stmt->execute()) {
            header("Location: soal.php");
            exit;
        } else {
            $error = "Gagal menambah soal: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Soal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Soal Baru</h3>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mata Pelajaran</label>
                        <select name="mapel_id" class="form-select" required>
                            <option value="">-- Pilih Mapel --</option>
                            <?php while($m = $mapel_list->fetch_assoc()): ?>
                                <option value="<?= $m['id'] ?>"><?= $m['nama_mapel'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori Ujian</label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php while($k = $kategori_list->fetch_assoc()): ?>
                                <option value="<?= $k['id'] ?>"><?= $k['nama_kategori'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Pertanyaan</label>
                    <textarea name="pertanyaan" class="form-control" rows="3" required></textarea>
                </div>
                
                <div class="mb-2">
                    <label class="form-label">Pilihan A</label>
                    <input type="text" name="pilihan_a" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Pilihan B</label>
                    <input type="text" name="pilihan_b" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Pilihan C</label>
                    <input type="text" name="pilihan_c" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pilihan D</label>
                    <input type="text" name="pilihan_d" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Jawaban Benar</label>
                    <select name="jawaban_benar" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Soal
                </button>
                <a href="soal.php" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
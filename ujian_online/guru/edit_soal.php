<?php
// guru/edit_soal.php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'guru') {
    header("Location: ../auth/login.php");
    exit;
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM soal WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$soal = $stmt->get_result()->fetch_assoc();

if (!$soal) { header("Location: soal.php"); exit; }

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

    $stmt = $conn->prepare("UPDATE soal SET mapel_id=?, kategori_id=?, pertanyaan=?, pilihan_a=?, pilihan_b=?, pilihan_c=?, pilihan_d=?, jawaban_benar=? WHERE id=?");
    $stmt->bind_param("iissssssi", $mapel_id, $kategori_id, $pertanyaan, $pilihan_a, $pilihan_b, $pilihan_c, $pilihan_d, $jawaban_benar, $id);
    if ($stmt->execute()) {
        header("Location: soal.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Soal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-warning">
            <h3 class="mb-0"><i class="bi bi-pencil"></i> Edit Soal</h3>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mata Pelajaran</label>
                        <select name="mapel_id" class="form-select" required>
                            <?php while($m = $mapel_list->fetch_assoc()): ?>
                                <option value="<?= $m['id'] ?>" <?= $soal['mapel_id'] == $m['id'] ? 'selected' : '' ?>><?= $m['nama_mapel'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori Ujian</label>
                        <select name="kategori_id" class="form-select" required>
                            <?php while($k = $kategori_list->fetch_assoc()): ?>
                                <option value="<?= $k['id'] ?>" <?= $soal['kategori_id'] == $k['id'] ? 'selected' : '' ?>><?= $k['nama_kategori'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pertanyaan</label>
                    <textarea name="pertanyaan" class="form-control" rows="3" required><?= $soal['pertanyaan'] ?></textarea>
                </div>
                <div class="mb-2"><label class="form-label">Pilihan A</label><input type="text" name="pilihan_a" class="form-control" value="<?= $soal['pilihan_a'] ?>" required></div>
                <div class="mb-2"><label class="form-label">Pilihan B</label><input type="text" name="pilihan_b" class="form-control" value="<?= $soal['pilihan_b'] ?>" required></div>
                <div class="mb-2"><label class="form-label">Pilihan C</label><input type="text" name="pilihan_c" class="form-control" value="<?= $soal['pilihan_c'] ?>" required></div>
                <div class="mb-3"><label class="form-label">Pilihan D</label><input type="text" name="pilihan_d" class="form-control" value="<?= $soal['pilihan_d'] ?>" required></div>
                <div class="mb-3">
                    <label class="form-label">Jawaban Benar</label>
                    <select name="jawaban_benar" class="form-select" required>
                        <?php foreach(['A','B','C','D'] as $j): ?>
                            <option value="<?= $j ?>" <?= $soal['jawaban_benar'] == $j ? 'selected' : '' ?>><?= $j ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Update</button>
                <a href="soal.php" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Batal</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
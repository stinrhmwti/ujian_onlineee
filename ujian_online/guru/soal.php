<?php
// guru/soal.php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'guru') {
    header("Location: ../auth/login.php");
    exit;
}

$mapel_filter = isset($_GET['mapel']) ? (int)$_GET['mapel'] : 0;
$kategori_filter = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;

$sql = "SELECT s.*, m.nama_mapel, k.nama_kategori FROM soal s 
        JOIN mapel m ON s.mapel_id = m.id
        JOIN kategori_ujian k ON s.kategori_id = k.id";
$where = [];
if ($mapel_filter > 0) $where[] = "s.mapel_id = $mapel_filter";
if ($kategori_filter > 0) $where[] = "s.kategori_id = $kategori_filter";
if (!empty($where)) $sql .= " WHERE " . implode(" AND ", $where);
$sql .= " ORDER BY m.nama_mapel, k.nama_kategori, s.id";
$soal = $conn->query($sql);

$mapel_list = $conn->query("SELECT * FROM mapel ORDER BY nama_mapel");
$kategori_list = $conn->query("SELECT * FROM kategori_ujian ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Soal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand"><i class="bi bi-pencil-square"></i> Kelola Soal</span>
        <a href="dashboard.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Dashboard</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>Daftar Soal</h3>
        <a href="tambah_soal.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Tambah Soal</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <select name="mapel" class="form-select" onchange="this.form.submit()">
                <option value="0">-- Semua Mapel --</option>
                <?php while($m = $mapel_list->fetch_assoc()): ?>
                    <option value="<?= $m['id'] ?>" <?= $mapel_filter == $m['id'] ? 'selected' : '' ?>><?= $m['nama_mapel'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-5">
            <select name="kategori" class="form-select" onchange="this.form.submit()">
                <option value="0">-- Semua Kategori --</option>
                <?php while($k = $kategori_list->fetch_assoc()): ?>
                    <option value="<?= $k['id'] ?>" <?= $kategori_filter == $k['id'] ? 'selected' : '' ?>><?= $k['nama_kategori'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-2">
            <a href="soal.php" class="btn btn-secondary w-100">Reset</a>
        </div>
    </form>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Mapel</th>
                        <th>Kategori</th>
                        <th>Pertanyaan</th>
                        <th>Jawaban</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($soal->num_rows == 0): ?>
                        <tr><td colspan="6" class="text-center">Belum ada soal</td></tr>
                    <?php else: $no=1; while($s = $soal->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $s['nama_mapel'] ?></td>
                            <td><span class="badge bg-info"><?= $s['nama_kategori'] ?></span></td>
                            <td><?= substr($s['pertanyaan'], 0, 50) ?>...</td>
                            <td><span class="badge bg-success"><?= $s['jawaban_benar'] ?></span></td>
                            <td>
                                <a href="edit_soal.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                <a href="hapus_soal.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
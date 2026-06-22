<?php
// guru/raport.php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'guru') {
    header("Location: ../auth/login.php");
    exit;
}

$murid_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$daftar_murid = $conn->query("SELECT * FROM users WHERE role='murid' ORDER BY nama");

$data_raport = [];
$info_murid = null;

if ($murid_id > 0) {
    $info_murid = $conn->query("SELECT * FROM users WHERE id = $murid_id")->fetch_assoc();
    
    $sql = "SELECT 
                m.nama_mapel,
                k.nama_kategori,
                COUNT(h.id) AS jumlah_ujian,
                COALESCE(ROUND(AVG(h.nilai), 2), 0) AS rata_rata,
                COALESCE(MAX(h.nilai), 0) AS nilai_tertinggi,
                COALESCE(MIN(h.nilai), 0) AS nilai_terendah
            FROM mapel m
            CROSS JOIN kategori_ujian k
            LEFT JOIN hasil_ujian h ON h.mapel_id = m.id AND h.kategori_id = k.id AND h.user_id = $murid_id
            GROUP BY m.id, k.id
            ORDER BY m.nama_mapel, k.id";
    $res = $conn->query($sql);
    while ($r = $res->fetch_assoc()) {
        $data_raport[] = $r;
    }
}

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
    <title>Raport Murid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand"><i class="bi bi-file-earmark-medical"></i> Raport Murid</span>
        <a href="dashboard.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Dashboard</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="card mb-3">
        <div class="card-body">
            <h5><i class="bi bi-search"></i> Pilih Murid</h5>
            <form method="GET" class="d-flex gap-2">
                <select name="id" class="form-select" required onchange="this.form.submit()">
                    <option value="">-- Pilih Murid --</option>
                    <?php while($m = $daftar_murid->fetch_assoc()): ?>
                        <option value="<?= $m['id'] ?>" <?= $murid_id == $m['id'] ? 'selected' : '' ?>>
                            <?= $m['nama'] ?> (<?= $m['username'] ?>) - Kelas <?= $m['kelas'] ?? '-' ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <?php if ($murid_id > 0): ?>
                    <button type="button" onclick="window.print()" class="btn btn-warning"><i class="bi bi-printer"></i> Cetak</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <?php if ($murid_id > 0 && $info_murid): ?>
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h3 class="mb-0"><i class="bi bi-journal-bookmark"></i> Raport: <?= $info_murid['nama'] ?></h3>
            </div>
            <div class="card-body">
                <?php if (empty($data_raport)): ?>
                    <p class="text-center">Belum ada data</p>
                <?php else: ?>
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Mapel</th>
                                <th>Kategori</th>
                                <th class="text-center">Jml Ujian</th>
                                <th class="text-center">Rata-rata</th>
                                <th class="text-center">Tertinggi</th>
                                <th class="text-center">Predikat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $total_rata = 0;
                            $jumlah_aktif = 0;
                            foreach($data_raport as $r): 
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
                                    <td class="text-center"><span class="badge bg-<?= $p[2] ?>"><?= $p[0] ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-warning">
                                <td colspan="4" class="text-end"><strong>Rata-rata Keseluruhan</strong></td>
                                <td colspan="3" class="text-center">
                                    <strong><?= $jumlah_aktif > 0 ? round($total_rata / $jumlah_aktif, 2) : '-' ?></strong>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
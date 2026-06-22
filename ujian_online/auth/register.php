<?php
session_start();
require_once '../config/koneksi.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'guru') {
        header("Location: ../guru/dashboard.php");
    } else {
        header("Location: ../murid/dashboard.php");
    }
    exit;
}

$success = "";
$error   = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama       = trim($_POST['nama']);
    $username   = trim($_POST['username']);
    $password   = trim($_POST['password']);
    $konfirmasi = trim($_POST['konfirmasi']);
    $role       = $_POST['role'];
    $kelas      = trim($_POST['kelas'] ?? '');
    $nis        = trim($_POST['nis'] ?? '');

    if (empty($nama) || empty($username) || empty($password) || empty($konfirmasi)) {
        $error = "❌ Semua field harus diisi!";
    } elseif (strlen($username) < 4) {
        $error = "❌ Username minimal 4 karakter!";
    } elseif (strlen($password) < 5) {
        $error = "❌ Password minimal 5 karakter!";
    } elseif ($password !== $konfirmasi) {
        $error = "❌ Konfirmasi password tidak cocok!";
    } elseif (!in_array($role, ['guru', 'murid'])) {
        $error = "❌ Role tidak valid!";
    } else {
        $cek = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $cek->bind_param("s", $username);
        $cek->execute();
        $result = $cek->get_result();
        
        if ($result->num_rows > 0) {
            $error = "❌ Username '<strong>$username</strong>' sudah digunakan! Gunakan username lain.";
        } else {
            $pass_hash = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("INSERT INTO users (nama, username, password, role, kelas, nis) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $nama, $username, $pass_hash, $role, $kelas, $nis);

            if ($stmt->execute()) {
                $success = "✅ <strong>Registrasi BERHASIL!</strong><br>
                           Nama: <strong>$nama</strong><br>
                           Username: <strong>$username</strong><br>
                           Role: <strong>$role</strong><br>
                           Password: <strong>$password</strong><br><br>
                           <a href='login.php' class='btn btn-sm btn-primary mt-2'>👉 Login Sekarang</a>";
            } else {
                $error = "❌ Gagal mendaftar: " . $conn->error;
            }
            $stmt->close();
        }
        $cek->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Ujian Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .register-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .register-header {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 30px;
            border-radius: 20px 20px 0 0;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card register-card">
                <div class="register-header">
                    <i class="bi bi-person-plus-fill" style="font-size: 3rem;"></i>
                    <h2 class="mb-0">Daftar Akun Baru</h2>
                    <p class="mb-0">Buat akun untuk menggunakan sistem</p>
                </div>
                <div class="card-body p-4">
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <?= $success ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-person"></i> Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required 
                                   value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-at"></i> Username</label>
                                <input type="text" name="username" class="form-control" required 
                                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-shield"></i> Daftar Sebagai</label>
                                <select name="role" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="guru" <?= (($_POST['role'] ?? '') == 'guru') ? 'selected' : '' ?>>Guru</option>
                                    <option value="murid" <?= (($_POST['role'] ?? '') == 'murid') ? 'selected' : '' ?>>Murid</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-lock"></i> Password</label>
                                <input type="password" name="password" class="form-control" required>
                                <small class="text-muted">Min. 5 karakter</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-lock-fill"></i> Konfirmasi Password</label>
                                <input type="password" name="konfirmasi" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-building"></i> Kelas (opsional)</label>
                                <input type="text" name="kelas" class="form-control" placeholder="Contoh: X-A"
                                       value="<?= htmlspecialchars($_POST['kelas'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-card-text"></i> NIS (opsional)</label>
                                <input type="text" name="nis" class="form-control" placeholder="Contoh: 2024001"
                                       value="<?= htmlspecialchars($_POST['nis'] ?? '') ?>">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success btn-lg w-100">
                            <i class="bi bi-person-plus"></i> Daftar Sekarang
                        </button>
                    </form>

                    <hr>
                    <div class="text-center">
                        <p class="mb-0">Sudah punya akun? <a href="login.php"><strong>Login di sini</strong></a></p>
                        <a href="../index.php" class="btn btn-link btn-sm">← Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
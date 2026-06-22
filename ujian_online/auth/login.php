<?php
// auth/login.php
session_start();
require_once '../config/koneksi.php';

// Jika sudah login, redirect
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'guru') {
        header("Location: ../guru/dashboard.php");
    } else {
        header("Location: ../murid/dashboard.php");
    }
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "❌ Username dan password harus diisi!";
    } else {
        $stmt = $conn->prepare("SELECT id, nama, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $data = $result->fetch_assoc();
            
            // Verifikasi password
            if (password_verify($password, $data['password'])) {
                // ✅ Login berhasil
                $_SESSION['user_id']  = $data['id'];
                $_SESSION['nama']     = $data['nama'];
                $_SESSION['username'] = $data['username'];
                $_SESSION['role']     = $data['role'];

                if ($data['role'] == 'guru') {
                    header("Location: ../guru/dashboard.php");
                } else {
                    header("Location: ../murid/dashboard.php");
                }
                exit;
            } else {
                $error = "❌ Password salah untuk username '<strong>$username</strong>'!";
            }
        } else {
            $error = "❌ Username '<strong>$username</strong>' tidak ditemukan! <br><small>Cek kembali atau <a href='register.php'>daftar dulu</a></small>";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Ujian Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        <div class="col-md-5">
            <div class="card login-card">
                <div class="login-header">
                    <i class="bi bi-mortarboard-fill" style="font-size: 3rem;"></i>
                    <h2 class="mb-0">Sistem Ujian Online</h2>
                    <p class="mb-0">Silakan login untuk melanjutkan</p>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-person"></i> Username</label>
                            <input type="text" name="username" class="form-control form-control-lg" 
                                   required autofocus value="<?= $_POST['username'] ?? '' ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-lock"></i> Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </button>
                    </form>

                    <hr>
                    <div class="text-center">
                        <p class="mb-2"><strong>📝 Akun Default:</strong></p>
                        <small class="text-muted">
                            👨‍🏫 Guru: <code>guru1</code> / <code>1234567</code><br>
                            🎓 Murid: <code>andi</code> / <code>23456789</code>
                        </small>
                    </div>

                    <div class="text-center mt-3">
                        <p class="mb-1">Belum punya akun? <a href="register.php"><strong>Daftar di sini</strong></a></p>
                        <a href="../index.php" class="btn btn-link btn-sm">← Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
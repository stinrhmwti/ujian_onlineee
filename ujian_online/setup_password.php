<?php
// setup_password.php - Jalankan SEKALI saja untuk generate hash password
?>
<!DOCTYPE html>
<html>
<head>
    <title>Setup Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-danger text-white">
            <h3>🔐 Setup Password - Jalankan SEKALI</h3>
        </div>
        <div class="card-body">
            <?php
            // Generate hash untuk password "12345"
            $password = "12345";
            $hash = password_hash($password, PASSWORD_DEFAULT);
            
            echo "<div class='alert alert-success'>";
            echo "<h5>✅ Hash untuk password '<strong>12345</strong>':</h5>";
            echo "<code style='word-break: break-all;'>$hash</code>";
            echo "</div>";
            
            echo "<div class='alert alert-info'>";
            echo "<h5>📋 Copy hash di atas, lalu ganti di file database.sql:</h5>";
            echo "<p>Cari baris ini:</p>";
            echo "<code>\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi</code>";
            echo "<p>Ganti dengan hash yang baru!</p>";
            echo "</div>";
            
            echo "<div class='alert alert-warning'>";
            echo "<h5>⚠️ ATAU jalankan script otomatis di bawah:</h5>";
            echo "</div>";
            ?>
            
            <form method="POST">
                <button type="submit" name="auto_setup" class="btn btn-success btn-lg w-100">
                    🚀 Setup Otomatis Database & Password
                </button>
            </form>
            
            <?php
            if (isset($_POST['auto_setup'])) {
                require_once 'config/koneksi.php';
                
                // Generate hash baru
                $hash_baru = password_hash("12345", PASSWORD_DEFAULT);
                
                // Update password semua user
                $conn->query("UPDATE users SET password = '$hash_baru'");
                
                echo "<div class='alert alert-success mt-3'>";
                echo "<h5>✅ BERHASIL! Semua password sudah diupdate ke '12345'</h5>";
                echo "<p>Sekarang Anda bisa login dengan:</p>";
                echo "<ul>";
                echo "<li>Guru: <strong>guru1</strong> / <strong>12345</strong></li>";
                echo "<li>Murid: <strong>andi</strong> / <strong>12345</strong></li>";
                echo "</ul>";
                echo "<a href='auth/login.php' class='btn btn-primary'>👉 Lanjut ke Login</a>";
                echo "</div>";
            }
            ?>
        </div>
    </div>
</div>
</body>
</html>
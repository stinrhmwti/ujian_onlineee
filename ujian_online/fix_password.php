<?php
// fix_password.php
require_once 'config/koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fix Password Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h3>🔐 Fix Password Database</h3>
        </div>
        <div class="card-body">
            <h5 class="mb-3">User yang ada di database:</h5>
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr><th>ID</th><th>Nama</th><th>Username</th><th>Password (Sekarang)</th><th>Role</th></tr>
                </thead>
                <tbody>
                    <?php
                    $users = $conn->query("SELECT id, nama, username, password, role FROM users");
                    while($u = $users->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>{$u['id']}</td>";
                        echo "<td>{$u['nama']}</td>";
                        echo "<td>{$u['username']}</td>";
                        echo "<td><code>" . substr($u['password'], 0, 20) . "...</code></td>";
                        echo "<td>{$u['role']}</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>

            <form method="POST">
                <button type="submit" name="fix_password" class="btn btn-success btn-lg w-100 mb-2">
                    🔧 HASH SEMUA PASSWORD SEKARANG
                </button>
            </form>

            <?php
            if (isset($_POST['fix_password'])) {
                $users = $conn->query("SELECT id, username, password FROM users");
                $updated = 0;
                $skipped = 0;

                while($user = $users->fetch_assoc()) {
                    $password = $user['password'];

                    // Cek apakah sudah di-hash
                    if (strpos($password, '$2y$') !== 0) {
                        // Belum di-hash, hash sekarang
                        $hashed = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                        $stmt->bind_param("si", $hashed, $user['id']);
                        $stmt->execute();
                        $updated++;
                        echo "<div class='alert alert-success mt-2'>✅ <strong>{$user['username']}</strong> berhasil di-hash</div>";
                    } else {
                        $skipped++;
                        echo "<div class='alert alert-warning mt-2'>⏭️ <strong>{$user['username']}</strong> sudah di-hash</div>";
                    }
                }

                echo "<div class='alert alert-primary mt-3'>";
                echo "<h4>✅ SELESAI!</h4>";
                echo "<p>Password yang di-hash: <strong>$updated</strong></p>";
                echo "<p>Password yang sudah di-hash: <strong>$skipped</strong></p>";
                echo "<hr>";
                echo "<h5>🔑 Sekarang login dengan:</h5>";
                echo "<ul>";
                echo "<li><strong>guru1</strong> → password: <strong>1234567</strong></li>";
                echo "<li><strong>andi</strong> → password: <strong>23456789</strong></li>";
                echo "<li><strong>zayn</strong> → password: <strong>456789</strong></li>";
                echo "<li><strong>budi</strong> → password: <strong>5678900</strong></li>";
                echo "</ul>";
                echo "<a href='auth/login.php' class='btn btn-primary btn-lg'>👉 LOGIN SEKARANG</a>";
                echo "</div>";
            }
            ?>
        </div>
    </div>
</div>
</body>
</html>
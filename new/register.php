<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Sistem Peminjaman Barang</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="register-box">
            <h2>📝 Daftar Akun Baru</h2>
            <p class="subtitle">Buat akun untuk menggunakan sistem peminjaman</p>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">
                    <?php
                        if ($_GET['error'] == 'username_exists') {
                            echo "❌ Username sudah terdaftar!";
                        } else if ($_GET['error'] == 'password_mismatch') {
                            echo "❌ Password tidak cocok!";
                        } else if ($_GET['error'] == 'empty_fields') {
                            echo "❌ Semua field harus diisi!";
                        } else {
                            echo "❌ Terjadi kesalahan saat pendaftaran!";
                        }
                    ?>
                </div>
            <?php endif; ?>
            
            <form action="proses/register.php" method="POST">
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
                </div>
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Pilih username" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Ulangi password" required>
                </div>
                
                <button type="submit" class="btn btn-secondary btn-block">Daftar Sekarang</button>
            </form>
            
            <div class="auth-footer">
                <p>Sudah punya akun? <a href="index.php">Login di sini</a></p>
            </div>
        </div>
    </div>
</body>
</html>
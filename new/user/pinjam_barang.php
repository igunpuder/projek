<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../index.php");
    exit();
}
require_once '../config/koneksi.php';

if (isset($_POST['pinjam'])) {
    $barang_id = (int)$_POST['barang_id'];
    $tanggal_pinjam = mysqli_real_escape_string($koneksi, $_POST['tanggal_pinjam']);
    $user_id = $_SESSION['user_id'];
    
    // Cek ketersediaan barang
    $cek_barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT jumlah_tersedia FROM barang WHERE id=$barang_id"));
    
    if ($cek_barang['jumlah_tersedia'] > 0) {
        // Insert peminjaman dengan status menunggu
        $query = "INSERT INTO peminjaman (user_id, barang_id, jumlah, tanggal_pinjam, status) 
                  VALUES ($user_id, $barang_id, 1, '$tanggal_pinjam', 'menunggu')";
        
        if (mysqli_query($koneksi, $query)) {
            header("Location: dashboard.php?success=Peminjaman berhasil diajukan, menunggu persetujuan admin");
            exit();
        } else {
            $error = "Gagal mengajukan peminjaman: " . mysqli_error($koneksi);
        }
    } else {
        $error = "Barang tidak tersedia!";
    }
}

// Ambil daftar barang yang tersedia
$query_barang = "SELECT * FROM barang WHERE jumlah_tersedia > 0 ORDER BY nama_barang";
$result_barang = mysqli_query($koneksi, $query_barang);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Barang</title>
    <link rel="stylesheet" href="../assets/css/user-style.css">
</head>
<body>
    <div class="wrapper">
        <nav class="navbar">
            <div class="nav-container">
                <h2>Sistem Peminjaman Barang</h2>
                <ul class="nav-menu">
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="pinjam_barang.php" class="active">Pinjam Barang</a></li>
                    <li><a href="riwayat.php">Riwayat Peminjaman</a></li>
                    <li><a href="../proses/logout.php">Logout</a></li>
                </ul>
            </div>
        </nav>
        
        <div class="content">
            <h1>Pilih Barang untuk Dipinjam</h1>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="barang-grid">
                <?php while ($barang = mysqli_fetch_assoc($result_barang)): ?>
                    <div class="barang-card">
                        <div class="barang-header">
                            <h3><?php echo htmlspecialchars($barang['nama_barang']); ?></h3>
                            <span class="kode-barang"><?php echo htmlspecialchars($barang['kode_barang']); ?></span>
                        </div>
                        <div class="barang-body">
                            <p class="kategori"><?php echo htmlspecialchars($barang['kategori']); ?></p>
                            <p class="deskripsi"><?php echo htmlspecialchars($barang['deskripsi']); ?></p>
                            <div class="stok-info">
                                <span class="stok">Tersedia: <?php echo $barang['jumlah_tersedia']; ?></span>
                            </div>
                        </div>
                        <div class="barang-footer">
                            <form method="POST" action="">
                                <input type="hidden" name="barang_id" value="<?php echo $barang['id']; ?>">
                                <div class="form-group">
                                    <label>Tanggal Pinjam</label>
                                    <input type="date" name="tanggal_pinjam" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <button type="submit" name="pinjam" class="btn btn-primary">Ajukan Peminjaman</button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</body>
</html>
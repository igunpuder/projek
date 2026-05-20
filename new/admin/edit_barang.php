<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require_once '../config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data barang
$barang = null;
$query = "SELECT * FROM barang WHERE id = $id";
$result = mysqli_query($koneksi, $query);
if ($result && mysqli_num_rows($result) > 0) {
    $barang = mysqli_fetch_assoc($result);
} else {
    header("Location: kelola_barang.php");
    exit();
}

// Proses update barang
if (isset($_POST['update'])) {
    $kode_barang = mysqli_real_escape_string($koneksi, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $jumlah_total = (int)$_POST['jumlah_total'];
    
    $query = "UPDATE barang 
              SET kode_barang='$kode_barang', 
                  nama_barang='$nama_barang', 
                  kategori='$kategori', 
                  deskripsi='$deskripsi', 
                  jumlah_total=$jumlah_total 
              WHERE id=$id";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: kelola_barang.php?success=1");
        exit();
    } else {
        $error = "Gagal mengupdate barang: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin-style.css">
</head>
<body>
    <div class="wrapper">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="kelola_user.php">Kelola User</a></li>
                <li><a href="kelola_barang.php" class="active">Kelola Barang</a></li>
                <li><a href="kelola_peminjaman.php">Kelola Peminjaman</a></li>
                <li><a href="laporan.php">Laporan</a></li>
                <li><a href="../proses/logout.php">Logout</a></li>
            </ul>
        </div>
        
        <div class="content">
            <h1>Edit Barang</h1>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <!-- Form Edit Barang -->
            <div class="card">
                <h3>Edit Data Barang</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Kode Barang</label>
                        <input type="text" name="kode_barang" value="<?php echo htmlspecialchars($barang['kode_barang']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" value="<?php echo htmlspecialchars($barang['nama_barang']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" name="kategori" value="<?php echo htmlspecialchars($barang['kategori']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="3"><?php echo htmlspecialchars($barang['deskripsi']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Jumlah Total</label>
                        <input type="number" name="jumlah_total" value="<?php echo $barang['jumlah_total']; ?>" min="1" required>
                    </div>
                    <div class="form-group">
                        <p><strong>Jumlah Tersedia:</strong> <?php echo $barang['jumlah_tersedia']; ?></p>
                    </div>
                    <button type="submit" name="update" class="btn btn-primary">Update Barang</button>
                    <a href="kelola_barang.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

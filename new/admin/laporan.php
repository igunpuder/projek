<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require_once '../config/koneksi.php';

// Ambil statistik
$query_total_barang = "SELECT COUNT(*) as total FROM barang";
$result_total_barang = mysqli_fetch_assoc(mysqli_query($koneksi, $query_total_barang));

$query_total_peminjaman = "SELECT COUNT(*) as total FROM peminjaman";
$result_total_peminjaman = mysqli_fetch_assoc(mysqli_query($koneksi, $query_total_peminjaman));

$query_peminjaman_aktif = "SELECT COUNT(*) as total FROM peminjaman WHERE status='dipinjam'";
$result_peminjaman_aktif = mysqli_fetch_assoc(mysqli_query($koneksi, $query_peminjaman_aktif));

$query_total_user = "SELECT COUNT(*) as total FROM users WHERE role='user'";
$result_total_user = mysqli_fetch_assoc(mysqli_query($koneksi, $query_total_user));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin-style.css">
</head>
<body>
    <div class="wrapper">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="kelola_user.php">Kelola User</a></li>
                <li><a href="kelola_barang.php">Kelola Barang</a></li>
                <li><a href="kelola_peminjaman.php">Kelola Peminjaman</a></li>
                <li><a href="laporan.php" class="active">Laporan</a></li>
                <li><a href="../proses/logout.php">Logout</a></li>
            </ul>
        </div>
        
        <div class="content">
            <h1>Laporan Sistem</h1>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Barang</h3>
                    <p class="stat-number"><?php echo $result_total_barang['total']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Peminjaman</h3>
                    <p class="stat-number"><?php echo $result_total_peminjaman['total']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Peminjaman Aktif</h3>
                    <p class="stat-number"><?php echo $result_peminjaman_aktif['total']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total User</h3>
                    <p class="stat-number"><?php echo $result_total_user['total']; ?></p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Riwayat Peminjaman</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID Peminjaman</th>
                                    <th>User</th>
                                    <th>Barang</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query_riwayat = "SELECT p.*, u.nama_lengkap, b.nama_barang 
                                                  FROM peminjaman p 
                                                  JOIN users u ON p.user_id = u.id 
                                                  JOIN barang b ON p.barang_id = b.id 
                                                  ORDER BY p.tanggal_pinjam DESC";
                                $result_riwayat = mysqli_query($koneksi, $query_riwayat);
                                while ($row = mysqli_fetch_assoc($result_riwayat)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                        <td><?php echo $row['tanggal_kembali'] ? date('d M Y', strtotime($row['tanggal_kembali'])) : '-'; ?></td>
                                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
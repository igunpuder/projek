<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require_once '../config/koneksi.php';

// Ambil data statistik
$total_user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE role='user'"))['total'];
$total_barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang"))['total'];
$total_peminjaman = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman"))['total'];
$peminjaman_aktif = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status='dipinjam'"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sistem Peminjaman</title>
    <link rel="stylesheet" href="../assets/css/admin-style.css">
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="kelola_user.php">Kelola User</a></li>
                <li><a href="kelola_barang.php">Kelola Barang</a></li>
                <li><a href="kelola_peminjaman.php">Kelola Peminjaman</a></li>
                <li><a href="laporan.php">Laporan</a></li>
                <li><a href="../proses/logout.php">Logout</a></li>
            </ul>
        </div>
        
        <!-- Content -->
        <div class="content">
            <h1>Dashboard Admin</h1>
            <p>Selamat datang, <?php echo $_SESSION['nama_lengkap']; ?>!</p>
            
            <div class="stats-container">
                <div class="stat-card">
                    <h3>Total User</h3>
                    <p class="stat-number"><?php echo $total_user; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Barang</h3>
                    <p class="stat-number"><?php echo $total_barang; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Peminjaman</h3>
                    <p class="stat-number"><?php echo $total_peminjaman; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Peminjaman Aktif</h3>
                    <p class="stat-number"><?php echo $peminjaman_aktif; ?></p>
                </div>
            </div>
            
            <!-- Tabel Peminjaman Terbaru -->
            <div class="table-container">
                <h2>Peminjaman Terbaru</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Peminjam</th>
                            <th>Barang</th>
                            <th>Tgl Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT p.*, u.nama_lengkap, b.nama_barang 
                                 FROM peminjaman p 
                                 JOIN users u ON p.user_id = u.id 
                                 JOIN barang b ON p.barang_id = b.id 
                                 ORDER BY p.created_at DESC LIMIT 5";
                        $result = mysqli_query($koneksi, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            $status_class = $row['status'] == 'dipinjam' ? 'badge-warning' : 
                                          ($row['status'] == 'dikembalikan' ? 'badge-success' : 'badge-info');
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['nama_lengkap'] . "</td>";
                            echo "<td>" . $row['nama_barang'] . "</td>";
                            echo "<td>" . $row['tanggal_pinjam'] . "</td>";
                            echo "<td><span class='badge $status_class'>" . $row['status'] . "</span></td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
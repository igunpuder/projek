<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../index.php");
    exit();
}
require_once '../config/koneksi.php';

$user_id = $_SESSION['user_id'];

// Ambil data peminjaman user
$query_peminjaman = "SELECT p.*, b.nama_barang, b.kode_barang 
                     FROM peminjaman p 
                     JOIN barang b ON p.barang_id = b.id 
                     WHERE p.user_id = $user_id 
                     ORDER BY p.tanggal_pinjam DESC";
$result_peminjaman = mysqli_query($koneksi, $query_peminjaman);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Sistem Peminjaman</title>
    <link rel="stylesheet" href="../assets/css/user-style.css">
</head>
<body>
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="nav-container">
                <h2>Sistem Peminjaman Barang</h2>
                <ul class="nav-menu">
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="pinjam_barang.php">Pinjam Barang</a></li>
                    <li><a href="riwayat.php">Riwayat Peminjaman</a></li>
                    <li><a href="../proses/logout.php">Logout</a></li>
                </ul>
            </div>
        </nav>
        
        <!-- Content -->
        <div class="content">
            <h1>Dashboard User</h1>
            <p>Selamat datang, <?php echo $_SESSION['nama_lengkap']; ?>!</p>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
            <?php endif; ?>
            <?php if (isset($_GET['returned']) && $_GET['returned'] == 1): ?>
                <div class="alert alert-success">Barang berhasil dikembalikan.</div>
            <?php endif; ?>
            
            <!-- Info Boxes -->
            <div class="info-boxes">
                <div class="info-box">
                    <h3>📦 Total Peminjaman</h3>
                    <p class="info-number">
                        <?php echo mysqli_num_rows($result_peminjaman); ?>
                    </p>
                </div>
                <div class="info-box" style="border-left-color: #f59e0b;">
                    <h3>⚡ Peminjaman Aktif</h3>
                    <p class="info-number" style="color: #f59e0b;">
                        <?php
                        $query_aktif = "SELECT COUNT(*) as total FROM peminjaman WHERE user_id=$user_id AND status='disetujui'";
                        $result_aktif = mysqli_fetch_assoc(mysqli_query($koneksi, $query_aktif));
                        echo $result_aktif['total'];
                        ?>
                    </p>
                </div>
            </div>
            
            <!-- Daftar Peminjaman Aktif -->
            <div class="card">
                <h3>📋 Peminjaman Aktif</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID Peminjaman</th>
                            <th>Barang</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        mysqli_data_seek($result_peminjaman, 0);
                        $found_active = false;
                        while ($row = mysqli_fetch_assoc($result_peminjaman)) {
                            if ($row['status'] == 'disetujui') {
                                $found_active = true;
                                echo "<tr>";
                                echo "<td><strong>" . $row['id'] . "</strong></td>";
                                echo "<td>" . $row['nama_barang'] . "</td>";
                                echo "<td>" . date('d M Y', strtotime($row['tanggal_pinjam'])) . "</td>";
                                echo "<td><span class='badge badge-warning'>Dipinjam</span></td>";
                                echo "<td><a href='kembalikan.php?id=" . $row['id'] . "' class='btn-small'>↩️ Kembalikan</a></td>";
                                echo "</tr>";
                            }
                        }
                        if (!$found_active) {
                            echo "<tr><td colspan='5' class='text-center'>Tidak ada peminjaman aktif</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
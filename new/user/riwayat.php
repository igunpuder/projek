<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../index.php");
    exit();
}
require_once '../config/koneksi.php';

$user_id = $_SESSION['user_id'];

$query = "SELECT p.*, b.nama_barang, b.kode_barang 
          FROM peminjaman p 
          JOIN barang b ON p.barang_id = b.id 
          WHERE p.user_id = $user_id 
          ORDER BY p.tanggal_pinjam DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman</title>
    <link rel="stylesheet" href="../assets/css/user-style.css">
</head>
<body>
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="nav-container">
                <h2>Sistem Peminjaman Barang</h2>
                <ul class="nav-menu">
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="pinjam_barang.php">Pinjam Barang</a></li>
                    <li><a href="riwayat.php" class="active">Riwayat Peminjaman</a></li>
                    <li><a href="../proses/logout.php">Logout</a></li>
                </ul>
            </div>
        </nav>

        <div class="content">
            <h1>Riwayat Peminjaman</h1>
            <div class="card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID Peminjaman</th>
                            <th>Barang</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td><strong>" . $row['id'] . "</strong></td>";
                                echo "<td>" . $row['nama_barang'] . "</td>";
                                echo "<td>" . date('d M Y', strtotime($row['tanggal_pinjam'])) . "</td>";
                                echo "<td>" . (!empty($row['tanggal_kembali']) ? date('d M Y', strtotime($row['tanggal_kembali'])) : '-') . "</td>";
                                if ($row['status'] == 'menunggu') {
                                    echo "<td><span class='badge badge-warning'>Menunggu Persetujuan</span></td>";
                                } elseif ($row['status'] == 'ditolak') {
                                    echo "<td><span class='badge badge-danger'>Ditolak</span></td>";
                                } elseif ($row['status'] == 'disetujui') {
                                    echo "<td><span class='badge badge-info'>Dipinjam</span></td>";
                                } else {
                                    echo "<td><span class='badge badge-success'>Dikembalikan</span></td>";
                                }
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center'>Belum ada riwayat peminjaman.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

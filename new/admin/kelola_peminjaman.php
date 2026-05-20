<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require_once '../config/koneksi.php';

// Proses approve peminjaman
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    
    // Ambil data peminjaman
    $peminjaman = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id=$id"));
    
    if ($peminjaman) {
        // Cek jumlah tersedia
        $barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT jumlah_tersedia FROM barang WHERE id={$peminjaman['barang_id']}"));
        
        if ($barang['jumlah_tersedia'] > 0) {
            // Update status menjadi disetujui
            mysqli_query($koneksi, "UPDATE peminjaman SET status='disetujui' WHERE id=$id");
            
            // Update jumlah tersedia
            mysqli_query($koneksi, "UPDATE barang SET jumlah_tersedia = jumlah_tersedia - 1 WHERE id={$peminjaman['barang_id']}");
            
            header("Location: kelola_peminjaman.php?success=Peminjaman berhasil disetujui");
            exit();
        } else {
            header("Location: kelola_peminjaman.php?error=Stok barang tidak tersedia");
            exit();
        }
    } else {
        header("Location: kelola_peminjaman.php?error=Data peminjaman tidak ditemukan");
        exit();
    }
}

// Proses reject peminjaman
if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    
    // Update status menjadi ditolak
    if (mysqli_query($koneksi, "UPDATE peminjaman SET status='ditolak' WHERE id=$id")) {
        header("Location: kelola_peminjaman.php?success=Peminjaman berhasil ditolak");
        exit();
    } else {
        header("Location: kelola_peminjaman.php?error=Gagal menolak peminjaman");
        exit();
    }
}

// Ambil semua peminjaman dengan join ke tabel user dan barang
$query = "SELECT p.*, u.nama_lengkap as nama_user, b.nama_barang, b.kode_barang 
          FROM peminjaman p 
          JOIN users u ON p.user_id = u.id 
          JOIN barang b ON p.barang_id = b.id 
          ORDER BY p.tanggal_pinjam DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Peminjaman - Admin</title>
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
                <li><a href="kelola_peminjaman.php" class="active">Kelola Peminjaman</a></li>
                <li><a href="laporan.php">Laporan</a></li>
                <li><a href="../proses/logout.php">Logout</a></li>
            </ul>
        </div>
        
        <div class="content">
            <h1>Kelola Peminjaman</h1>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success"><?php echo $_GET['success']; ?></div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger"><?php echo $_GET['error']; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h3>Daftar Peminjaman</h3>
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
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_user']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_barang']); ?> (<?php echo htmlspecialchars($row['kode_barang']); ?>)</td>
                                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                        <td>
                                            <?php
                                            $status_class = '';
                                            $status_text = '';
                                            switch ($row['status']) {
                                                case 'menunggu':
                                                    $status_class = 'badge-warning';
                                                    $status_text = 'Menunggu';
                                                    break;
                                                case 'disetujui':
                                                    $status_class = 'badge-success';
                                                    $status_text = 'Disetujui';
                                                    break;
                                                case 'ditolak':
                                                    $status_class = 'badge-danger';
                                                    $status_text = 'Ditolak';
                                                    break;
                                                default:
                                                    $status_class = 'badge-info';
                                                    $status_text = 'Dikembalikan';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                                        </td>
                                        <td>
                                            <?php if ($row['status'] == 'menunggu'): ?>
                                                <button class="btn btn-success btn-small" onclick="openApproveModal(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['nama_user']); ?>', '<?php echo htmlspecialchars($row['nama_barang']); ?>')">Setujui</button>
                                                <button class="btn btn-danger btn-small" onclick="openRejectModal(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['nama_user']); ?>', '<?php echo htmlspecialchars($row['nama_barang']); ?>')">Tolak</button>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Approve -->
    <div id="approveModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Konfirmasi Persetujuan</h2>
                <button class="modal-close" onclick="closeApproveModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin <strong>menyetujui</strong> peminjaman ini?</p>
                <div class="modal-details">
                    <div class="detail-row">
                        <span class="detail-label">Peminjam:</span>
                        <span class="detail-value" id="approveUser"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Barang:</span>
                        <span class="detail-value" id="approveItem"></span>
                    </div>
                </div>
                <p class="modal-warning">⚠️ Stok barang akan berkurang 1 setelah persetujuan</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeApproveModal()">Batal</button>
                <button class="btn btn-success" onclick="confirmApprove()">Ya, Setujui</button>
            </div>
        </div>
    </div>

    <!-- Modal Reject -->
    <div id="rejectModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Konfirmasi Penolakan</h2>
                <button class="modal-close" onclick="closeRejectModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin <strong>menolak</strong> peminjaman ini?</p>
                <div class="modal-details">
                    <div class="detail-row">
                        <span class="detail-label">Peminjam:</span>
                        <span class="detail-value" id="rejectUser"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Barang:</span>
                        <span class="detail-value" id="rejectItem"></span>
                    </div>
                </div>
                <p class="modal-info">ℹ️ Peminjam akan menerima notifikasi bahwa peminjaman ditolak</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeRejectModal()">Batal</button>
                <button class="btn btn-danger" onclick="confirmReject()">Ya, Tolak</button>
            </div>
        </div>
    </div>

    <script>
        let approveId = null;
        let rejectId = null;

        function openApproveModal(id, user, item) {
            approveId = id;
            document.getElementById('approveUser').textContent = user;
            document.getElementById('approveItem').textContent = item;
            document.getElementById('approveModal').classList.add('show');
        }

        function closeApproveModal() {
            document.getElementById('approveModal').classList.remove('show');
            approveId = null;
        }

        function confirmApprove() {
            window.location.href = '?approve=' + approveId;
        }

        function openRejectModal(id, user, item) {
            rejectId = id;
            document.getElementById('rejectUser').textContent = user;
            document.getElementById('rejectItem').textContent = item;
            document.getElementById('rejectModal').classList.add('show');
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.remove('show');
            rejectId = null;
        }

        function confirmReject() {
            window.location.href = '?reject=' + rejectId;
        }

        // Close modal ketika click outside
        window.onclick = function(event) {
            const approveModal = document.getElementById('approveModal');
            const rejectModal = document.getElementById('rejectModal');
            
            if (event.target == approveModal) {
                closeApproveModal();
            }
            if (event.target == rejectModal) {
                closeRejectModal();
            }
        }

        // Close modal dengan ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeApproveModal();
                closeRejectModal();
            }
        });
    </script>
</body>
</html>
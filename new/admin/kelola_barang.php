<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require_once '../config/koneksi.php';

// Proses tambah barang
if (isset($_POST['tambah'])) {
    $kode_barang = mysqli_real_escape_string($koneksi, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $jumlah_total = (int)$_POST['jumlah_total'];
    
    $query = "INSERT INTO barang (kode_barang, nama_barang, kategori, deskripsi, jumlah_total, jumlah_tersedia) 
              VALUES ('$kode_barang', '$nama_barang', '$kategori', '$deskripsi', $jumlah_total, $jumlah_total)";
    mysqli_query($koneksi, $query);
    header("Location: kelola_barang.php?success=1");
    exit();
}

// Proses hapus barang
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM barang WHERE id=$id");
    header("Location: kelola_barang.php?success=2");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Barang - Admin</title>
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
            <h1>Kelola Barang</h1>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php echo $_GET['success'] == 1 ? 'Barang berhasil ditambahkan!' : 'Barang berhasil dihapus!'; ?>
                </div>
            <?php endif; ?>
            
            <!-- Form Tambah Barang -->
            <div class="card">
                <h3>Tambah Barang Baru</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Kode Barang</label>
                        <input type="text" name="kode_barang" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" name="kategori" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Jumlah Total</label>
                        <input type="number" name="jumlah_total" min="1" required>
                    </div>
                    <button type="submit" name="tambah" class="btn btn-primary">Tambah Barang</button>
                </form>
            </div>
            
            <!-- Tabel Daftar Barang -->
            <div class="table-container">
                <h3>Daftar Barang</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Total</th>
                            <th>Tersedia</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM barang ORDER BY id DESC";
                        $result = mysqli_query($koneksi, $query);
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . $row['kode_barang'] . "</td>";
                            echo "<td>" . $row['nama_barang'] . "</td>";
                            echo "<td>" . $row['kategori'] . "</td>";
                            echo "<td>" . $row['jumlah_total'] . "</td>";
                            echo "<td>" . $row['jumlah_tersedia'] . "</td>";
                            echo "<td>
                                    <a href='edit_barang.php?id=" . $row['id'] . "' class='btn-edit'>Edit</a>
                                    <button class='btn-hapus' onclick=\"openDeleteModal(" . $row['id'] . ", '" . htmlspecialchars($row['nama_barang']) . "')\">Hapus</button>
                                  </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Delete -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Konfirmasi Hapus</h2>
                <button class="modal-close" onclick="closeDeleteModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin <strong>menghapus</strong> barang ini?</p>
                <div class="modal-details">
                    <div class="detail-row">
                        <span class="detail-label">Barang:</span>
                        <span class="detail-value" id="deleteItemName"></span>
                    </div>
                </div>
                <p class="modal-danger">⚠️ Aksi ini tidak dapat dibatalkan. Semua data terkait akan dihapus permanen.</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeDeleteModal()">Batal</button>
                <button class="btn btn-danger" onclick="confirmDelete()">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <script>
        let deleteId = null;

        function openDeleteModal(id, itemName) {
            deleteId = id;
            document.getElementById('deleteItemName').textContent = itemName;
            document.getElementById('deleteModal').classList.add('show');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('show');
            deleteId = null;
        }

        function confirmDelete() {
            window.location.href = '?hapus=' + deleteId;
        }

        // Close modal ketika click outside
        window.onclick = function(event) {
            const deleteModal = document.getElementById('deleteModal');
            if (event.target == deleteModal) {
                closeDeleteModal();
            }
        }

        // Close modal dengan ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
</body>
</html>
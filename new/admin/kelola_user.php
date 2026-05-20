<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
require_once '../config/koneksi.php';

// Proses tambah user
if (isset($_POST['tambah'])) {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);
    $role = $_POST['role'];
    
    $query = "INSERT INTO users (nama_lengkap, username, password, role) 
              VALUES ('$nama_lengkap', '$username', '$password', '$role')";
    mysqli_query($koneksi, $query);
    header("Location: kelola_user.php?success=1");
    exit();
}

// Proses hapus user
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM users WHERE id=$id");
    header("Location: kelola_user.php?success=2");
    exit();
}

// Ambil semua user
$query = "SELECT * FROM users ORDER BY nama_lengkap";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin-style.css">
</head>
<body>
    <div class="wrapper">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="kelola_user.php" class="active">Kelola User</a></li>
                <li><a href="kelola_barang.php">Kelola Barang</a></li>
                <li><a href="kelola_peminjaman.php">Kelola Peminjaman</a></li>
                <li><a href="laporan.php">Laporan</a></li>
                <li><a href="../proses/logout.php">Logout</a></li>
            </ul>
        </div>
        
        <div class="content">
            <h1>Kelola User</h1>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php if ($_GET['success'] == 1) echo "User berhasil ditambahkan"; elseif ($_GET['success'] == 2) echo "User berhasil dihapus"; ?>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h3>Tambah User Baru</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" required>
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" required>
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" required>
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <button type="submit" name="tambah" class="btn btn-primary">Tambah User</button>
                    </form>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Daftar User</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                                        <td><?php echo htmlspecialchars($row['role']); ?></td>
                                        <td>
                                            <button class="btn-small btn-danger" onclick="openDeleteUserModal(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['nama_lengkap']); ?>', '<?php echo htmlspecialchars($row['username']); ?>')">Hapus</button>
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

    <!-- Modal Delete User -->
    <div id="deleteUserModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Konfirmasi Hapus User</h2>
                <button class="modal-close" onclick="closeDeleteUserModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin <strong>menghapus</strong> user ini?</p>
                <div class="modal-details">
                    <div class="detail-row">
                        <span class="detail-label">Nama:</span>
                        <span class="detail-value" id="deleteUserName"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Username:</span>
                        <span class="detail-value" id="deleteUserUsername"></span>
                    </div>
                </div>
                <p class="modal-danger">⚠️ Aksi ini tidak dapat dibatalkan. Semua data user akan dihapus permanen.</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeDeleteUserModal()">Batal</button>
                <button class="btn btn-danger" onclick="confirmDeleteUser()">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <script>
        let deleteUserId = null;

        function openDeleteUserModal(id, name, username) {
            deleteUserId = id;
            document.getElementById('deleteUserName').textContent = name;
            document.getElementById('deleteUserUsername').textContent = username;
            document.getElementById('deleteUserModal').classList.add('show');
        }

        function closeDeleteUserModal() {
            document.getElementById('deleteUserModal').classList.remove('show');
            deleteUserId = null;
        }

        function confirmDeleteUser() {
            window.location.href = '?hapus=' + deleteUserId;
        }

        // Close modal ketika click outside
        window.onclick = function(event) {
            const deleteUserModal = document.getElementById('deleteUserModal');
            if (event.target == deleteUserModal) {
                closeDeleteUserModal();
            }
        }

        // Close modal dengan ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeDeleteUserModal();
            }
        });
    </script>
</body>
</html>
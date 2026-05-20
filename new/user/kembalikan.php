<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../index.php");
    exit();
}
require_once '../config/koneksi.php';

// Pastikan ada parameter id dan peminjaman milik user
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $user_id = $_SESSION['user_id'];

    // cek apakah peminjaman masih "disetujui" dan milik user
    $cek = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id=$id AND user_id=$user_id AND status='disetujui'");
    if (mysqli_num_rows($cek) > 0) {
        $row = mysqli_fetch_assoc($cek);
        // update status peminjaman menjadi kembali
        mysqli_query($koneksi, "UPDATE peminjaman SET status='dikembalikan', tanggal_kembali=CURDATE() WHERE id=$id");
        // kembalikan stok barang
        mysqli_query($koneksi, "UPDATE barang SET jumlah_tersedia = jumlah_tersedia + 1 WHERE id=" . $row['barang_id']);
        header("Location: dashboard.php?returned=1");
        exit();
    }
}

// jika tidak valid arahkan kembali
header("Location: dashboard.php");
exit();

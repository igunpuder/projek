<?php
session_start();
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi field kosong
    if (empty($nama_lengkap) || empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        header("Location: ../register.php?error=empty_fields");
        exit();
    }
    
    // Validasi password match
    if ($password !== $confirm_password) {
        header("Location: ../register.php?error=password_mismatch");
        exit();
    }
    
    // Validasi panjang password
    if (strlen($password) < 6) {
        header("Location: ../register.php?error=password_length");
        exit();
    }
    
    // Cek username sudah ada
    $query_check = "SELECT id FROM users WHERE username = '$username'";
    $result_check = mysqli_query($koneksi, $query_check);
    
    if (mysqli_num_rows($result_check) > 0) {
        header("Location: ../register.php?error=username_exists");
        exit();
    }
    
    // Hash password dengan MD5 (sesuai dengan sistem login yang ada)
    $password_hashed = md5($password);
    
    // Insert user baru dengan role 'user'
    $query_insert = "INSERT INTO users (nama_lengkap, username, email, password, role, created_at) 
                     VALUES ('$nama_lengkap', '$username', '$email', '$password_hashed', 'user', NOW())";
    
    if (mysqli_query($koneksi, $query_insert)) {
        // Redirect ke login dengan pesan sukses
        header("Location: ../index.php?success=1");
        exit();
    } else {
        header("Location: ../register.php?error=1");
        exit();
    }
} else {
    header("Location: ../register.php");
    exit();
}
?>

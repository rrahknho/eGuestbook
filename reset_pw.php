<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $cek = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $new_pass = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890'), 0, 6);
        mysqli_query($conn, "UPDATE admin SET password='$new_pass' WHERE email='$email'");
        echo "
        <script>
            alert('Password baru Anda: $new_pass\\nSilakan login kembali dan ubah sandi Anda.');
            window.location='login_adm.html';
        </script>";
    } else {
        echo "
        <script>
            alert('Email tidak ditemukan dalam sistem!');
            window.location='lupa_pw.php';
        </script>";
    }
} else {
    header('Location: lupa_pw.php');
    exit;
}
?>
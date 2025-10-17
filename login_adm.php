<?php
session_start();
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $pw = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE username='$username' AND email='$email' AND password='$pw'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['id_admin'] = $row['id_admin'];
        $_SESSION['username'] = $row['username'];
        header("Location: login.html");
        exit;
    } else {
        echo "<script>alert('Username, email, atau password salah!'); window.location='login_adm.html';</script>";
    }
}
?>
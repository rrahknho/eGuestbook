<?php
session_start();
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $instansi = $_POST['instansi'];
    $keperluan = $_POST['keperluan'];

    $sqlTamu = "SELECT id_tamu FROM tamu WHERE nama='$nama' AND no_hp='$no_hp'";
    $resultTamu = mysqli_query($conn, $sqlTamu);

    if (mysqli_num_rows($resultTamu) > 0) {
        $row = mysqli_fetch_assoc($resultTamu);
        $id_tamu = $row['id_tamu'];
        mysqli_query($conn, "UPDATE tamu SET status_kehadiran='Hadir' WHERE id_tamu='$id_tamu'");
    } else {
        mysqli_query($conn, "INSERT INTO tamu (nama,no_hp,instansi,keperluan,status_kehadiran) VALUES ('$nama','$no_hp','$instansi','$keperluan','Hadir')");
        $id_tamu = mysqli_insert_id($conn);
    }

    $id_admin = isset($_SESSION['id_admin']) ? $_SESSION['id_admin'] : 1;

    $cekKunjungan = mysqli_query($conn, "SELECT id_kunjungan, status_urusan FROM kunjungan WHERE id_tamu='$id_tamu' AND tanggal=CURDATE() AND is_deleted=0");

    if (mysqli_num_rows($cekKunjungan) > 0) {
        $rowKunjungan = mysqli_fetch_assoc($cekKunjungan);
        if ($rowKunjungan['status_urusan'] == 'Selesai') {
            mysqli_query($conn, "INSERT INTO kunjungan (tanggal,jam_datang,keperluan,id_admin,id_tamu,waktu_kunjungan,is_deleted,status_urusan) VALUES (CURDATE(),CURTIME(),'$keperluan','$id_admin','$id_tamu',NOW(),0,'Proses')");
            header("Location: success.html");
        } else {
            header("Location: success.html");
        }
    } else {
        mysqli_query($conn, "INSERT INTO kunjungan (tanggal,jam_datang,keperluan,id_admin,id_tamu,waktu_kunjungan,is_deleted,status_urusan) VALUES (CURDATE(),CURTIME(),'$keperluan','$id_admin','$id_tamu',NOW(),0,'Proses')");
        header("Location: success.html");
    }
    exit;
}
?>
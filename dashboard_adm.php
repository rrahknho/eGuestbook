<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['id_admin'])) {
    header("Location: login_adm.html");
    exit;
}
if (isset($_GET['selesai'])) {
    $id = $_GET['selesai'];
    mysqli_query($conn, "UPDATE kunjungan SET status_urusan='Selesai', jam_pulang=NOW(), is_deleted=1 WHERE id_kunjungan='$id'");
    header("Location: dashboard_adm.php");
    exit;
}
$result = mysqli_query($conn, "SELECT k.*, t.nama, t.instansi FROM kunjungan k JOIN tamu t ON k.id_tamu=t.id_tamu WHERE k.is_deleted=0 ORDER BY k.jam_datang DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<style>
body{
  font-family:Arial,sans-serif;
  background:#f3f3f3;
  margin:0;
  padding:0;
}
.header{
  background:#007b5e;
  color:#fff;
  padding:15px 40px;
  display:flex;
  justify-content:space-between;
  align-items:center;
}
.header h2{margin:0;}
.header a{
  color:#fff;
  text-decoration:none;
  font-weight:bold;
  margin-left:10px;
}
.header a:hover{text-decoration:underline;}
.container{
  width:100%;
  background:#fff;
  margin:0;
  padding:30px 40px;
  box-shadow:0 3px 8px rgba(0,0,0,0.1);
  box-sizing:border-box;
}
table{
  width:100%;
  border-collapse:collapse;
}
th,td{
  border:1px solid #ccc;
  padding:10px;
  text-align:center;
}
th{
  background:#007b5e;
  color:#fff;
}
a.btn{
  background:#007b5e;
  color:#fff;
  padding:8px 14px;
  border-radius:6px;
  text-decoration:none;
  display:inline-block;
  margin-top:6px;
}
a.btn:hover{background:#005f46;}
.status-proses{
  color:#fff;
  background:#f39c12;
  padding:6px 10px;
  border-radius:5px;
  font-weight:bold;
}
.status-selesai{
  color:#fff;
  background:#28a745;
  padding:6px 10px;
  border-radius:5px;
  font-weight:bold;
}
.sedang-berlangsung{
  color:#f39c12;
  font-weight:bold;
}
</style>
</head>
<body>
<div class="header">
  <h2>Dashboard Kunjungan Tamu</h2>
  <div>
    <span style="margin-right:15px;">Halo, <?= htmlspecialchars($_SESSION['username']) ?> 👋</span>
    <a href="arsip.php">Arsip Tamu</a>
    <a href="logout.php">Logout</a>
  </div>
</div>

<div class="container">
<table>
<tr>
<th>ID</th>
<th>Nama</th>
<th>Instansi</th>
<th>Keperluan</th>
<th>Jam Datang</th>
<th>Jam Pulang</th>
<th>Status Urusan</th>
</tr>
<?php while($row=mysqli_fetch_assoc($result)): ?>
<tr>
<td><?= $row['id_kunjungan'] ?></td>
<td><?= $row['nama'] ?></td>
<td><?= $row['instansi'] ?></td>
<td><?= $row['keperluan'] ?></td>
<td><?= date('H:i', strtotime($row['jam_datang'])) ?></td>
<td>
<?php 
if (empty($row['jam_pulang']) || $row['jam_pulang'] == '0000-00-00 00:00:00' || $row['jam_pulang'] == '00:00:00') {
    echo "<span class='sedang-berlangsung'>Sedang berlangsung</span>";
} else {
    echo date('H:i', strtotime($row['jam_pulang']));
}
?>
</td>
<td>
<?php if($row['status_urusan']=='Proses'): ?>
<span class="status-proses">Proses</span><br>
<a class="btn" href="?selesai=<?= $row['id_kunjungan'] ?>">Tandai Selesai</a>
<?php else: ?>
<span class="status-selesai">Selesai</span>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
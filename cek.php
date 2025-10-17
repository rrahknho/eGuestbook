<?php
include "koneksi.php";

echo "<h3>Database: </h3>";
$result = mysqli_query($conn, "SELECT DATABASE() as db");
$row = mysqli_fetch_assoc($result);
echo "Sedang pakai database: <b>".$row['db']."</b><br><br>";

echo "<h3>Kolom tabel tamu:</h3>";
$result = mysqli_query($conn, "DESCRIBE tamu");
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . " - " . $row['Type'] . "<br>";
}
?>

<?php
include 'koneksi.php';
$res = mysqli_query($conn, "DESCRIBE news");
echo "SCHEMA:\n";
while($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}
echo "\nDATA:\n";
$res = mysqli_query($conn, "SELECT * FROM news");
while($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}
?>

<?php
include 'koneksi.php';
$res = mysqli_query($conn, "SELECT id, title, cover FROM books");
while($row = mysqli_fetch_assoc($res)) {
    echo "{$row['id']} | {$row['title']} | {$row['cover']}\n";
}
?>

<?php
include 'koneksi.php';
$res = mysqli_query($conn, "SELECT id, title, cover FROM books");
echo "BOOK COVERS:\n";
while($row = mysqli_fetch_assoc($res)) {
    $exists = file_exists($row['cover']) ? "EXISTS" : "MISSING";
    echo "ID: {$row['id']} | Title: {$row['title']} | Path: {$row['cover']} | Status: $exists\n";
}
?>

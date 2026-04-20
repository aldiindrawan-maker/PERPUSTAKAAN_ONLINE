<?php
include 'koneksi.php';
$res = mysqli_query($conn, "SELECT id, title, cover FROM books");
echo "BROKEN COVERS:\n";
$broken_count = 0;
while($row = mysqli_fetch_assoc($res)) {
    $path = $row['cover'];
    $broken = false;
    if (strpos($path, 'http') === 0) {
        $headers = @get_headers($path);
        if(!$headers || !strpos($headers[0], '200')) {
            echo "ID: {$row['id']} | Status: URL_404 | Title: {$row['title']}\n";
            $broken = true;
        }
    } else {
        if (!file_exists($path)) {
            echo "ID: {$row['id']} | Status: FILE_MISSING | Path: $path | Title: {$row['title']}\n";
            $broken = true;
        }
    }
    if ($broken) $broken_count++;
}
echo "TOTAL BROKEN: $broken_count\n";
?>

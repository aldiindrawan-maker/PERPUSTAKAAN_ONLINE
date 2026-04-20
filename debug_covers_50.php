<?php
include 'koneksi.php';
$res = mysqli_query($conn, "SELECT id, title, cover FROM books LIMIT 50");
while($row = mysqli_fetch_assoc($res)) {
    $path = $row['cover'];
    $is_url = (strpos($path, 'http') === 0);
    $status = "OK";
    if ($is_url) {
        $headers = @get_headers($path);
        if(!$headers || !strpos($headers[0], '200')) $status = "BROKEN_URL";
    } else {
        if (!file_exists($path)) $status = "BROKEN_FILE";
    }
    if ($status != "OK") {
        echo "ID: {$row['id']} | Status: $status | Title: {$row['title']} | Path: $path\n";
    }
}
?>

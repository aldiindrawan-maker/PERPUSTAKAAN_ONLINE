<?php
include 'koneksi.php';
$res = mysqli_query($conn, "SELECT id, title, cover FROM books");
echo "BOOK COVERS STATUS:\n";
while($row = mysqli_fetch_assoc($res)) {
    $path = $row['cover'];
    $status = "UNKNOWN";
    
    if (strpos($path, 'http') === 0) {
        // Check URL headers
        $headers = @get_headers($path);
        if($headers && strpos($headers[0], '200')) {
            $status = "URL_OK";
        } else {
            $status = "URL_404";
        }
    } else {
        // Check local file
        if (file_exists($path)) {
            $status = "FILE_OK";
        } else {
            $status = "FILE_MISSING";
        }
    }
    echo "ID: {$row['id']} | Status: $status | Path: $path\n";
}
?>

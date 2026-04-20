<?php
include 'koneksi.php';
$output = "";

$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'news'");
if (mysqli_num_rows($table_check) == 0) {
    $output .= "ERROR: Table 'news' does not exist.\n";
} else {
    $output .= "SUCCESS: Table 'news' exists.\n";
    $columns = mysqli_query($conn, "DESCRIBE news");
    while($col = mysqli_fetch_assoc($columns)) {
        $output .= "Column: " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
}

file_put_contents('db_status.txt', $output);
?>

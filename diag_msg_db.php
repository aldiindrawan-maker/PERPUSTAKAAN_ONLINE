<?php
include 'koneksi.php';
$output = "";

$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'messages'");
if (mysqli_num_rows($table_check) == 0) {
    $output .= "ERROR: Table 'messages' does not exist.\n";
} else {
    $output .= "SUCCESS: Table 'messages' exists.\n";
    $columns = mysqli_query($conn, "DESCRIBE messages");
    while($col = mysqli_fetch_assoc($columns)) {
        $output .= "Column: " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
}

file_put_contents('msg_db_status.txt', $output);
?>

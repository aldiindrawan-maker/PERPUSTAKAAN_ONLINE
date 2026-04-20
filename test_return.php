<?php
include 'koneksi.php';
include 'functions.php';

echo "Returning loan ID 19...\n";
$res = returnBook(19);
var_dump($res);

echo "\nFINES TABLE:\n";
$res2 = mysqli_query($conn, "SELECT * FROM fines");
while($row = mysqli_fetch_assoc($res2)) {
    print_r($row);
}

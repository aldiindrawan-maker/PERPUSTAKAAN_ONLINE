<?php
include 'koneksi.php';

echo "FINES:\n";
$res = mysqli_query($conn, "SELECT * FROM fines");
while($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}

echo "\nLOANS PAST DUE DATE:\n";
$res2 = mysqli_query($conn, "SELECT id, member_id, book_id, loan_date, due_date, status FROM loans WHERE due_date < CURDATE() AND status='pinjam'");
while($row = mysqli_fetch_assoc($res2)) {
    print_r($row);
}

// simulate what getActiveLateLoans does:
$today = date('Y-m-d');
$query = "SELECT l.id, DATEDIFF('$today', l.due_date) as days_late, DATEDIFF('$today', l.due_date) * 1000 as amount FROM loans l WHERE l.status = 'pinjam' AND l.due_date < '$today'";
echo "\nLATE LOANS FETCH:\n";
$res3 = mysqli_query($conn, $query);
if($res3) {
    while($row = mysqli_fetch_assoc($res3)) {
        print_r($row);
    }
} else {
    echo "Query Error: " . mysqli_error($conn);
}

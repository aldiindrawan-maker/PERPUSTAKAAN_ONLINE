<?php
include 'koneksi.php';
// Insert a book
mysqli_query($conn, "INSERT INTO books (title, author, isbn, category, stock) VALUES ('Test Book', 'Test Author', '111', 'Fiksi', 10)");
$book_id = mysqli_insert_id($conn);

// Insert a member
mysqli_query($conn, "INSERT INTO members (full_name, username) VALUES ('Budi', 'budi123')");
$member_id = mysqli_insert_id($conn);

// Insert a late loan
$loan_date = '2026-02-01';
$due_date = '2026-02-15';
mysqli_query($conn, "INSERT INTO loans (book_id, member_id, loan_date, due_date, status) VALUES ($book_id, $member_id, '$loan_date', '$due_date', 'pinjam')");
$loan_id = mysqli_insert_id($conn);

echo "Inserted Loan ID: $loan_id\n";

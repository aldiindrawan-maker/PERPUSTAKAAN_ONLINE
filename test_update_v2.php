<?php
include 'functions.php';
$id = 20; // Using ID 20 from previous listing
$original = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM books WHERE id=$id"));
if (!$original) {
    die("Book ID $id not found.\n");
}
echo "Original Title: " . $original['title'] . "\n";

$new_title = $original['title'] . " (UPDATED)";
$data = [
    'id' => $id,
    'title' => $new_title,
    'author' => $original['author'],
    'category' => $original['category'],
    'stock' => $original['stock'],
    'cover' => $original['cover'],
    'pdf_file' => $original['pdf_file']
];

if (upsertBook($data)) {
    echo "Update Success!\n";
    $updated = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM books WHERE id=$id"));
    echo "New Title: " . $updated['title'] . "\n";
    
    // Revert
    mysqli_query($conn, "UPDATE books SET title='{$original['title']}' WHERE id=$id");
    echo "Reverted.\n";
} else {
    echo "Update Failed: " . mysqli_error($conn) . "\n";
}
?>

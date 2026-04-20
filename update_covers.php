<?php
include 'koneksi.php';
$updates = [
    6 => 'https://images.unsplash.com/photo-1544923246-77307dd654ca?q=80&w=400',
    14 => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=400',
    16 => 'https://images.unsplash.com/photo-1474932430478-3a7dfb2eb6ca?q=80&w=400'
];

foreach ($updates as $id => $url) {
    $q = "UPDATE books SET cover='$url' WHERE id=$id";
    if (mysqli_query($conn, $q)) {
        echo "Updated ID $id\n";
    } else {
        echo "Failed ID $id: " . mysqli_error($conn) . "\n";
    }
}
?>

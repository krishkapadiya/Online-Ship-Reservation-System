<?php
include 'conn.php';
$conn = connect();
$r = mysqli_query($conn, 'SELECT id, name, images FROM boat');
while($f = mysqli_fetch_assoc($r)) {
    echo "ID: " . $f['id'] . " | Name: " . $f['name'] . " | Images: " . $f['images'] . "\n";
}
?>

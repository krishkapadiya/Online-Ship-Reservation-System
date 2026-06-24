<?php
$c = mysqli_connect('localhost', 'root', '', 'otrsphp');
$r = mysqli_query($c, 'SELECT name, images FROM boat');
while($f = mysqli_fetch_assoc($r)) {
    echo $f['name'] . ": " . $f['images'] . "\n";
}

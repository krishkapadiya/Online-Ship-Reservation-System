<?php
include 'conn.php';
$conn = connect();
$result = $conn->query("SELECT * FROM booked LIMIT 20");
echo "Total rows: " . $result->num_rows . "\n";
while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | Code: " . $row['code'] . " | SchedID: " . $row['schedule_id'] . "\n";
}
?>

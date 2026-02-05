<?php
include 'db.php';

$sql = "SELECT COUNT(*) AS total_students FROM students";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo "<h2>COUNT Function</h2>";
echo "Total Students: " . $row['total_students'];
?>

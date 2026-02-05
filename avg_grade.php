<?php
include 'db.php';

$sql = "SELECT AVG(grade) AS avg_grade FROM students";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo "<h2>AVG Function</h2>";
echo "Average Grade: " . $row['avg_grade'];
?>

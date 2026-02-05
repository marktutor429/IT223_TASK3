<?php
include 'db.php';

$sql = "SELECT MAX(grade) AS highest_grade FROM students";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo "<h2>MAX Function</h2>";
echo "Highest Grade: " . $row['highest_grade'];
?>

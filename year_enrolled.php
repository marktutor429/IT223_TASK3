<?php
include 'db.php';

$sql = "SELECT name, YEAR(enrollment_date) AS year_enrolled FROM students";
$result = $conn->query($sql);

echo "<h2>YEAR Function</h2>";

while($row = $result->fetch_assoc()){
    echo $row['name']." - ".$row['year_enrolled']."<br>";
}
?>

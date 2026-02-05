<!DOCTYPE html>
<html>
<head>
<title>SQL Functions Project</title>
</head>
<body>

<h1>SQL Functions in MySQL</h1>

<table border="1" cellpadding="10">
<tr>
<th>SQL Function</th>
<th>Description</th>
<th>Example Code</th>
<th>Example Output</th>
</tr>

<tr>
<td>COUNT()</td>
<td>Counts number of rows</td>
<td>SELECT COUNT(*) FROM students;</td>
<td><a href="count_students.php">View Output</a></td>
</tr>

<tr>
<td>AVG()</td>
<td>Calculates average grade</td>
<td>SELECT AVG(grade) FROM students;</td>
<td><a href="avg_grade.php">View Output</a></td>
</tr>

<tr>
<td>MAX()</td>
<td>Highest grade</td>
<td>SELECT MAX(grade) FROM students;</td>
<td><a href="max_grade.php">View Output</a></td>
</tr>

<tr>
<td>UPPER()</td>
<td>Convert to uppercase</td>
<td>SELECT UPPER(name) FROM students;</td>
<td><a href="upper_names.php">View Output</a></td>
</tr>

<tr>
<td>YEAR()</td>
<td>Extract year from date</td>
<td>SELECT YEAR(enrollment_date) FROM students;</td>
<td><a href="year_enrolled.php">View Output</a></td>
</tr>

</table>

</body>
</html>

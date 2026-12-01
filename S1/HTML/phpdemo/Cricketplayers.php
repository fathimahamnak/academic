</html>
<head>
<title>Cricket players</title>
</head>
<body>
<h2>List of Cricket Players</h2>
<?php
$students=array("Virat kohli","Sachin Tendulkar","MS Dhoni","Jasprit Bumrah","Don bradman");
echo "<table border='1'>";

echo "<tr>";
echo "<th>Sl.No</th>";
echo "<th>Players Name</th>";
echo "</tr>";

for($i=0; $i<count($students); $i++)
{
echo "<tr>";
echo "<td>" . ($i + 1) . "</td>";
echo "<td>" . $students[$i] . "</td>";
echo "</tr>";
}
echo "</table>";
?>
</body>
</html>

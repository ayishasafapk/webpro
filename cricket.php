<html>
<head>
<title>cricket players</title>
</head>
<body>
<h2>List of cricket players</h2>


<?php
$students=array("Dhoni","sachin tendulkar","virat kholi","joe root","Ricky");
echo"<table border='1'>";
echo"<tr>";
echo"<th>Sl.No</th>";
echo"</tr>";
for ($i = 0; $i < count($students); $i++)
{
echo "<tr>";
echo "<td>" . ($i + 1) . "</td>";
echo "<td>" . $students[$i] . "</td>";
echo "</tr>";
}
echo"</table>";
?>
</body>
</html>

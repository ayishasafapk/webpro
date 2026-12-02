<html>
<body>
<form method="POST">
Enter number;
<input type="text" name="n"><br>
<input type="submit" name="submit" value="factorial">
</form>
<?php
if(isset($_POST['submit'])){
$n=$_POST['n'];
$fact=1;
for($i=1;$i<=$n;$i++)
{
$fact=$fact * $i;
}
echo "Factorial=" .$fact;
}
?>
</body>
</html>
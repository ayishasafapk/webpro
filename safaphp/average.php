<html>
<body>
<form method="POST">
Enter First Number:
<input type="number" name="a"><br>
Enter second Number:
<input type="number" name="b"><br>
Enter Third Number:
<input type="number" name="c"><br>
<input type="Submit" name="submit" value="calculate">
</form>

<?php
if(isset($_POST['submit'])){
$a=$_POST['a'];
$b=$_POST['b'];
$c=$_POST['c'];
$avg=($a+$b+$c)/3;
echo "Average = ".$avg;
}
?>
</body>
</html>

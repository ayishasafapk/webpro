<html>
<body>
<form method="POST">
Enter celcius;
<input type="number" name="celcius"><br>
<input type="submit" name="submit" value="celcius">
</form>
<?php
if(isset($_POST['submit'])){
$celcius=$_POST['celcius'];
$f=($celcius * 9/5)+32;
echo "Fahrenheit=" .$f;
}
?>
</body>
</html>

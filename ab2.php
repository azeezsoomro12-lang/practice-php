<?php
echo "<center>";
echo "<h1>";
echo "basic salery:";
echo $number=$_POST["number"];
echo"<br>";
$a=$number;
$b=($a*10)/100;
$d=($a*15)/100;
$e=($a*5)/100;
echo "home allowns 10%:".$b;
echo"<br>";
echo "madical allowns 15%:".$d;
echo"<br>";
echo "dectaction 5%:".$e;
echo "<br>";
$f=($a+$b+$d);
$total=($f-$e);
echo "tolat salery:".$total;
?>	
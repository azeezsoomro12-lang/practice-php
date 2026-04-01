<?php
echo "<center>";
echo "<h1>";
echo "Unit:".$Unit=$_POST["Unit"];
echo "<br>";

if($Unit>=1 && $Unit<=100)
{
	$b=($a*30);
	echo "the Bill is :".$b;
}
elseif($Unit>=100 && $Unit<=150)
{
	$c=$Unit-100;
	$d=($c*50);
	$e=($b+$d);
	echo "the bill is:".$e; 
	} 
	
elseif($Unit>=150 && $Unit<=200)
{
	 $c=100*30;
	$f=50*50;
	$g=($Unit-150);
	$k=$g*100;
	
	$h=($f+$c+$k);
	echo "the bill is :".$h;
	} 
	
	else{
		echo "incomleted";
}
?>	
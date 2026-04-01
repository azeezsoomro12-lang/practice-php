<?php
echo "<center>";
echo "<h1>";
echo $Lucky=$_POST["Lucky"];
echo "<br>";
if($Lucky>=100 && $Lucky<=150)
{
	echo "your lucky Number.... :".$Lucky;
}
elseif($Lucky>=200 && $Lucky<=300)
{
	echo "you win the game :".$Lucky;
}
else{
	echo "Sorry you losee.....";
}
?>
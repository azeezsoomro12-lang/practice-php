<?php
echo "<center>";
echo "<h1>";
echo $Name=$_POST["Name"];
echo"<br>";
echo $Age=$_POST["Age"];
echo "<br>";
if($Age>=18 && $Age<=25)
{
	echo "your slip is ready :".$Age;
}
elseif($Age>=26 && $Age<=35)
{
	echo "your slip in prosses :".$Age;
}
else{
	echo "sor yor age not match.....";
}
	






?>
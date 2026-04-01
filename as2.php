<?php
echo "<center>";
echo "<h1>";
echo $number=$_POST["number"];
echo"<br>";
echo $name=$_POST["name"];
echo"<br>";
if($number<$name)
{
	echo "condetion is true";
}
elseif($number > 20 || $number <20)
{
	echo "Next Condition is run....";
}
else{
	echo "condetion is false";
}


?>
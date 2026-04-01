<?php
echo "<center>";
echo "<h1>";
 $Email=$_POST["Email"];
echo"<br>";
 $Password=$_POST["Password"];
echo"<br>";

$Email=="azeezsoomro12@gmail.com";	
$Password=="123456";
if($Email=="azeezsoomro12@gmail.com"&&$Password=="123456")
{
	echo "broo you Are LoGin ";
}
else{
	echo "your Email or Password is Wrong";
}


?>
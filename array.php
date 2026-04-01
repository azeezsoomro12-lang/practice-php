<center>
<h1>
<?php

	$arr=array(10,20,30,40,50);

	//echo $arr[3];
	// for($a=0 ;$a<4;$a++)
	// {
		// if($arr[$a]==30){
			// $arr[$a]=300;
		// }
		// echo $arr[$a];
		// echo "<br>";
	// }
	//echo count($arr);
	
	for($a=count($arr)-1;$a>=0;$a--)
	{
		echo $arr[$a];
		echo "<br>";
	}
?>
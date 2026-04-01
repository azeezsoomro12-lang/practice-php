<?php
echo "<center>";
echo "<h1>";
echo "English:".$English=$_POST["English"];
echo"<br>";
echo "Chemistry:".$Chemistry=$_POST["Chemistry"];
echo"<br>";
echo "Biology:".$Biology=$_POST["Biology"];
echo"<br>";
echo "Physics:".$Physics=$_POST["Physics"];
echo"<br>";
echo "Math:".$Math=$_POST["Math"];
echo"<br>";
echo "<Optin Mark>";
$obtainmarks=($English+$Chemistry+$Biology+$Physics+$Math);
echo "Obtain Marks  :".$obtainmarks;
echo"<br>";
$per=$obtainmarks*100/500;
echo "Percentage  :".$per;
if($per>=90 && $per<=100)
{
	echo "<br>";
	echo "Grade A+1 :";
}
elseif($per>=80 && $per<90)
{
	echo "<br>";
	echo "Grade A :";
}
elseif($per>=70 && $per<80)
{
	echo "<br>";
	echo "Grade B :";
}
elseif($per>=60 && $per<70)
{
	echo "<br>";
	echo "Grade C :";
}
elseif($per>=50 && $per<60)
{
	echo "<br>";
	echo " Grade D :";
}
elseif($per>=40 && $per<=50)
{
	echo "<br>";
	echo "Pass :";
}
elseif($per<40)
{
	echo "<br>";
	echo "Fail :";
}


?>
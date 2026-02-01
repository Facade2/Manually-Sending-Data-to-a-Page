<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
<?php
//script 3.7 - hello.php
ini_set('display_errors', 1);//let me learn from my mistakes
error_reporting(E_ALL); //show me all the possible problems!

//This page should receive a name value in the URL. 

//say "Hello":
$name = $_GET['name'];
print "<p> Hello, <span class = \"bold\">$name</span>!</p>";


?>	
</body>
</html>
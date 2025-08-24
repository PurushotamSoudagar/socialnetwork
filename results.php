

<!DOCTYPE html>
<?php
session_start();
include("includes/header.php");

if(!isset($_SESSION['user_email']))
{
	header("location: index.php");
}
?>
<html>
<head>
	
	<title> See Results</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="./style/css/bootstrap.css">
	<script src="./style/js/jquery.js.js"></script>
	<script src="./style/js/bootstrap.js"></script>
	<link rel="stylesheet" type="text/css" href="./style/home_style2.css">
		
</head>
<body>
<div class="row">
	<center><h2>See Your results here</h2></center>
	<?php results(); ?>
</div>
</body>
</html>

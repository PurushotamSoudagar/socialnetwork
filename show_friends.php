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
	
	<title>Find People</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="./style/css/bootstrap.css">
	<script src="./style/js/jquery.js.js"></script>
	<script src="./style/js/bootstrap.js"></script>
	<link rel="stylesheet" type="text/css" href="./style/home_style2.css">
		
</head>
<body style="background-image: url('./images/img12.jpg');">
	<div class="row">
		<div class="col-sm-12">
			<center><h2 style="color: white;">Your Friends</h2></center><br><br>
			<div class="row">
				<div class="col-sm-4">
				</div>
				<div class="col-sm-4">
				</div>
				<div class="col-sm-4">
				</div>
			</div><br><br>
			<?php  
				search_friends();
			?>
		</div>
	</div>
</body>
</html>
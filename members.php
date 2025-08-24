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
<body style="background-image: url('./images/slider5.jpg');">
	<div class="row">
		<div class="col-sm-12">
			<center><h2 style="color: white;">Find New People</h2></center><br><br>
			<div class="row">
				<div class="col-sm-4">
				</div>
				<div class="col-sm-4">
					<form class="search_form" action="">
						<input type="text" style="height: 35px" name="search_user" placeholder="search people">
						<button class="btn btn-info" style="margin-left: 5px;height: 35px;padding-bottom: 4px;padding-top: 1px;" type="submit" name="search_user_btn">Search<span class="glyphicon glyphicon-search" style="padding-left: 5px;"></span></button>
					</form>
				</div>
				<div class="col-sm-4">
				</div>
			</div><br><br>
			<?php  
				search_user();
			?>
		</div>
	</div>
</body>
</html>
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

	<title>My Post </title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="./style/css/bootstrap.css">
	<script src="./style/js/jquery.js.js"></script>
	<script src="./style/js/bootstrap.js"></script>
	<link rel="stylesheet" type="text/css" href="./style/home_style2.css">
		
</head>
<body style="background-image: url('./images/img_b1.jpg');">
<div class="row">
	<div class="col-sm-12">
		<center><h2 style="color: white">Your Latest Posts</h2></center>
		<?php user_posts(); ?>
		
	</div>
</div>
</body>
</html>

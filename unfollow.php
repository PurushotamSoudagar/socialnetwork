<!DOCTYPE html>
<?php
session_start();
include("includes/connection.php");
include("functions/functions.php");

if(!isset($_SESSION['user_email']))
{
	header("location: index.php");
}
?>
<html>
<head>
	<title>Unfollow</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="./style/css/bootstrap.css">
	<script src="./style/js/jquery.js.js"></script>
	<script src="./style/js/bootstrap.js"></script>
</head>
<body>
	<div class="row">
		<div class="col-sm-12" class="well">
			<center><h2>Unfollowed friends</h2></center><br><br>
			<div class="row">
				<div class="col-sm-4">
				</div>
				</div>
			</div><br><br>
			<?php  
				unfollow_frnd();
				
			?>
			
		</div>



</body>
</html>

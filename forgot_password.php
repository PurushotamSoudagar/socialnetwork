<!DOCTYPE html>
<html>
<head>
	<title>Forgotten Password</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="./style/css/bootstrap.css">
	<script src="./style/js/jquery.js.js"></script>
	<script src="./style/js/bootstrap.js"></script>	
</head>
<style>
	body{
		overflow-x: hidden;
	}
	.main-content{
		width: 50%;
		height: 40%;
		margin: 10px auto;
		background-color: #fff;
		border: 2px solid #e6e6e6;
		padding: 40px 50px;
	}
	.header{
		border: 0px solid #000;
		margin-bottom: 5px;
	}
	.well{
		background-color: #187FAB;
	}
	#signup{
		width: 60%;
		border-radius: 30px;
	}
</style>
<body>
<div class="row">
	<div class="col-sm-12">
		<div class="well">
			<center><h1 style="color: white;"><strong>Social mate</strong></h1></center>
		</div>
	</div>
</div>
<div class="row">
	<div class="col-sm-12">
		<div class="main-content">
			<div class="header">
				<h3 style="text-align: center;"><strong>Forgot Password.</strong></h3><hr>
			</div>
			<div class="l_pass">
				<form action="" method="post">
					<div class="input-group">
						<span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
						<input type="email" name="email" class="form-control" placeholder="Enter your Email" required="required" id="email">
					</div><br>
					<hr>
					<pre class="text">Enter Your BestFriend name down below</pre>
					<div class="input-group">
						<span class="input-group-addon"><i class="glyphicon glyphicon-pencil"></i></span>
						<input id="msg" type="text"  class="form-control" name="recovery_account" placeholder="Someone" required="required">
					</div><br>
					<a style="text-decoration: none;float: right;color: #187FAB;" data-toggle="tooltip" title="signin" href="signin.php">Back to signin</a><br><br>
					<center><button  id="signup" class="btn btn-info btn-lg" name="submit">Submit</button></center>
				</form>
			</div>
		</div>
	</div>
</div>
</body>
</html>

<?php
session_start();

include("includes/connection.php");
	if(isset($_POST['submit']))
	{
		$email = htmlentities(mysqli_real_escape_string($con,$_POST['email']));
		$recovery_account =  htmlentities(mysqli_real_escape_string($con,$_POST['recovery_account']));

		$select_user ="select * from users where user_email='$email' AND recovery_account='$recovery_account'";
		$query = mysqli_query($con,$select_user);
		$check_user = mysqli_num_rows($query);
		if($check_user == 1)
		{
			$_SESSION['user_email'] = $email;
			echo "<script>window.open('change_password.php', '_self')</script>";
		}
		else
		{
			echo "<script>alert('Login failed,Your Email or BestFriend name is inccorect !')</script>";
		}
	}
?>
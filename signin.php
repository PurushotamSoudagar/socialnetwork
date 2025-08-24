<!DOCTYPE html>
<html>
<head>
	<title>Signin</title>
	<meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="./style/css/bootstrap.css">
	<script src="./style/js/jquery.js.js"></script>
	<script src="./style/js/bootstrap.js"></script>
	<script type="text/javascript">
			function show_password()
			{
				var x = document.getElementById("passwd");
				if(x.type === "password")
				{
					x.type = "text";
				}
				else
				{
					x.type="password";
				}
			}
		</script>
</head>
<style>
	body{
		overflow-x: hidden;
		background-image: url("./images/header.jpg");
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
	#signin{
		width: 60%;
		border-radius: 30px;
	}
	.overlap-text{
		position: relative;
	}
	.overlap-text a{
		position: absolute;
		top: 8px;
		right: 10px;
		font-size: 14px;
		text-decoration: none;
		font-family: 'Overpass Moo',monospace;
		letter-spacing: -1px;
	}
	.well{
		  background-image: radial-gradient(#da0303,#893062,#f2ba06);
	}

</style>
<body>
	<div class="row">
		<div class="col-sm-12">
			<div class="well ">
				<center>
					<img src="images/header_logo1.png" class="img-rounded" style="padding-left: 5px;margin-top:-60px" title="Social mate" width="420px" height="160px">

				</center>				
			</div>
	<div class="row">
		<div class="col-sm-12">
			<div class="main-content">
				<div class="header">
					<h3 style="text-align: center;"><strong>Login to Social mate</strong></h3>
				</div>
				<div class="l-part">
					<form method="post" action="">
						<input type="email" name="email" placeholder="Email" required="required" class="form-control input-md"><br>
						<div class="overlap-text">
							<input type="password" id="passwd" name="pass" placeholder="Password" required="required" class="form-control input-md"><br>
							<input type="checkbox"  onclick="show_password()"><strong style="padding-left: 3px;">Show Password</strong>
							<a  href="forgot_password.php" style="text-decoration: none;float: right;color: #187FAB;" data-toggle="tooltip" title="Reset Password">Forgot?</a>
							<br>
							</div>
							<b><a style="text-decoration: none;float:right;color: #187FAB;" data-toggle="tooltip" title="Create Account" href="signup.php">Don't Have an account ?</a></b><br><br>
							<center><button id="signin" class="btn btn-info btn-lg" name="login">Login</button></center>
							<?php include("login.php"); ?>
					</form>
				</div>
			</div>
		</div>
	</div>
			</div>
	</div>
</body>
</html>
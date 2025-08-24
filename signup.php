<!DOCTYPE html>
<html>
<head>
	<title>Sign up</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="./style/css/bootstrap.css">
	<script src="./style/js/jquery.js.js"></script>
	<script src="./style/js/bootstrap.js"></script>
</head>
<style>
	body{
		overflow-x: hidden;
		background-image: radial-gradient(#5bc0de,#32cc31,#dab510,#e42583,#5bc0de);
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
	
	#signup{
		width: 60%;
		border-radius: 30px;
	}
	.well{
		
		 background-image: radial-gradient(#da0303,#893062,#f2ba06);
	}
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
					<h3 style="text-align: center;"><strong>Join Social mate now..!</strong></h3><hr>
				</div>
				<div class="l-part">
					<form method="post" action="">
						<div class="input-group">
							<span class="input-group-addon"><i class="glyphicon glyphicon-pencil"></i></span>
							<input type="text" name="first_name" class="form-control" placeholder="First Name" required="required">
						</div><br>
						<div class="input-group">
							<span class="input-group-addon"><i class="glyphicon glyphicon-pencil"></i></span>
							<input type="text" name="last_name" class="form-control" placeholder="Last Name" required="required">
						</div><br>
						<div class="input-group">
							<span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
							<input id="ppassword" type="password" name="u_pass" class="form-control" placeholder="Password" required="required">
						</div><br>
						<div class="input-group">
							<span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
							<input id="email" type="email" name="u_email" class="form-control" placeholder="Email" required="required">
						</div><br>
						<div class="input-group">
							<span class="input-group-addon"><i class="glyphicon glyphicon-chevron-down"></i></span>
							<select class="form-control" name="u_country" required="required">
								<option disabled>Select Your Country</option>
								<option>India</option>
								<option>Japan</option>
								<option>Pakistan</option>
								<option>Uinted Kingdom</option>
								<option>Uinted States of America </option>
								<option>France</option>
								<option>Germany</option>
							</select>
						</div><br>
						<div class="input-group">
							<span class="input-group-addon"><i class="glyphicon glyphicon-chevron-down"></i></span>
							<select class="form-control input-md" name="u_gender" required="required">
								<option disabled>Select Your Gender</option>
								<option>Male</option>
								<option>Female</option>
								<option>other</option>
							</select>
						</div><br>
						<div class="input-group">
							<span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
							<input type="date" name="u_birthday" class="form-control input-md" placeholder="birthday" required="required">
						</div><br>
						<a style="text-decoration: none;float: right;color: #187FAB;" data-toggle="tooltip" title="signin" href="signin.php">Already have an account?</a><br><br>
						<center><button id="signup" class="btn btn-info btn-lg" name="sign_up">Signup</button></center>
						<?php include("insert_user.php"); ?>
					</form>
				</div>
			</div>
		</div>
	</div>
	</div>
	</div>
</body>
</html>
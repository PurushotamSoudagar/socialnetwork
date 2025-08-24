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
	<title>Edit Account Settings</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="./style/css/bootstrap.css">
	<script src="./style/js/jquery.js.js"></script>
	<script src="./style/js/bootstrap.js"></script>
	<link rel="stylesheet" type="text/css" href="./style/home_style2.css">

	    <script src="./style/js/jquery.js.js"></script>
		<script type="text/javascript">
			function show_password()
			{
				var x = document.getElementById("mypass");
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
<body>
<div class="row">
	<div class="col-sm-2">
	</div>
	<div class="col-sm-8">
		<form action="" method="post" enctype="mutlipart/form-data">
			<table class="table table-bordered table-hover">
				<tr align="center">
					<td colspan="6" class="active"><h2>Edit Your Profile</h2></td>
				</tr>
				<tr>
					<td style="font-weight: bold;">First name</td>
						<td>
							<input class="form-control" type="text" name="f_name" required="required" value="<?php echo $first_name; ?>">
						</td>
				</tr>
				<tr>
					<td style="font-weight: bold;">Last name</td>
						<td>
							<input class="form-control" type="text" name="l_name" required="required" value="<?php echo $last_name; ?>">
						</td>
				</tr>
				<tr>
					<td style="font-weight: bold;">User name</td>
						<td>
							<input class="form-control" type="text" name="u_name" required="required" value="<?php echo $user_name; ?>">
						</td>
				</tr>
				<tr>
					<td style="font-weight: bold;">Discription</td>
						<td>
							<input class="form-control" type="text" name="describe_user" required="required" value="<?php echo $describe_user; ?>">
						</td>
				</tr>
				<tr>
					<td style="font-weight: bold;">Rlationship Status</td>
						<td>
							<select class="form-control" name="Relationship">
								<option><?php echo $Relationship_status ; ?></option>
								<option>Single</option>
								<option>Engaged</option>
								<option>Married</option>
								<option>In a Relationship</option>
								<option>Seprated</option>
								<option>Divorced</option>
							</select>
					</td>
				</tr>
				<tr>
					<td style="font-weight: bold;">Password</td>
						<td>
							<input class="form-control" type="password" name="u_pass" id="mypass"required="required" value="<?php echo $user_pass;?>">
							<input type="checkbox" onclick="show_password()"><strong style="padding-left: 3px;">Show Password</strong>
						</td>
				</tr>
				<tr>
					<td style="font-weight: bold;">Email</td>
						<td>
							<input class="form-control" type="email" name="u_email" required="required" value="<?php echo $user_email; ?>">
						</td>
				</tr>
				<tr>
					<td style="font-weight: bold;">Country</td>
						<td>
							<select class="form-control" name="u_country">
								<option><?php echo $user_country; ?></option>
								<option>India</option>
								<option>Japan</option>
								<option>Pakistan</option>
								<option>Uinted Kingdom</option>
								<option>Uinted States of America </option>
								<option>France</option>
								<option>Germany</option>
							</select>
						</td>
				</tr>
					<tr>
					<td style="font-weight: bold;">Gender</td>
						<td>
							<select class="form-control" name="u_gender">
								<option><?php echo $user_gender; ?></option>
								<option>Male</option>
								<option>Female</option>
								<option>Others</option>
							</select>
						</td>
				</tr>
				<tr>
					<td style="font-weight: bold;">Birthdate
						<td>
							<input class="form-control" type="date" name="u_birthday" required="required" value="<?php echo $user_birthday; ?>">
						</td>
					</td>
				</tr>

				<!-- Recover Password option -->
				<tr>
					<td style="font-weight: bold;">Forgotten Password</td>
					<td><button type="button" class="btn btn-default" data-toggle="modal" data-target="#mymodal">Turn On</button>

						<div id="mymodal" class="modal fade" role="dialog">
							<div class="modal-dialog">
								<div class="modal-content">
									<div class="modal-header">
										<button type="button" class="close" data-dismiss="modal">&times;</button>
										<h4 class="modal-title">Modal Header</h4>
									</div>
									<div class="modal-body">
										<form action="recovery.php?id=<?php echo $user_id; ?>" method="post" id="f">
											<strong>What is Your School Best Friend Name?</strong>
											<textarea class="form-control" cols="83" rows="4" name="content" placeholder="Someone"></textarea><br>
											<input class="btn btn-default" type="submit" name="sub" value="submit" style="width: 100px;"><br><br>
											<pre>Answer this above question we will ask this question if you forgot your <br>password.</pre>
											<br><br>
										</form>
										<?php

											if(isset($_POST['sub']))
											{
												$bfn = htmlentities($_POST['content']);

												if($bfn =='')
												{
													echo"<script>alert('Please Enter Something')</script>";
													echo "<script>window.open('edit_profile.php?u_id=<?php echo $user_id?>','_self')</script>";
													exit();
												}
												else
												{
													$update = "update users set recovery_account='$bfn' where user_id= '$user_id'";

													$run_query = mysqli_query($con, $update);

													if($run_query)
													{
														echo"<script>alert('Updated..')</script>";
														echo "<script>window.open('edit_profile.php?u_id=$user_id','_self')</script>";
													}
													else
													{
														echo"<script>alert('Error while Upadting Information..')</script>";
														echo "<script>window.open('edit_profile.php?u_id=$user_id','_self')</script>";
													}
												}
											}
										?>
									</div>
									<div class="modal-footer">
										<button type="submit" class="btn btn-default" data-dismiss="modal">Close</button>
									</div>
								</div>
							</div>
						</div> 
					</td>
				</tr>

				<tr align="center">
					<td colspan="6">
						<input type="submit" name="update" class="btn btn-info" style="width: 250px;" value="Update">
					</td>
				</tr>
			</table>
		</form>
	</div>
	<div class="col-sm-2">	
	</div>
</div>
</body>
</html>

<?php

if(isset($_POST['update']))
{
	$f_name = htmlentities($_POST['f_name']);
	$l_name = htmlentities($_POST['l_name']);
	$u_name = htmlentities($_POST['u_name']);
	$describe_user = htmlentities($_POST['describe_user']);
	$Relationship_status = htmlentities($_POST['Relationship']);
	$u_password = htmlentities($_POST['u_pass']);
	$u_email = htmlentities($_POST['u_email']);
	$u_country = htmlentities($_POST['u_country']);
	$u_gender = htmlentities($_POST['u_gender']);
	$u_birthday = htmlentities($_POST['u_birthday']);

	$update = "update users set f_name='$f_name', l_name='$l_name' , user_name='$u_name', 
	describe_user='$describe_user',Relationship='$Relationship_status',user_password ='$u_password',user_email='$u_email', user_country='$u_country',user_gender='$u_gender',user_birthday='$u_birthday' where user_id='$user_id'";

	$run_query = mysqli_query($con, $update);

	if($run_query)
	{
		echo"<script>alert('Your Profile Updated..')</script>";
		echo "<script>window.open('edit_profile.php?u_id$user_id','_self')</script>";
	}
	else
	{
		echo"<script>alert('Your Profile Updation Failed,Please try again..')</script>";
		echo "<script>window.open('edit_profile.php?u_id$user_id','_self')</script>";
	}
}

?>
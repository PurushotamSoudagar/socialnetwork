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
	
	<title>Messages</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="./style/css/bootstrap.css">
	<script src="./style/js/jquery.js.js"></script>
	<script src="./style/js/bootstrap.js"></script>
	<link rel="stylesheet" type="text/css" href="./style/home_style2.css">
		
</head>
<style>
	#scroll_messages{
	max-height:500px;
	overflow-y:scroll;
	}
	#btn-msg{
		width: 20%;
		height:28px;
		border-radius: 5px;
		margin: 5px;
		border:none;
		color: #fff;
		float: right;
		background-color: #2ecc71;
	}
	#select_user{
		max-height: 500px;
		overflow: scroll;
	}
	#green{
		background-color: #2ecc71;
		border-color: #27ae60;
		color: white;
		width: 25%;
		padding: 10px;
		font-size: 16px;
		border-radius: 3px;
		float: left;
		margin-bottom: 5px;
	}
	#blue{
		background-color: #3498db;
		border-color: #2980b9;
		color: white;
		width: 25%;
		padding: 10px;
		font-size: 16px;
		border-radius: 3px;
		float:right;
		margin-bottom: 5px;
	}
</style>
<body>
<div class="row">
<?php 

	if(isset($_GET['u_id']))
	{

			
		global $con;
		
		$get_id = $_GET['u_id'];
		$get_user = "select * from users where user_id = '$get_id'";
		$run_user = mysqli_query($con, $get_user);
		$row_user = mysqli_fetch_array($run_user);

		$user_to_msg = $row_user['user_id'];
		$user_to_name = $row_user['user_name'];

	}
	$user = $_SESSION['user_email'];
	$get_user = "select * from users where user_email='$user'";
	$run_user = mysqli_query($con, $get_user);
	$row = mysqli_fetch_array($run_user);

	$user_from_msg = $row['user_id'];
	$user_from_name = $row['user_name'];


?>
	<div class="col-sm-3" id="select_user">
		<h3 style="text-align: center;">Friends</h3>
		<hr style="width: 100%;">
			<?php
			$frnd1 = "select * from friends where user_id='$user_from_msg' and friends='yes'";
			$frnd_run1 = mysqli_query($con, $frnd1);
			if(mysqli_num_rows($frnd_run1)<1)
			{
				echo "<h3 class='col-md-offset-4'>no Friends found</h3>";
			}
			$frnd = "select * from friends where user_id='$user_from_msg' and friends='yes'";
			$frnd_run = mysqli_query($con, $frnd);
			while($row_frnd = mysqli_fetch_array($frnd_run))
			{
				
				if($row_frnd<1)
				{
					
				}
				else
				{
				$frnd_user = $row_frnd['friend_id'];
				$user = "select * from users where user_id = '$frnd_user' ";

				$run_user = mysqli_query($con, $user);

				while($row_user = mysqli_fetch_array($run_user))
				{
					$user_id = $row_user['user_id'];
					$user_name = $row_user['user_name'];
					$first_name = $row_user['f_name'];
					$last_name = $row_user['l_name'];
					$user_image = $row_user['user_image'];

					?>
						<div class="container-fluid">
							<a href="messages.php?u_id=<?php echo $user_id; ?>" style="text-decoration: none; cursor: pointer;color: #3897F0;">
								<img class="img-circle" src="users/<?php echo $user_image;?>" width="90px;" height="80px;" title="<?php echo $user_name; ?>"><strong>&nbsp <?php echo $first_name; echo " "; echo $last_name; ?></strong><hr style="width: 100%"><br>
							</a>
						</div>

					<?php

				}
			}
		}
		?>
	</div>
	<div class="col-sm-6">

		<div class="load_msg" id="scroll_messages" style="background-color: #d6ffe8;">
			<?php
				$sel_msg = "select * from user_messages where (user_to ='$user_to_msg' 
				AND user_from = '$user_from_msg') OR (user_from = '$user_to_msg' AND user_to = '$user_from_msg') ORDER by 1 ASC";

				$run_msg = mysqli_query($con, $sel_msg);

				while($row_msg = mysqli_fetch_array($run_msg))
				{
					$user_to = $row_msg['user_to'];
					$user_from = $row_msg['user_from'];
					$msg_body = $row_msg['msg_body'];
					$msg_date = $row_msg['date'];
					$msg_date_only = new DateTime($msg_date);
					?>
					<div id="loaded_msg" >
						<?php
								if($user_to == $user_to_msg AND $user_from = $user_from_msg) 
								{
									?>
									<div><strong><small style="float: right; padding-right: 6px;margin-right:5px;" ><?php echo $msg_date_only->format('d-m-y'); ?></small></strong></div><br>
										<div class="message" id="blue" data-toggle="tooltip" title="<?php echo $msg_date; ?>" style="margin-right:5px;">
											<?php echo $msg_body; ?><br>
											<small style="float: left;"><?php echo $msg_date ?></small>
										</div><br><br><br>
										
									<?php
								}
								elseif($user_from == $user_to_msg AND $user_to == $user_from_msg)
								{
									?>
										<div><strong><small style="float: left;margin-left: 5px;""><?php echo $msg_date_only->format('d-m-y'); ?></small></strong></div><br>
										<div class="message" id="green"  data-toggle="tooltip" title="<?php echo $msg_date; ?>" style="margin-left: 5px;">
											<?php echo $msg_body; ?><br>
											<small style="float: right;"><?php echo $msg_date ?></small>
										</div><br><br><br>
										
									<?php
								}
							
								?>	
								</p>
				
					</div>
				<?php
				 }	
				?>
		</div>

		<?php 
		$user = $_SESSION['user_email'];
		$get_user = "select * from users where user_email='$user'";
		$run_user = mysqli_query($con, $get_user);
		$row = mysqli_fetch_array($run_user);
		$user_id = $row['user_id'];

		if(isset($_GET['u_id']))
		{
			$u_id = $_GET['u_id'];
			if($u_id == $user_id)
				{
					?>
						<form>
							<center><h3>Select Someone to start conversation</h3></center>
							<textarea disabled class="form-control" placeholder="Enter Your Message"></textarea>
							<input type="submit" class="btn btn-default" disabled value="Send">
						</form><br><br>
					<?php
				}
				else
				{
					?>
						<form action="" method="post">
							<textarea class="form-control" placeholder="Enter Your Message" name="msg_box" id="message_textarea"></textarea>
							<input type="submit" name="send_msg" id="btn-msg"  value="Send">
						</form><br><br>
					<?php
				}
		}
		?>

		<?php
			if(isset($_POST['send_msg']))
			{
				$msg = htmlentities($_POST['msg_box']);

				if($msg == "")
				{
					echo "<script>alert('You cannot send Empty message!')</script>";
				}
				elseif(strlen($msg) > 37) 
				{
					echo "<script>alert('Message is to Long use only 37 characters!')</script>";
				}
				else
				{
					$insert = "insert into user_messages(user_to,user_from,msg_body,date,msg_seen) values ('$user_to_msg','$user_from_msg','$msg',NOW(),'no')";

					$run_insert = mysqli_query($con, $insert);
					echo "<script>window.open('messages.php?u_id=$get_id','_self')</script>";
					
				}
			}
		?>
	</div>
	<div class="col-sm-3">
		<?php
		if(isset($_GET['u_id']))
			{
			global $con;
			$get_id = $_GET['u_id'];
			$get_user = "select * from users where user_id = '$get_id'";
			$run_user = mysqli_query($con, $get_user);
			$row = mysqli_fetch_array($run_user);

			$user_id = $row['user_id'];
			$user_name = $row['user_name'];
			$image = $row['user_image'];
			$f_name = $row['f_name'];
			$l_name = $row['l_name'];
			$describe_user = $row['describe_user'];
			$country = $row['user_country'];
			$gender = $row['user_gender'];
			$register_date = $row['user_reg_date'];
		
			
			$user = $_SESSION['user_email'];
			$get_user = "select * from users where user_email='$user'";
			$run_user = mysqli_query($con, $get_user);
			$row = mysqli_fetch_array($run_user);
			$user_id = $row['user_id'];

		}
		if($get_id == $user_id)
		{

		}
		else
		{
			?>
			<div class="row">
				<div class="col-sm-1">
					</div>
					<center>
						<div style="background-color: #e6e6e6;" class="col-sm-11">
							<h2>Information about</h2>
							<img src="users/<?php echo $image; ?>" width="150" height="150" class="img-circle"><br><br>
							<ul class="list_group" style="margin-right: 28px;">
								<li class="list-group-item" title="Username"><strong><?php echo $f_name; echo" "; echo $l_name; ?></strong>
								</li>
								<li class="list-group-item" title="Userstatus"><strong><?php echo $describe_user; ?></strong>
								</li>
								<li class="list-group-item" title="Gender"><?php echo $gender; ?>
								</li>
								<li class="list-group-item" title="country"><?php echo $country;?>
								</li>
								<li class="list-group-item" title="User Registration Date"><?php echo $register_date; ?>
								</li>
							</ul>
						</div>
					<center>
						<div class="col-sm-1">
						</div>
			</div>
			<?php
		}
		?>
	</div>
</div>
<script>
	var div = document.getElementById("scroll_messages");
	div.scrollTop = div.scrollHeight;
</script>

</body>
</html>
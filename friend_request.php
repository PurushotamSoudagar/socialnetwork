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
	
	<title>Friend Requests</title>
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
		width: 70%;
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
</style>
<body style="background-image: radial-gradient(#ecf115, #ff068a);">
	<div class="row">
		<div class="col-sm-12" class="well">
			<center><h2>Friend Requests</h2></center><br><br>
			<div class="row">
				<div class="col-sm-4">
				</div>
				</div>
			</div><br><br>
			<?php  
				follow_req();
				
			?>
			<div class="col-sm-2">
			</div>
			<div class="col-sm-4">
				<?php
				$get_id = $_GET['u_id'];
				$req_recv = "select * from friends where user_id='$get_id'";
				$run_req = mysqli_query($con, $req_recv);
				$row = mysqli_fetch_array($run_req);
				if($row < 1)
				{
					
				}
				else
				{	
						$user = $_SESSION['user_email'];
						$get_user = "select * from users where user_email='$user'";
						$run_user = mysqli_query($con, $get_user);
						$row = mysqli_fetch_array($run_user);

						$user_to_send = $row['user_id'];
						$u_id = $_GET['u_id'];
						//echo $user_to_send;
						//echo $u_id;

						$get_user ="select * from friends where user_id = '$user_to_send'"; 
						$run = mysqli_query($con , $get_user);
						

					while($row = mysqli_fetch_array($run))
					{
						$responce= $row['request_recived'];
						$friends = $row['friends'];
						if($responce == 'yes')
						{

							$user_from_id = $row['friend_id'];

							$query = "select * from users where user_id ='$user_from_id' ";
							$run_query = mysqli_query($con, $query);
							$row = mysqli_fetch_array($run_query);

							if($row > 0)
							{

							$user_from_fname = $row['f_name'];
							$user_from_lname = $row['l_name'];
							$user_from_uname = $row['user_name'];
							$user_from_image = $row['user_image'];

						?>
							<div class="row">
								<div class="col-sm-2">
								</div>
							<div class="col-sm-12" class="main-content">
								<div class="row" class="header">
									<div class="col-sm-6">
										<a href="user_profile.php?u_id=<?php echo $user_from_id; ?>">
										<img src="users/<?php echo $user_from_image; ?>" width='150px', height='140px;' title= '<?php echo $user_from_uname; ?>' style='float: left; margin: 0.5px;padding-left: -23px;'/>
										</a>
									</div>
									<div class="col-sm-6" >
										<a style="text-decoration: none;cursor: pointer;color: #3897f0;" href="user_profile.php?u_id=<?php echo $user_from_id ?>">
											<strong><h2><?php echo  $user_from_fname ; echo " ";echo $user_from_lname ;?></h2></strong>
										</a>
									<form action="friends.php?u_id=<?php echo $user_from_id ?>" method="post">
									<a><button id="accept_btn" name="accept" class="btn btn-primary">Accept</button></a>
									<a><button id="decline_btn" name="decline" class="btn btn-danger">Decline</button></a>
									</form>
									</div>
									<div class="col-sm-3">
									</div>
								</div>
							</div>
						<div class="col-sm-4">
						</div>
						</div><br><br>


					
						<?php
				}
				
			}

				}
			}
		
				?>
			</div>
		</div>
	</div>
</body>
</html>



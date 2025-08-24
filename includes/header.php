<?php
include("includes/connection.php");
include("functions/functions.php");
?>
<head><link  href="style/fontawesome/css/all.css">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
	.bt:focus
	{
		border:none;
		outline: none;
		background:none;
	}

</style>
</head>
<nav class="navbar navbar-default" style="background-color: #304057;border-color: #e7e7e7;">
	<div class="container-fluid">
		<div class="navbar-header">
			<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1"  aria-expanded="false"   >
			<span class="sr-only">Toggle Navigation</span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
			</button>
			<img src="./images/header_logo1.png" style="height: 140px; width: 180px;margin-top: -50px;margin-left:-20px; ">
		</div>
		<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
			<ul class="nav navbar-nav">
				<?php
					$user = $_SESSION['user_email'];
					$get_user = "select * from users where user_email='$user'";
					$run_user = mysqli_query($con,$get_user);
					$row = mysqli_fetch_array($run_user);
					$user_id = $row['user_id'];
					$user_name = $row['user_name'];
					$first_name = $row['f_name'];
					$last_name = $row['l_name'];
					$user_pass = $row['user_password'];
					$user_email = $row['user_email'];
					$user_country = $row['user_country'];
					$user_gender = $row['user_gender'];
					$user_birthday = $row['user_birthday'];
					$describe_user = $row['describe_user'];
					$Relationship_status = $row['Relationship'];
					$user_image = $row['user_image'];
					$user_cover = $row['user_cover'];
					$recovery_account = $row['recovery_account'];
					$register_date = $row['user_reg_date'];

					$user_posts = "select * from posts where user_id='$user_id'";
					$run_posts = mysqli_query($con,$user_posts);
					$posts = mysqli_num_rows($run_posts);

					$user_req = "select * from friends where user_id='$user_id' and request_recived='yes'";
					$run_req = mysqli_query($con,$user_req);
					$req = mysqli_num_rows($run_req);
					if($req >= 1)
					{
						$req1 = mysqli_num_rows($run_req);
					}
					else
					{
						$req1 ='';
					}
				?>
				<li><a href='home.php?u_id=<?php echo $user_id; ?>'style="color:#fff;">Home<i style="padding-left: 5px;color: #2196F3;" class="fas fa-home "></i></a></li>
				<li><a href='members.php'style="color:#fff;">Find people<i style="padding-left: 5px;color: #2196F3;" class="fas fa-users "></i></a></li>
				<li><a href="friend_request.php?u_id=<?php echo $user_id; ?>"style="color:#fff;">Friend Requests<i style="padding-left: 5px;color:#2196F3;" class="fas fa-bell"style="color:#fff;"></i><span style='background-color:red; margin-bottom: 10px;margin-left: 2px;' class ='badge badge-secondary'><?php echo $req1; ?></span></a></li>
				<li><a href='messages.php?u_id=<?php echo "$user_id"; ?>'style="color:#fff;">Messages<i style="padding-left: 5px;color:#2196F3;" class="fas fa-envelope "></i></a></li>

				
			</ul>
			<ul class="nav navbar-nav navbar-right">
				<li><button type="button" class="bt" onclick="redirect(<?php echo "$user_id";?>)" style="border:none; background:none;"><img src="users/<?php echo $user_image?>" style='width: 55px;height: 55px;' class="img-circle"></button></li>


				<li><a href='profile.php?u_id=<?php echo "$user_id"; ?>'style="font-size: 20px;"><strong style="color: #fff;"><?php echo " $first_name "; ?></strong></a></li>
				
				<?php
					echo "
						<li class='dropdown'>
							<a style='color:#fff;' href='#' class='dropdown-toggle' data-toggle='dropdown' role='button' aria-haspopup='true' aria-expanded='false'<span><i class='fas fa-cog fas fa-spin'></i></span></a>

							<ul class='dropdown-menu' style='background-color: #304057;border-color: #e7e7e7;'> 
								<li>
									<a href ='my_post.php?u_id=$user_id' style='color:white;'>My Posts <span style='background-color:red;' class ='badge badge-secondary'>$posts</span></a>
								</li>
								<li><a href='show_friends.php?u_id=$user_id' style='color:white;'>Friends<i style='padding-left:6px;color:#FEE715FF;' class='fas fa-user-friends'></i></a>
								</li>
								<li>
									<a href='edit_profile.php?u_id=$user_id' style='color:white;'>Edit Account<i style='padding-left:6px;color:#25D366;' class='fas fa-edit'></i></a>
								</li>
								<li role='separator' class='divider'></li>
								<li>
									<a href ='logout.php' style='color:white;'>Logout</a>	
								</li>
							</ul>
						</li>

					";
				?>

				<li class="dropdown">
					<form class="navbar-form navbar-left" method="get" action="results.php">
						<div class="form-group">
							<input type="text" name="user_query" class="form-control" placeholder="Search posts">
						</div>
						<button type="submit" class="btn btn-info" name="search">Search <span class="fas fa-search" style="padding-left: 1px;"></span></button>
					</form>
				</li>
			</ul>
		</div>
	</div>
</nav>
<script>
function redirect(id)
{
	window.open("profile.php?u_id="+id,"_self");
}
</script>
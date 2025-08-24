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
	<?php
		$user = $_SESSION['user_email'];
		$get_user = "select * from users where user_email='$user'";
		$run_user = mysqli_query($con,$get_user);
		$row = mysqli_fetch_array($run_user);
		$user_name = $row['user_name'];
		?>
	<title><?php echo "$user_name"; ?></title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="./style/css/bootstrap.css">
	<script src="./style/js/jquery.js.js"></script>
	<script src="./style/js/bootstrap.js"></script>
	<link rel="stylesheet" type="text/css" href="./style/home_style2.css">
	
	<style>
		#cover-img{
			height: 400px;
			width:100%;
		}
		#profile-img{
			position: absolute;
			top: 160px;
			left: 40px;
		}
		#update_profile{
			position: relative;
			top: -33px;
			cursor: pointer;
			left: 93px;
			border-radius: 4px;
			background-color: rgba(0,0,0,0.3);
			transform: translate(-50%,-50%);
		}
		#button_profile{
			position: absolute;
			top: 82%;
			left: 50%;
			cursor: pointer;
			transform: translate(-50%,-50%);
		}
		#own_posts{
			border: 5px solid #e6e6e6;
			padding: 40px 50px;
			background-color: white;
		}
		#post-img{
			height: 300px;
			width: 100%;
		}
	</style>		
</head>
<body style="background-image: radial-gradient(#d42e2e, #ff2cc8,green);">
	<div class="row">
		<div class="col-sm-2">
		</div>
		<div class="col-sm-8">		
			<?php
			echo"
				<div>
					<div><img id='cover-img' class='img-rounded' src='cover/$user_cover' alt='cover'></div>
					<form action='profile.php?u_id=$user_id' method='post' enctype='multipart/form-data'>

					<ul class='nav pull-left' style='position:absolute;top:10px;left:40px;'>
						<li class='dropdown'>
						<button class='dropdown-toggle btn btn-default' data-toggle='dropdown'>Change Cover</button>
						<div class='dropdown-menu'>
							<center>
							<p> Click <strong>Select Cover </strong> and then click the <br> <strong>Update Cover</strong>
							</p>
							<label class='btn btn-info'>Select Cover 
							<input type='file' name='u_cover' size='60'/>
							</label><br><br>
							<button name='submit' class='btn btn-info'>Update Cover</button>
							</center>
						</div>
						</li>
					</ul>

					</form>
				</div>
				<div id='profile-img'>
					<img src='users/$user_image' alt='profile' class='img-circle' width='185px' height='185px'>
					<form action='profile.php?u_id=$user_id' method='post' enctype='multipart/form-data'>
						<label id='update_profile'>Select Profile
						<input type='file' name='u_image' size='60'/>
						</label><br><br>
						<button id='button_profile' name='update' class='btn btn-info'>Update Profile</button>
					</form>
				</div><br>
				";
			?>
			<?php
				if(isset($_POST['submit']))
				{
					$u_cover = $_FILES['u_cover']['name'];
					$image_tmp = $_FILES['u_cover']['tmp_name'];
					$random_number = rand(1,100);

					if($u_cover=="")
					{
						echo"<script>alert('Please Select Cover Image')</script>";
						echo "<script>window.open('profile.php?u_id=$user_id', '_self')</script>";
						exit();
					}
					else
					{
						move_uploaded_file($image_tmp,"cover/$u_cover.$random_number");
						$update = "update users set user_cover='$u_cover.$random_number' where user_id='$user_id'";

						$run = mysqli_query($con,$update);
						if($run)
						{
							echo"<script>alert('Your Cover Updated')</script>";
							echo "<script>window.open('profile.php?u_id=$user_id', '_self')</script>";
						}
					}
				}


			?>
		</div>
		<?php 
			if(isset($_POST['update']))
				{
					$u_image = $_FILES['u_image']['name'];
					$image_tmp = $_FILES['u_image']['tmp_name'];
					$random_number = rand(1,100);

					if($u_image=="")
					{
						echo"<script>alert('Please Select Profile Image')</script>";
						echo "<script>window.open('profile.php?u_id=$user_id', '_self')</script>";
						exit();
					}
					else
					{
						move_uploaded_file($image_tmp,"users/$u_image.$random_number");
						$update = "update users set user_image='$u_image.$random_number' where user_id='$user_id'";

						$run = mysqli_query($con,$update);
						if($run)
						{
							echo"<script>alert('Your Profile Updated')</script>";
							echo "<script>window.open('profile.php?u_id=$user_id', '_self')</script>";
						}
					}
				}	
		?>
		<div class="col-sm-2">
		</div>
	</div>
	<div class="row" ">
		<div class="col-sm-2">
		</div>
		<div class="col-sm-2" style="background-color: #e6e6e6;text-align: center;left: 0.8%;border-radius: 5px;">
			<?php
				echo"  
					<center><h2><strong>About</strong></h2></center>
					<center><h4><strong>$first_name $last_name</strong></h4></center>
					<p><strong><i style='color:grey;'>$describe_user</i></strong></p><br>
					<p><strong>Relationship Status: </strong>$Relationship_status</p><br>
					<p><strong>Lives in: </strong>$user_country</p><br>
					<p><strong>Joined on: </strong>$register_date</p><br>
					<p><strong>Gender: </strong>$user_gender</p><br>
					<p><strong>Date of Birth: </strong>$user_birthday</p><br>
				";
			?>
		</div>
		<div class="col-sm-6" >
			<!-- Display user posts -->
		<?php
			global $con;
		
			if(isset($_GET['u_id']))
			{
				$u_id = $_GET['u_id'];
			}

			$get_posts = "select * from posts where user_id='$u_id' ORDER by 1 DESC LIMIT  5";

			$run_post = mysqli_query($con, $get_posts);

			while($row_posts = mysqli_fetch_array($run_post))
			{
				$post_id = $row_posts['post_id'];
				$user_id = $row_posts['user_id'];
				$content = $row_posts['post_content'];
				$upload_image = $row_posts['upload_image'];
				$post_date = $row_posts['post_date'];

				$user = "select * from users where user_id='$user_id' AND posts='yes' ";
				$run_user = mysqli_query($con,$user);
				$row_user = mysqli_fetch_array($run_user);

				$user_name = $row_user['user_name'];
				$user_image = $row_user['user_image'];

				//now displaying posts from database
			if($content =='' && strlen($upload_image) >= 1)
				{
					?>
							<div id='own_posts'>
								<div class="row">
									<div class="col-sm-2">
										<p><img src="users/<?php echo $user_image ?>" class="img-circle" width="100px" height="100px"></p>
									</div>
									<div class="col-sm-6">
										<h3><a href="user_profile.php?u_id=<?php echo $user_id; ?>" style="text-decoration: none;margin-left: 15px;  cursor: pointer; color: #3897F0;"><?php echo $user_name; ?></a></h3>

										<h4><small style="color: black;margin-left: 15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
									</div>
									<div class="col-sm-4">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<img id="posts_img" src="imagepost/<?php echo $upload_image ?>" style="height: 350px; width: 100%;">
									</div>
								</div><br>
								<a href="single.php?post_id=<?php echo $post_id ?>" style="float: right;"><button class="btn btn-success">View</button></a>
								<a href="functions/delete_post.php?<?php echo $post_id ?>" style="float: right;padding-right: 2px;"><button class="btn btn-danger">Delete</button></a>
							</div><br><br>
							<div class="col-sm-3">
							</div><br><br>
					<?php
				}
				elseif (strlen($content) >= 1 && strlen($upload_image) >=1) 
				{
					?>
						<div id='own_posts'>
								<div class="row">
									<div class="col-sm-2">
										<p><img src="users/<?php echo $user_image ?>" class="img-circle" width="100px" height="100px"></p>
									</div>
									<div class="col-sm-6">
										<h3><a href="user_profile.php?u_id=<?php echo $user_id; ?>" style="text-decoration: none;margin-left: 15px; cursor: pointer; color: #3897F0;"><?php echo $user_name; ?></a></h3>

										<h4><small style="color: black; margin-left: 15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
									</div>
									<div class="col-sm-4">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<h4><p><?php echo $content; ?></p></h4>
										<img id="posts_img" src="imagepost/<?php echo $upload_image ?>" style="height: 350px; width: 100%;">
									</div>
								</div><br>
								<a href="single.php?post_id=<?php echo $post_id ?>" style="float: right;"><button class="btn btn-success">View</button></a>
								<a href="functions/delete_post.php?post_id=<?php echo $post_id ?>" style="float: right;padding-right: 2px;"><button class="btn btn-danger">Delete</button></a>
							</div><br><br>
							<div class="col-sm-3">
							</div><br><br>
						
					<?php
				}
				else
				{
					?>
							<div id='own_posts'>
								<div class="row">
									<div class="col-sm-2">
										<p><img src="users/<?php echo $user_image ?>" class="img-circle" width="100px" height="100px"></p>
									</div>
									<div class="col-sm-6">
										<h3><a href="user_profile.php?u_id=<?php echo $user_id; ?>" style="text-decoration: none;margin-left: 15px; cursor: pointer; color: #3897F0;"><?php echo $user_name; ?></a></h3>

										<h4><small style="color: black;margin-left: 15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
									</div>
									<div class="col-sm-4">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-2">
									</div>
									<div class="col-sm-6">
										<h3><p><?php echo $content; ?></p></h3>
									</div>
									<div class="col-sm-4">
									</div>
								</div><br>
							
						<?php
					global $con;

					if(isset($_GET['u_id']))
					{
						 $u_id = $_GET['u_id'];
						global $u_id; 
					}
					$get_posts = "select user_email from users where user_id='$u_id'";
					$run_user = mysqli_query($con, $get_posts);
					$row = mysqli_fetch_array($run_user);

					$user_email = $row['user_email'];

					$user = $_SESSION['user_email'];
					$get_user = "select * from users where user_email='$user'";
					$run_user = mysqli_query($con, $get_user);
					$row = mysqli_fetch_array($run_user);

					$user_id = $row['user_id'];
					$u_email = $row['user_email'];

					if($u_email != $user_email)
					{
						echo"<script>winsow.open('profile.php?u_id=$user_id', '_self')</script>";
					}
					else
					{

						?>
						<a href="single.php?post_id=<?php echo $post_id ?>" style="float: right; top: 30px;"><button class="btn btn-success">View</button></a>
						<a href="edit_post.php?post_id=<?php echo $post_id ?>" style="float: right;padding-left: 1px;padding-right: 1px;"><button class="btn btn-info">Edit</button></a>
						<a href="functions/delete_post.php?post_id=<?php echo $post_id ?>" style="float: right;"><button class="btn btn-danger">Delete</button></a>
					</div><br><br>

						<?php
					}
				}
				include("functions/delete_post.php");
			}
		?>
		</div>
		<div class="col-sm-2">
		</div>
	</div>
</body>
</html>
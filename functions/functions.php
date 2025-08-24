
<head>
<link rel="stylesheet" type="text/css" href="style/fontawesome/css/all.css">
</head>
<?php
$con = mysqli_connect("localhost","root","","social_network") or die("Connection was not established");

// function for inserting post



function insertPosts()
{
	if(isset($_POST['sub']))
	{
		global  $con;
		global $user_id;

		$content = htmlentities($_POST['content']);
		$upload_image = $_FILES['upload_image']['name'];
		$image_tmp = $_FILES['upload_image']['tmp_name'];
		$random_number = rand(1,100);

		if(strlen($content) > 250)
		{
			echo"<script>alert('Please Use 250 or less than 250 words!')</script>";
			echo "<script>window.open('home.php?u_id=$user_id', '_self')</script>";
		}
		else
		{
			if(strlen($upload_image) >= 1 && strlen($content) >= 1)
			{
				move_uploaded_file($image_tmp, "imagepost/$upload_image.$random_number");

				$insert = "insert into posts (user_id, post_content, upload_image,post_date) values ('$user_id','$content','$upload_image.$random_number',NOW())";

				$run = mysqli_query($con, $insert);

				if($run)
				{
					echo"<script>alert('Your Posts Updated Moment ago!')</script>";
					echo "<script>window.open('home.php?u_id=$user_id', '_self')</script>";

					$update = "update users set posts='yes'where user_id='$user_id'";
					$run_update = mysqli_query($con, $update);
				}
				exit();
			}
			else
			{
				if($upload_image=='' && $content == '')
				{
					echo"<script>alert('Error Occured while uploading!')</script>";
					echo "<script>window.open('home.php?u_id=$user_id', '_self')</script>";
				}
				else
				{
					if($content=='' && strlen($upload_image) >= 1)
					{
						move_uploaded_file($image_tmp, "imagepost/$upload_image.$random_number");

						$insert = "insert into posts (user_id, upload_image,post_date) values ('$user_id','$upload_image.$random_number',NOW())";

						$run = mysqli_query($con, $insert);

						if($run)
						{
							echo"<script>alert('Your Posts Updated Moment ago!')</script>";
							echo "<script>window.open('home.php?u_id=$user_id', '_self')</script>";

							$update = "update users set posts='yes'where user_id='$user_id'";
							$run_update = mysqli_query($con, $update);
						}
						exit();
					}
					else
					{
						$insert = "insert into posts (user_id, post_content,post_date) values ('$user_id','$content',NOW())";

						$run = mysqli_query($con, $insert);

						if($run)
						{
							echo"<script>alert('Your Posts Updated Moment ago!')</script>";
							echo "<script>window.open('home.php?u_id=$user_id', '_self')</script>";

							$update = "update users set posts='yes'where user_id='$user_id'";
							$run_update = mysqli_query($con, $update);
						}
					}
				}
			}
		}	
	}
}			

function get_posts()
{
	global $con;
	$per_page = 4;
	if(isset($_GET['page']))
	{
		$page = $_GET['page'];
	}
	else
	{
		$page = 1;
	}


	$start_form = ($page-1) * $per_page;
	$user = $_SESSION['user_email'];
	$get_user = "select * from users where user_email='$user'";
	$run_user = mysqli_query($con, $get_user);
	$row = mysqli_fetch_array($run_user);
	if($row < 1)
	{

	}
	else
	{

	$loged_in_user = $row['user_id'];

	$get_friend = "select * from friends where user_id='$loged_in_user' and friends = 'yes' ";
	$run_friend = mysqli_query($con, $get_friend);
	$row = mysqli_fetch_array($run_friend);
	if($row < 1)
		{
			$get_posts = "select * from posts where user_id='$loged_in_user' ORDER  by 1 DESC LIMIT $start_form, $per_page";

			$run_post = mysqli_query($con, $get_posts);

			while($row_posts = mysqli_fetch_array($run_post))
				if($row_posts < 1)
				{
					?>
					<h3 style="text-align: center;">NO Posts to show</h3>
					<?php
				}
				else{

				$post_id = $row_posts['post_id'];
				$user_id = $row_posts['user_id'];
				$content = substr($row_posts['post_content'], 0,40);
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
						<div class="row">
							<div class='col-sm-3'>
							</div>
							<div id='posts' class="col-sm-6" style="background-color: white;">
								<div class="row">
									<div class="col-sm-2">
										<p><img src="users/<?php echo $user_image; ?>" class="img-circle" width="100px" height="100px"></p>
									</div>
									<div class="col-sm-6">
										<h3><a href="user_profile.php?u_id= <?php echo $user_id;?>" style="text-decoration: none;margin-left:15px; cursor: pointer;   color:#3897F0;"><?php echo $user_name; ?></a></h3>

										<h4><small style="color: black;margin-left:15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
									</div>
									<div class="col-sm-4">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<img id="posts-img" src="imagepost/<?php echo $upload_image ?>" style="height: 350px;">
									</div>
								</div><br>

								<a href="show_likes.php?u_id=<?php echo $post_id;?>" style=" float:left;font-size:20px; padding-top: 9px;text-decoration: none;">Likes</a>

							<?php like_dislike($post_id); ?>
								
								<a href="single.php?post_id=<?php echo $post_id; ?>" style=""><button name="like" class="btn btn-default" style="border: none;"><i style="font-size:28px;color: grey; " class="far fa-comment"></i></button></a><br>
							</div>
							<div class="col-sm-3">
							</div>
						</div><br><br>

					<?php
				}
				elseif (strlen($content) >= 1 && strlen($upload_image) >=1) 
				{
					?>
						<div class="row">
							<div class='col-sm-3'>
							</div>
							<div id='posts' class="col-sm-6" style="background-color: white;">
								<div class="row">
									<div class="col-sm-2">
										<p><img src="users/<?php echo $user_image; ?>" class="img-circle" width="100px" height="100px"></p>
									</div>
									<div class="col-sm-6">
										<h3><a href="user_profile.php?u_id=<?php echo $user_id; ?>" style="text-decoration:none;margin-left:15px; cursor: pointer; color: #3897F0;"><?php echo $user_name; ?></a></h3>

										<h4><small style="color: black;margin-left:15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
									</div>
									<div class="col-sm-4">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<p style="font-size: 20px"><?php echo $content; ?></p>
										<img src="imagepost/<?php echo $upload_image ?>"  id="posts-img" style="height: 350px;">
									</div>
								</div><br>
								<a href="show_likes.php?u_id=<?php echo $post_id;?>" style=" float:left;font-size:20px; padding-top: 9px;text-decoration: none;">Likes</a>

							<?php like_dislike($post_id); ?>
								<a href="single.php?post_id=<?php echo $post_id; ?>" style=""><button class="btn btn-default" style="border: none;"><i style="font-size:28px;color: grey; " class="far fa-comment"></i></button></a><br>
							</div>
							<div class="col-sm-3">
							</div>
						</div><br><br>
					<?php
				}
				else
				{
					?>
						<div class="row">
							<div class='col-sm-3'>
							</div>
							<div id='posts' class="col-sm-6" style="background-color: white;">
								<div class="row">
									<div class="col-sm-2" >
										<p><img src="users/<?php echo $user_image; ?>" class="img-circle" width="100px" height="100px"></p>
									</div>
									<div class="col-sm-6">
										<h3><a href="user_profile.php?u_id=<?php echo $user_id; ?>" style="text-decoration: none;margin-left:15px; cursor: pointer; color: #3897F0;"><?php echo $user_name; ?></a></h3>

										<h4><small style="color: black;margin-left:15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
									</div>
									<div class="col-sm-4">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<h3><p><?php echo $content; ?></p></h3>
									</div>
								</div><br>
								<a href="show_likes.php?u_id=<?php echo $post_id;?>" style=" float:left;font-size:20px; padding-top: 9px;text-decoration: none;">Likes</a>

							<?php like_dislike($post_id); ?>
								
								<a href="single.php?post_id=<?php echo $post_id ?>" style=""><button id="cmt-btn" name="cmt"  class="btn btn-default" style="border: none;"><i style="font-size:28px;color: grey; " class="far fa-comment"></i></button></a><br>
							</div>
							<div class="col-sm-3">
							</div>
						</div><br><br>

					<?php
				}
			
		}

}
	
		
		else
		{

			

				$user_friend = $row['friend_id'];
				$get_posts = "select * from posts where user_id='$loged_in_user' or  user_id='$user_friend'    ORDER  by 1 DESC LIMIT $start_form, $per_page";

				$run_post = mysqli_query($con, $get_posts);

			while($row_posts = mysqli_fetch_array($run_post))
				if($row_posts < 1)
				{
					?>
					<h3 style="text-align: center;">NO Posts to show</h3>
					<?php
				}
				else{


			{
				$post_id = $row_posts['post_id'];
				$user_id = $row_posts['user_id'];
				$content = substr($row_posts['post_content'], 0,40);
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
						<div class="row">
							<div class='col-sm-3'>
							</div>
							<div id='posts' class="col-sm-6" style="background-color: white;">
								<div class="row">
									<div class="col-sm-2">
										<p><img src="users/<?php echo $user_image; ?>" class="img-circle" width="100px" height="100px"></p>
									</div>
									<div class="col-sm-6">
										<h3><a href="user_profile.php?u_id= <?php echo $user_id;?>" style="text-decoration: none;margin-left:15px; cursor: pointer;   color: #3897F0;"><?php echo $user_name; ?></a></h3>

										<h4><small style="color: black;margin-left:15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
									</div>
									<div class="col-sm-4">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<img id="posts-img" src="imagepost/<?php echo $upload_image ?>" style="height: 350px;">
									</div>
								</div><br>
								<a href="show_likes.php?u_id=<?php echo $post_id;?>" style=" float:left;font-size:20px; padding-top: 9px;text-decoration: none;">Likes</a>

							<?php like_dislike($post_id); ?>
								
								<a href="single.php?post_id=<?php echo $post_id; ?>" style=""><button  class="btn btn-default" style="border: none;"><i style="font-size:28px;color: grey; " class="far fa-comment"></i></button></a><br>
							</div>
							<div class="col-sm-3">
							</div>
						</div><br><br>

					<?php
				}
				elseif (strlen($content) >= 1 && strlen($upload_image) >=1) 
				{
					?>
						<div class="row">
							<div class='col-sm-3'>
							</div>
							<div id='posts' class="col-sm-6" style="background-color: white;">
								<div class="row">
									<div class="col-sm-2">
										<p><img src="users/<?php echo $user_image; ?>" class="img-circle" width="100px" height="100px"></p>
									</div>
									<div class="col-sm-6">
										<h3><a href="user_profile.php?u_id=<?php echo $user_id; ?>" style="text-decoration: none;margin-left:15px; cursor: pointer; color: #3897F0;"><?php echo $user_name; ?></a></h3>

										<h4><small style="color: black;margin-left:15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
									</div>
									<div class="col-sm-4">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<p style="font-size: 20px"><?php echo $content; ?></p>
										<img src="imagepost/<?php echo $upload_image ?>"  id="posts-img" style="height: 350px;">
									</div>
								</div><br>
								<a href="show_likes.php?u_id=<?php echo $post_id;?>" style=" float:left;font-size:20px; padding-top: 9px;text-decoration: none;">Likes</a>

							<?php like_dislike($post_id); ?>
								
								<a href="single.php?post_id=<?php echo $post_id; ?>" style=""><button class="btn btn-default" style="border: none;"><i style="font-size:28px;color: grey; " class="far fa-comment"></i></button></a><br>
							</div>
							<div class="col-sm-3">
							</div>
						</div><br><br>
					<?php
				}
				else
				{
					?>
						<div class="row">
							<div class='col-sm-3'>
							</div>
							<div id='posts' class="col-sm-6" style="background-color: white;">
								<div class="row">
									<div class="col-sm-2">
										<p><img src="users/<?php echo $user_image; ?>" class="img-circle" width="100px" height="100px"></p>
									</div>
									<div class="col-sm-6">
										<h3><a href="user_profile.php?u_id=<?php echo $user_id; ?>" style="text-decoration: none;margin-left:15px; cursor: pointer; color: #3897F0;"><?php echo $user_name; ?></a></h3>

										<h4><small style="color: black;margin-left:15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
									</div>
									<div class="col-sm-4">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<h3><p><?php echo $content; ?></p></h3>
									</div>
								</div><br>
								<a href="show_likes.php?u_id=<?php echo $post_id;?>" style=" float:left;font-size:20px; padding-top: 9px;text-decoration: none;">Likes</a>

							<?php like_dislike($post_id); ?>

								<a href="single.php?post_id=<?php echo $post_id ?>" style=""><button id="like-btn" name="like"  class="btn btn-default" style="border: none;"><i style="font-size:28px;color: grey; " class="far fa-comment"></i></button></a><br>
							</div>
							<div class="col-sm-3">
							</div>
						</div><br><br>

					<?php
				}
			}
			
		}
	}

	}

	include("pagination.php");
}	

function single_post()
{
	if(isset($_GET['post_id']))
	{
		global $con;

		$get_id = $_GET['post_id'];

		$get_posts = "select * from posts where post_id='$get_id'";

		$run_posts = mysqli_query($con, $get_posts);

		$row_posts = mysqli_fetch_array($run_posts);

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

		$user_com = $_SESSION['user_email'];
		$get_com = "select * from users where user_email='$user_com'";

		$run_com = mysqli_query($con, $get_com);

		$row_com = mysqli_fetch_array($run_com);

		$user_com_id = $row_com['user_id'];
		$user_com_name = $row_com['user_name'];

		if(isset($_GET['post_id']))
		{
			$post_id = $_GET['post_id'];
		}
			$get_posts = "select post_id from users where post_id='$post_id' ";
			$run_user = mysqli_query($con,$user);

			$post_id = $_GET['post_id'];
			$post = $_GET['post_id'];
			$get_user = "select * from posts where post_id='$post'";
			$run_user = mysqli_query($con, $get_user);
			$row_user = mysqli_fetch_array($run_user);

			$p_id = $row_user['post_id'];

			if($p_id != $post_id)
			{
				echo"<script>alert('ERROR!')</script>";
				echo "<script>window.open('home.php', '_self')</script>";
			}
			else
			{
				if($content =='' && strlen($upload_image) >= 1)
				{
			?>
						<div class="row">
							<div class='col-sm-3'>
							</div>
							<div id='posts' class="col-sm-6">
								<div class="row">
									<div class="col-sm-2">
										<p><img src="users/<?php echo $user_image; ?>" class="img-circle" width="100px" height="100px"></p>
									</div>
									<div class="col-sm-6">
										<h3><a href="user_profile.php?u_id=<?php echo $user_id; ?>" style="text-decoration: none;margin-left:15px; cursor: pointer;   color: #3897F0;"><?php echo $user_name; ?></a></h3>

										<h4><small style="color: black;margin-left:15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
									</div>
									<div class="col-sm-4">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<img id="posts-img" src="imagepost/<?php echo $upload_image; ?>" style="height: 350px;">
									</div>
								</div><br>
							</div>
							<div class="col-sm-3">
							</div>
						</div><br><br>

					<?php
				}
				elseif (strlen($content) >= 1 && strlen($upload_image) >=1) 
				{
					?>
						<div class="row">
							<div class='col-sm-3'>
							</div>
							<div id='posts' class="col-sm-6">
								<div class="row">
									<div class="col-sm-2">
										<p><img src="users/<?php echo $user_image ?>" class="img-circle" width="100px" height="100px"></p>
									</div>
									<div class="col-sm-6">
										<h3><a href="user_profile.php?u_id=<?php echo $user_id;?>" style="text-decoration: none;margin-left:15px; cursor: pointer; color: #3897F0;"><?php echo $user_name; ?></a></h3>

										<h4><small style="color: black;margin-left:15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
									</div>
									<div class="col-sm-4">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<p><?php echo $content; ?></p>
										<img src="imagepost/<?php echo $upload_image ?>"  id="posts-img" style="height: 350px;">
									</div>
								</div><br>
							</div>
							<div class="col-sm-3">
							</div>
						</div><br><br>
					<?php
				}
				else
				{
					?>
						<div class="row">
							<div class='col-sm-3'>
							</div>
							<div id='posts' class="col-sm-6">
								<div class="row">
									<div class="col-sm-2">
										<p><img src="users/<?php echo $user_image ?>" class="img-circle" width="100px" height="100px"></p>
									</div>
									<div class="col-sm-6">
										<h3><a href="user_profile.php?u_id=<?php echo $user_id;?>" style="text-decoration: none;margin-left:15px;  cursor: pointer; color: #3897F0;"><?php echo $user_name; ?></a></h3>

										<h4><small style="color: black;margin-left:15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
									</div>
									<div class="col-sm-4">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<h3><p><?php echo $content; ?></p></h3>
									</div>
								</div><br>
							</div>
							<div class="col-sm-3">
							</div>
						</div><br><br>
			<?php
					}  //else condition ending

					include("comments.php");

				?>
				<div class="row">
					<div class=" col-md-6 col-md-offset-3">
						<div class="panel panel-info">
							<div class="panel-body">
								<form action="" method="post" class="form-inline">
									<textarea placeholder="Write Your comment here!" class="pb-cmnt-textarea" name="comment"></textarea>
									<button class="btn btn-info pull-right" name="reply">Comment</button>
								</form>
							</div>
						</div>
					</div>
				</div>
				<?php

				if(isset($_POST['reply']))
				{
					$comment = htmlentities($_POST['comment']);

					if($comment =="")
					{
						echo"<script>alert('Enter your Comment!')</script>";
						echo "<script>window.open('single.php?post_id=$post_id', '_self')</script>";
					}
					else
					{
						$insert = "insert into comments (post_id,user_id,comment,comment_author,date) values('$post_id','$user_id','$comment','$user_com_name',NOW())";

						$run = mysqli_query($con,$insert);

						echo"<script>alert( 'Your Comment added !')</script>";
						echo "<script>window.open('single.php?post_id=$post_id', '_self')</script>";

					}

				}

			}
	}
}


function user_posts()
{
	global $con;

	if(isset($_GET['u_id']))
	{
		$u_id = $_GET['u_id'];
	}
	$get_posts ="select * from posts where user_id='$u_id' ORDER by 1 DESC LIMIT 5";
	$run_posts = mysqli_query($con, $get_posts);

	while($row_posts = mysqli_fetch_array($run_posts))
	{
		$post_id = $row_posts['post_id'];
		$user_id = $row_posts['user_id'];
		$content = $row_posts['post_content'];
		$upload_image = $row_posts['upload_image'];
		$post_date = $row_posts['post_date'];

		$user = "select * from users where user_id='$user_id' AND posts='yes'";
		$run_user = mysqli_query($con, $user);
		$row_user = mysqli_fetch_array($run_user);

		$user_name = $row_user['user_name'];
		$user_image = $row_user['user_image'];

		if(isset($_GET['u_id']))
		{
			$u_id = $_GET['u_id'];
		}
		$getuser = "select * from users where user_id='$u_id'";
		$run_user = mysqli_query($con, $getuser);
		$row = mysqli_fetch_array($run_user);
		$user_email = $row['user_email'];

		$user = $_SESSION['user_email'];
		$get_user = "select * from users where user_email='$user'";
		$run_user = mysqli_query($con, $get_user);
		$row_u = mysqli_fetch_array($run_user);

		$user_id = $row['user_id'];
		$u_email = $row['user_email'];

		if($u_email != $user_email)
		{
			echo "<script>window.open('my_post.php?u_id=$user_id','_self')</script>";
		}
		else
		{
			if($content =='' && strlen($upload_image) >= 1)
				{
			?>
						<div class="row">
							<div class='col-sm-3'>
							</div>
							<div id='posts' class="col-sm-6" style="background-color: white;">
								<div class="row">
									<div class="col-sm-2">
										<p><img src="users/<?php echo $user_image; ?>" class="img-circle" width="100px" height="100px"></p>
									</div>
									<div class="col-sm-6">
										<h3><a href="user_profile.php?u_id=<?php echo $user_id; ?>" style="text-decoration: none;margin-left:15px; cursor: pointer;   color: #3897F0;"><?php echo $user_name; ?></a></h3>

										<h4><small style="color: black;margin-left:15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
									</div>
									<div class="col-sm-4">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<img id="posts-img" src="imagepost/<?php echo $upload_image; ?>" style="height: 350px;">

									</div>
								</div><br>
								<a href="show_likes.php?u_id=<?php echo $post_id;?>" style="float: left;font-size:20px; padding-top: 9px;text-decoration: none;font-size: 18px;color: grey">Likes</a>
							<?php like_dislike($post_id);?>
							</div>
							<div class="col-sm-3">
							</div>
						</div><br><br>

					<?php
				}
				elseif (strlen($content) >= 1 && strlen($upload_image) >=1) 
				{
					?>
						<div class="row">
							<div class='col-sm-3'>
							</div>
							<div id='posts' class="col-sm-6" style="background-color: white;">
								<div class="row">
									<div class="col-sm-2">
										<p><img src="users/<?php echo $user_image ?>" class="img-circle" width="100px" height="100px"></p>
									</div>
									<div class="col-sm-6">
										<h3><a href="user_profile.php?u_id=<?php echo $user_id;?>" style="text-decoration: none;margin-left:15px; cursor: pointer; color: #3897F0;"><?php echo $user_name; ?></a></h3>

										<h4><small style="color: black;margin-left:15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
									</div>
									<div class="col-sm-4">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<p><?php echo $content; ?></p>
										<img src="imagepost/<?php echo $upload_image ?>"  id="posts-img" style="height: 350px;">
									</div>
								</div><br>
								<a href="show_likes.php?u_id=<?php echo $post_id;?>" style="float: left;font-size:20px; padding-top: 9px;text-decoration: none;font-size: 18px;color: grey">Likes</a>
															<?php like_dislike($post_id);?>
							</div>
							<div class="col-sm-3">
							</div>
						</div><br><br>
					<?php
				}
				else
				{
					?>
						<div class="row">
							<div class='col-sm-3'>
							</div>
							<div id='posts' class="col-sm-6" style="background-color: white;">
								<div class="row">
									<div class="col-sm-2">
										<p><img src="users/<?php echo $user_image ?>" class="img-circle" width="100px" height="100px"></p>
									</div>
									<div class="col-sm-6">
										<h3><a href="user_profile.php?u_id=<?php echo $user_id;?>" style="text-decoration: none;margin-left:15px;  cursor: pointer; color: #3897F0;"><?php echo $user_name; ?></a></h3>

										<h4><small style="color: black;margin-left:15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
									</div>
									<div class="col-sm-4">
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<h3><p><?php echo $content; ?></p></h3>
									</div>
								</div><br>
								<a href="show_likes.php?u_id=<?php echo $post_id;?>" style="float: left;font-size:20px; padding-top: 9px;text-decoration: none;font-size: 18px;color: grey">Likes</a>
															<?php like_dislike($post_id);?>
							</div>
							<div class="col-sm-3">
							</div>
						</div><br><br>
			<?php
					} 
		}
	}

}


function search_user()
{
	global $con;

	if(isset($_GET['search_user_btn']))
	{
		$search_query = htmlentities($_GET['search_user']);
		$get_user = "select * from users where f_name like '%$search_query%' OR l_name like '%$search_query%' OR user_name like '%$search_query%'";
	
	

	$run_user = mysqli_query($con,$get_user);

	while($row_user = mysqli_fetch_array($run_user))
	{
		$user_id = $row_user['user_id'];
		$f_name = $row_user['f_name'];
		$l_name = $row_user['l_name'];
		$user_name = $row_user['user_name'];
		$user_image = $row_user['user_image'];

		?>
		<div class="row">
			<div class="col-sm-3">
			</div>
			<div class="col-sm-6" style="background-color: white;">
				<div class="row" id="find_people">
					<div class="col-sm-4">
						<a href="user_profile.php?u_id=<?php echo $user_id; ?>">
							<img src="users/<?php echo $user_image; ?>" width='150px', height='140px;' title= '<?php echo $user_name; ?>' style='float: left; margin: 0.5px;' class='img-circle'/>
						</a>
					</div><br><br>
					<div class="col-sm-7" >
						<a style="text-decoration: none;cursor: pointer;color: #3897f0;" href="user_profile.php?u_id=<?php echo $user_id; ?>">
							<strong><h2><?php echo $f_name ; echo " ";echo $l_name ;?></h2></strong>
						</a>
					</div>
					<div class="col-sm-3">
					</div>
				</div>
			</div>
			<div class="col-sm-4">
			</div>
		</div><br>
		<?php

		}
	}
}

//search_friends
function search_friends()
{
	global $con;

	if(isset($_GET['search_user_btn']))
	{
		$search_query = htmlentities($_GET['search_user']);
		$get_user = "select * from users where f_name like '%$search_query%' OR l_name like '%$search_query%' OR user_name like '%$search_query%'";

		$run_user = mysqli_query($con,$get_user);

	while($row_user = mysqli_fetch_array($run_user))
	{
		$user_id = $row_user['user_id'];
		$f_name = $row_user['f_name'];
		$l_name = $row_user['l_name'];
		$user_name = $row_user['user_name'];
		$user_image = $row_user['user_image'];

		?>
		<div class="row">
			<div class="col-sm-3">
			</div>
			<div class="col-sm-6" style="background-color:white;">
				<div class="row" id="find_people">
					<div class="col-sm-4">
						<a href="user_profile.php?u_id=<?php echo $user_id; ?>">
							<img src="users/<?php echo $user_image; ?>" width='150px', height='140px;' title= '<?php echo $user_name; ?>' style='float: left; margin: 0.5px;'/>
						</a>
					</div><br><br>
					<div class="col-sm-7" >
						<a style="text-decoration: none;cursor: pointer;color: #fffdfd;" href="user_profile.php?u_id=<?php echo $user_id; ?>" class="nav-link">
							<strong><h2 ><?php echo $f_name ; echo " ";echo $l_name ;?></h2></strong>
						</a>
					</div>
					<div class="col-sm-3">
					</div>
				</div>
			</div>
			<div class="col-sm-4">
			</div>
		</div><br>
		<?php
	}
		
	}
	else
	{
		$get_id = $_GET['u_id'];
		$query="select * from friends where user_id = '$get_id' and friends = 'yes'";
		$run_query=mysqli_query($con,$query);
		while($row = mysqli_fetch_array($run_query))
		{
			$friend_id = $row['friend_id'];

			$user = "select * from users where user_id = '$friend_id'";
			$run_user = mysqli_query($con,$user);
			$row_user = mysqli_fetch_array($run_user);

			$user_id = $row_user['user_id'];
			$f_name = $row_user['f_name'];
			$l_name = $row_user['l_name'];
			$user_name = $row_user['user_name'];
			$user_image = $row_user['user_image'];

		?>
		<div class="row">
			<div class="col-sm-3">
			</div>
			<div class="col-sm-6">
				<div class="row" id="find_people">
					<div class="col-sm-4">
						<a href="user_profile.php?u_id=<?php echo $user_id; ?>">
							<img src="users/<?php echo $user_image; ?>" width='150px', height='140px;' title= '<?php echo $user_name; ?>' style='float: left; margin: 0.5px;'/>
						</a>
					</div><br><br>
					<div class="col-sm-7" >
						<a style="text-decoration: none;cursor: pointer;color: #3897f0;" href="user_profile.php?u_id=<?php echo $user_id; ?>">
							<strong><h2><?php echo $f_name ; echo " ";echo $l_name ;?></h2></strong>
						</a>
					</div>
					<div class="col-sm-3">
					</div>
				</div>
			</div>
			<div class="col-sm-4">
			</div>
		</div><br>
		<?php
		}
		
	}
	
}
// function for Adding Friend

function follow_req()
{
	if(isset($_POST['follow']))
	{
		global $con;
		global $user_id;
		if($_GET['u_id'])
		{
			$u_id = $_GET['u_id'];
		}

			$user = $_SESSION['user_email'];
			$get_user = "select * from users where user_email='$user'";
			$run_user = mysqli_query($con, $get_user);
			$row = mysqli_fetch_array($run_user);

			$user_to_send = $row['user_id'];

			echo $user_to_send;
			echo $u_id;

			$get_user ="select * from friends where user_id = '$user_to_send' AND friend_id = '$u_id'"; 
			$run = mysqli_query($con , $get_user);
			$row = mysqli_fetch_array($run);
			if($row > 0)
			{
				$get_id = $row['user_id'];
				$friend_id = $row['friend_id'];

				if((($user_to_send == $get_id )&& ($u_id == $friend_id))|| (($user_to_send == $friend_id ) && ($u_id == $get_id)))
				{
					$query = "update friends set request_recived='yes' where user_id='$friend_id' and friend_id='$get_id'";
					$run_query = mysqli_query($con, $query);

					$query = "update friends set request_send='yes' where user_id='$get_id' and request_recived !='You accepted the friend request'";
					$run_query = mysqli_query($con, $query);
					echo"<script>alert('Friend Rquest has been Sent.')</script>";
					echo"<script>window.open('members.php?u_id=$user_id', '_self')</script>";
				}
			}
			else{
					$send_req = "insert into friends (user_id,friend_id,friends,date_friend,request_recived,request_send) values('$user_id','$u_id','..',NOW(),'no','yes')";
					$run_req = mysqli_query($con, $send_req);

					if($run_req)
					{
						$rec_req = "insert into friends (user_id,friend_id,friends,date_friend,request_recived,request_send) values('$u_id','$user_id','..',NOW(),'yes','no')";
						$run_req = mysqli_query($con, $rec_req);
						echo"<script>alert('Friend Rquest has been Sent.')</script>";
						echo "<script>window.open('members.php?u_id=$user_id', '_self')</script>";
					}

					
				}
			
			

		}

}




function unfollow_frnd()
{	
	global $con;
	if(isset($_POST['unfollow_req']))
	{
		$user = $_SESSION['user_email'];
		$get_user = "select * from users where user_email='$user'";
		$run_user = mysqli_query($con, $get_user);
		$row = mysqli_fetch_array($run_user);
		if($row <1)
		{

		}
		else
		{
			$user_log_in = $row['user_id'];
			$u_id = $_GET['u_id'];
			

		$get_user_frnd = "select * from users where user_id='$u_id'";
		$run_user_frnd = mysqli_query($con, $get_user_frnd);
		$row = mysqli_fetch_array($run_user_frnd);
		if($row <1)
		{

		}
		else
		{
			$first_name = $row['f_name'];
			$last_name = $row['l_name'];
			

			$get_friends = "select * from friends where user_id='$user_log_in' and friend_id='$u_id'";
			$run_friends = mysqli_query($con, $get_friends);
			$row = mysqli_fetch_array($run_friends);
			if($row < 1)
			{
				
			}
			else
			{
				$is_friends = $row['friends'];


				if($is_friends == 'yes')
				{
					$del_friends = "update friends set friends='removed friend' where user_id='$user_log_in' and friend_id='$u_id'";
					$run_del_friends = mysqli_query($con, $del_friends);

					if($run_del_friends)
					{
						?>
						<script>alert("You and <?php echo' '; echo $first_name; echo' '; echo $last_name; ?> are no more friends..");</script>
						<script>window.open('members.php?u_id=<?php echo $user_log_in ?>', '_self');</script>
						<?php
					}
					else
					{
						echo mysqli_error();
					}
				}
				

			}


		}

		
		}
		
	}
	
}


function results()
{
	global $con;
	if(isset($_GET['search']))
	{
		$search_query = htmlentities($_GET['user_query']);
		$get_posts = "select * from posts where post_content like '%$search_query%' OR upload_image like '%$search_query%'";
		$run_posts = mysqli_query($con, $get_posts);

		$user = $_SESSION['user_email'];
		$get_user = "select * from users where user_email='$user'";
		$run_user = mysqli_query($con, $get_user);
		$row = mysqli_fetch_array($run_user);
		$user_id = $row['user_id'];

		while($row_posts = mysqli_fetch_array($run_posts))
		{
			$post_id = $row_posts['post_id'];
			$user_id = $row_posts['user_id'];
			$content = $row_posts['post_content'];
			$upload_image = $row_posts['upload_image'];
			$post_date = $row_posts['post_date'];

			$user = "select * from users where user_id='$user_id' AND posts='yes'";
			$run_user = mysqli_query($con, $user);
			$row_user = mysqli_fetch_array($run_user);

			$user_name = $row_user['user_name'];
			$first_name = $row_user['f_name'];
			$last_name = $row_user['l_name'];
			$user_image = $row_user['user_image'];

			// Displaying Posts

			if($content =='' && strlen($upload_image) >= 1)
			{
				?>

				<div class="row">
					<div class='col-sm-3'>
					</div>
					<div id='posts' class="col-sm-6">
						<div class="row">
							<div class="col-sm-2">
								<p><img src="users/<?php echo $user_image; ?>" class="img-circle" width="100px" height="100px"></p>
							</div>
							<div class="col-sm-6">
								<h3><a href="user_profile.php?u_id=<?php echo $user_id; ?>" style="text-decoration: none;margin-left:15px; cursor: pointer;   color: #3897F0;"><?php echo $user_name; ?></a></h3>

								<h4><small style="color: black;margin-left:15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
							</div>
							<div class="col-sm-4">
							</div>
						</div>
						<div class="row">
							<div class="col-sm-12">
								<img id="posts-img" src="imagepost/<?php echo $upload_image; ?>" style="height: 350px;">
							</div>
						</div><br>
					</div>
					<div class="col-sm-3">
					</div>
				</div><br><br>

			<?php
		}
		elseif (strlen($content) >= 1 && strlen($upload_image) >=1) 
		{
			?>
				<div class="row">
					<div class='col-sm-3'>
					</div>
					<div id='posts' class="col-sm-6">
						<div class="row">
							<div class="col-sm-2">
								<p><img src="users/<?php echo $user_image ?>" class="img-circle" width="100px" height="100px"></p>
							</div>
							<div class="col-sm-6">
								<h3><a href="user_profile.php?u_id=<?php echo $user_id;?>" style="text-decoration: none;margin-left:15px; cursor: pointer; color: #3897F0;"><?php echo $user_name; ?></a></h3>

								<h4><small style="color: black;margin-left:15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
							</div>
							<div class="col-sm-4">
							</div>
						</div>
						<div class="row">
							<div class="col-sm-12">
								<p><?php echo $content; ?></p>
								<img src="imagepost/<?php echo $upload_image ?>"  id="posts-img" style="height: 350px;">
							</div>
						</div><br>
					</div>
					<div class="col-sm-3">
					</div>
				</div><br><br>
			<?php
		}
		else
		{
			?>
				<div class="row">
					<div class='col-sm-3'>
					</div>
					<div id='posts' class="col-sm-6">
						<div class="row">
							<div class="col-sm-2">
								<p><img src="users/<?php echo $user_image ?>" class="img-circle" width="100px" height="100px"></p>
							</div>
							<div class="col-sm-6">
								<h3><a href="user_profile.php?u_id=<?php echo $user_id;?>" style="text-decoration: none;margin-left:15px;  cursor: pointer; color: #3897F0;"><?php echo $user_name; ?></a></h3>

								<h4><small style="color: black;margin-left:15px;">Posted on<strong><?php echo ' '.$post_date;?></strong></small></h4>
							</div>
							<div class="col-sm-4">
							</div>
						</div>
						<div class="row">
							<div class="col-sm-12">
								<h3><p><?php echo $content; ?></p></h3>
							</div>
						</div><br>
					</div>
					<div class="col-sm-3">
					</div>
				</div><br><br>
	<?php
			} 


		}
	}

}

function like_dislike($post_id)
{
global $con;
$get_user = "select * from likes where post_id='$post_id'";
$run_user = mysqli_query($con, $get_user);
$row = mysqli_fetch_array($run_user);
if($row < 1)
{
	?>

	<a id="<?php echo $post_id?>"><button class='btn btn-default' style='border: none;'><i style='font-size:28px;color: #2196F3; ' class='far fa-thumbs-up'  type='button' onclick='like("<?php echo $post_id;?>");'></i></button></a>
	<?php
}
else
{	
	$user = $_SESSION['user_email'];
	$get_user = "select * from users where user_email='$user'";
	$run_user = mysqli_query($con, $get_user);
	$row1 = mysqli_fetch_array($run_user);
	if($row < 1)
	{

	}
	else
	{
		$loged_in_user = $row1['user_id'];
		$get_user_in = "select * from likes where post_id='$post_id' and like_by_id ='$loged_in_user'";
		$run_user_in = mysqli_query($con, $get_user_in);
		$row_in = mysqli_fetch_array($run_user_in);
		if($row_in < 1)
		{?>
			<a id="<?php echo $post_id?>"><button class='btn btn-default' style='border: none;'><i style='font-size:28px;color: #2196F3; ' class='far fa-thumbs-up'  type='button' onclick='like(<?php echo $post_id ?>)'></i></button></a>
			<?php
		}
		else
		{
			$status = $row_in['like_status'];

			
			
			if($status ==1 )
			{
				
				?>

				<a id="<?php echo $post_id?>"><button class='btn btn-default' style='border: none;'><i style='font-size:28px;color: #2196F3; ' class='fas fa-thumbs-up'  type='button' onclick='dislike(<?php echo $post_id ?>)'></i></button></a>
				<?php
			}
			else
			{
				?>

				<a id="<?php echo $post_id?>"><button class='btn btn-default' style='border: none;'><i style='font-size:28px;color: #2196F3; ' class='far fa-thumbs-up'  type='button' onclick='like(<?php echo $post_id ?>)'></i></button></a>
				<?php
			}
		}

	

}

}
?>
<script>

	

	function dislike(post_id)
	{
		
		var dislike="dislike";
		$.ajax({
			url: "like.php",
			type:"post",
			data:{dislike:dislike,post_id:post_id},
			success:function(data)
			{
				
				$("#"+post_id).html(data);
				
				
			}
		}); 

		
	}

	function like(post_id)
	{	
		var like="like";
		$.ajax({
			url: "like.php",
			type:"post",
			data:{like:like,post_id:post_id},
			success:function(data)
			{
			
				$("#"+post_id).html(data);
			}
		}); 
	}
</script>

<?php

}
?>
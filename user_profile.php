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
	
	<title>Find People</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="./style/css/bootstrap.css">
	<script src="./style/js/jquery.js.js"></script>
	<script src="./style/js/bootstrap.js"></script>
	<link rel="stylesheet" type="text/css" href="./style/home_style2.css">
	<link rel="stylesheet" type="text/css" href="style/fontawesome/css/all.css">	



</head>
<style>
#own_posts{
	border:5px solid #e6e6e6;
	padding: 40px 50px;
	width: 90%;
	}
#posts-img{
	height: 300px;
	width: 100%;
}
</style>
<body>
	<div class="row">
		<?php 
			if(isset($_GET['u_id']))
			{
				$u_id = $_GET['u_id'];
			}
			if($u_id < 0 || $u_id =="")
			{
				echo"<script>window.open('home.php','_self')</script>";
			}
			else{
		
		?>
		<div class="col-sm-12">
			<?php
				if(isset($_GET['u_id']))
				{
					global $con;
					$user_id = $_GET['u_id'];

					$select = "select * from users where user_id='$user_id'";
					$run = mysqli_query($con, $select);

					$row = mysqli_fetch_array($run);

					$name = $row['user_name'];
				}
			?>


			<?php 
				if(isset($_GET['u_id']))
				{
					global $con;
					$user_id = $_GET['u_id'];

					$select = "select * from users where user_id='$user_id'";
					$run = mysqli_query($con, $select);
					$row = mysqli_fetch_array($run);

					$id = $row['user_id'];
					$image = $row['user_image'];
					$f_name = $row['f_name'];
					$l_name = $row['l_name'];
					$describe_user = $row['describe_user'];
					$country = $row['user_country'];
					$gender = $row['user_gender'];
					$register_date = $row['user_reg_date'];


					?>
					<div class="row">
						<div class="col-sm-1">
						</div>
						<center>
							<div class="col-sm-3" style="background-color: #e6e6e6;">
								<h2>Information about</h2>
								<img src="users/<?php echo $image; ?>" class="img-circle" width='150' height='150'>
								<br><br>
								<ul class="list-group">
									<li class="list-group-item" title="Username"><strong><?php echo $f_name; echo" "; echo $l_name; ?></strong></li>

									<li class="list-group-item" title="Userstatus"><strong style="color: grey"><?php echo  $describe_user; ?></strong></li>

									<li class="list-group-item" title="Gender"><strong><?php echo  $gender; ?></strong></li>

									<li class="list-group-item" title="Country"><strong><?php echo  $country; ?></strong></li>

									<li class="list-group-item" title="User Registration Date"><strong><?php echo  $register_date; ?></strong></li>
								</ul>
								<?php 
									$user = $_SESSION['user_email'];
									$get_user = "select * from users where user_email='$user'";
									$run_user = mysqli_query($con, $get_user);
									$row = mysqli_fetch_array($run_user);

									$userown_id = $row['user_id'];

									if($user_id == $userown_id)
									{
										echo"<a href='edit_profile.php?u_id =$userown_id' class='btn btn-success'/>Edit Profile</a><br><br>";
										?>
									</div>
								</center>
								<div class="col-sm-8">
								<center><h1><strong><?php echo "$f_name $l_name"; ?></strong> Posts</h1></center>
										<?php 
										
								global $con;

								if(isset($_GET['u_id']))
								{
									$u_id = $_GET['u_id'];
									$get_posts = "select * from posts where user_id='$u_id' ORDER by 1 DESC LIMIT 5";

									$run_posts = mysqli_query($con, $get_posts);

									while($row_posts = mysqli_fetch_array($run_posts))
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

										if($content =='' && strlen($upload_image) >= 1)
										{
											?>
											<div id="own_posts">
												<div class="row">
													<div class="col-sm-2">
														<p><img src="users/<?php echo $user_image; ?>" class="img-circle" width="100px" height="100px"></p>
													</div>
													<div class="col-sm-6">
														<h3><a style="text-decoration: none;cursor: pointer;color: #3897f0" href="user_profile.php?u_id=<?php echo $user_id;?>"><?php echo $user_name; ?></a></h3>
														<h4><small style="color: black;">Upadted post on<strong><?php echo" $post_date";?></strong></small></h4>
													</div>
													<div class="col-sm-4">
														
													</div>
												</div>
												<div class="row">
													<div class="col-sm-12">
														<img id="posts-img" src="imagepost/<?php echo $upload_image; ?>" style="height: 350px">
													</div>
												</div><br>
												<a href="show_likes.php?u_id=<?php echo $post_id;?>" style="float: left;font-size:20px; padding-top: 9px;text-decoration: none;font-size: 18px;color: grey">Likes</a>
												<?php like_dislike($post_id);?>
												<a href="single.php?post_id=<?php echo $post_id ?>"><button id="cmt-btn" name="cmt"  class="btn btn-default" style="border: none;"><i style="font-size:28px;color: grey; " class="far fa-comment"></i></button></a>
												<br>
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
																<img id="posts-img" src="imagepost/<?php echo $upload_image ?>" style="height: 350px;">
															</div>
														</div><br>
														<a href="show_likes.php?u_id=<?php echo $post_id;?>" style="float: left;font-size:20px; padding-top: 9px;text-decoration: none;font-size: 18px;color: grey">Likes</a>
														<?php like_dislike($post_id);?>
														<a href="single.php?post_id=<?php echo $post_id ?>" ><button id="cmt-btn" name="cmt"  class="btn btn-default" style="border: none;"><i style="font-size:28px;color: grey; " class="far fa-comment"></i></button></a>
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
																<div class="col-sm-12">
																	<h3><p><?php echo $content; ?></p></h3>
																</div>
															</div><br>
															<a href="show_likes.php?u_id=<?php echo $post_id;?>" style="float: left;font-size:20px; padding-top: 9px;text-decoration: none;font-size: 18px;color: grey">Likes</a>
															<?php like_dislike($post_id);?>
															<a href="single.php?post_id=<?php echo $post_id;?>"><button id="cmt-btn" name="cmt"  class="btn btn-default" style="border: none;"><i style="font-size:28px;color: grey; " class="far fa-comment"></i></button></a><br>
															</div><br><br>
											
													<?php
												}
											}
										
									}
										?>
										</div>
										<?php
									}
									else
									{
									$get_friends = "select * from friends where user_id='$userown_id' and friend_id='$user_id'";
									$run_friends = mysqli_query($con, $get_friends);
									$row = mysqli_fetch_array($run_friends);
									if($row < 1)
									{
										?>
											<form action="friend_request.php?u_id=<?php echo $user_id; ?>" method="post">
											<button type="submit" name ="follow" class="btn btn-info" id="btn_follow_1" onclick="">ADD Friend</button><br><br>
											</form>
											<?php
									}
									else
									{
										$is_friends = $row['friends'];
										$request_send=$row['request_send'];
										//echo "<script>alert('$request_send')</script>";
										if($request_send == 'yes')
										{
											?>
											<form action="friend_request.php?u_id=<?php echo $user_id; ?>" method="post">
											<button type="submit" name ="follow" class="btn btn-info" id="btn_follow" onclick="" disabled="true">Request send</button><br><br>
											</form>
											<?php

										}
										
										if($is_friends != 'yes' and $request_send != 'yes')
										{
											?>
											<form action="friend_request.php?u_id=<?php echo $user_id; ?>" method="post">
											<button type="submit" name ="follow" class="btn btn-info" id="btn_follow" onclick="">ADD Friend</button><br><br>
											</form>
											<?php

										}
										
									
										elseif($is_friends =='yes')
											{
												?>
												<form action="unfollow.php?u_id=<?php echo $user_id; ?>" method="post">
												<button type="submit"  name ="unfollow_req" class="btn btn-info" id="btn_unfollow" onclick="">Remove Friend</button><br><br>
												</form>


									</div>
									</center>
									
									
													
								<div class="col-sm-8">
								<center><h1><strong><?php echo "$f_name $l_name"; ?></strong> Posts</h1></center>
								<?php

								global $con;

								if(isset($_GET['u_id']))
								{
									$u_id = $_GET['u_id'];
									$get_posts = "select * from posts where user_id='$u_id' ORDER by 1 DESC LIMIT 5";

									$run_posts = mysqli_query($con, $get_posts);

									while($row_posts = mysqli_fetch_array($run_posts))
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

										if($content =='' && strlen($upload_image) >= 1)
										{
											?>
											<div id="own_posts">
												<div class="row">
													<div class="col-sm-2">
														<p><img src="users/<?php echo $user_image; ?>" class="img-circle" width="100px" height="100px"></p>
													</div>
													<div class="col-sm-6">
														<h3><a style="text-decoration: none;cursor: pointer;color: #3897f0" href="user_profile.php?u_id=<?php echo $user_id;?>"><?php echo $user_name; ?></a></h3>
														<h4><small style="color: black;">Posted on<strong><?php echo" $post_date";?></strong></small></h4>
													</div>
													<div class="col-sm-4">
														
													</div>
												</div>
												<div class="row">
													<div class="col-sm-12">
														<img id="posts-img" src="imagepost/<?php echo $upload_image; ?>" style="height: 350px">
													</div>
												</div><br>
												<a href="show_likes.php?u_id=<?php echo $post_id;?>" style="float: left;font-size:20px; padding-top: 9px;text-decoration: none;font-size: 18px;color: grey">Likes</a>
												<?php like_dislike($post_id);?>
												<a href="single.php?post_id=<?php echo $post_id ?>" style="float: right;"><button class="btn btn-info">Comment</button></a>
												<br>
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
																<img id="posts-img" src="imagepost/<?php echo $upload_image ?>" style="height: 350px;">
															</div>
														</div><br>
														<a href="show_likes.php?u_id=<?php echo $post_id;?>" style="float: left;font-size:20px; padding-top: 9px;text-decoration: none;font-size: 18px;color: grey">Likes</a>
														<?php like_dislike($post_id);?>
														<a href="single.php?post_id=<?php echo $post_id ?>" style="float: right;"><button class="btn btn-info">Comment</button></a>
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
																<div class="col-sm-12">
																	<h3><p><?php echo $content; ?></p></h3>
																</div>
															</div><br>
															<a href="show_likes.php?u_id=<?php echo $post_id;?>" style="float: left;font-size:20px; padding-top: 9px;text-decoration: none;font-size: 18px;color: grey">Likes</a>
															<?php like_dislike($post_id);?>
															<a href="single.php?post_id=<?php echo $post_id;?>" style ="float: right;"><button class="btn btn-info">Comment</button></a><br>
															</div><br><br>
											
													<?php
												}
											}
										
									}

								}
							
								
							?>
											
						</div>


	</div>
												
												<?php
											
											}

										}
									



									
									}
									
								
	
	} 
	?>

</body>
</html>
<?php
include("includes/connection.php");
session_start();
$user = $_SESSION['user_email'];
$get_user = "select * from users where user_email='$user'";
$run_user = mysqli_query($con, $get_user);
$row = mysqli_fetch_array($run_user);
$user_id = $row['user_id'];

if(!isset($_SESSION['user_email']))
{
	header("location: index.php");
}
if(isset($_POST['like']))
{
$post_id=$_POST['post_id'];
$get_post = "select * from likes where post_id='$post_id' and like_by_id='$user_id'";
$run_post = mysqli_query($con, $get_post);
$row = mysqli_fetch_array($run_post);
if($row < 1)
{
$like = "insert into likes (`post_id`,`like_by_id`,`like_status`) values($post_id,$user_id,1);";
$run_like = mysqli_query($con,$like);


	if($run_like)
{
	$get_like = "select * from posts where post_id=$post_id";
	$run_get_like = mysqli_query($con,$get_like);
	$row = mysqli_fetch_array($run_get_like);
	if($row < 1)
	{
		echo"<script>alert('hi');</script>";
	}
	else
	{	$get_post_like = "select * from posts where post_id='$post_id'";
		$run_post_like = mysqli_query($con, $get_post_like);
		$row = mysqli_fetch_array($run_post_like);
		if($row < 1)
			{

			}
			else
			{


		$like_count = $row['post_likes'];
		$like_count_chg = ($like_count)+1;
		$update_like = "update `posts` set `post_likes`='$like_count_chg' where `post_id`='$post_id'";
		$run_update_like = mysqli_query($con,$update_like);
		}
		

	}
	
?>

	<a id="<?php echo $post_id?>"><button class='btn btn-default' style='border: none;'><i style='font-size:28px;color: #2196F3; ' class='fas fa-thumbs-up'  type='button' onclick='dislike(<?php echo $post_id ?>)'></i></button></a>
	<?php

}
}	

}


if(isset($_POST['dislike']))
{
$post_id=$_POST['post_id'];
?>
<script>alert($post_id);</script>
<?php
$dislike = "delete from likes where post_id=$post_id and like_by_id = '$user_id'";
$run_dislike = mysqli_query($con,$dislike);


if($run_dislike)
{
	$get_like = "select * from posts where post_id=$post_id";
	$run_get_like = mysqli_query($con,$get_like);
	$row = mysqli_fetch_array($run_get_like);
	if($row < 1)
	{
		
	}
	else
	{
		$like_count = $row['post_likes'];
		if($like_count >0)
		{


		$like_count_chg = ($like_count)-1;
		$update_like = "update `posts` set `post_likes`='$like_count_chg' where `post_id`='$post_id'";
		$run_update_like = mysqli_query($con,$update_like);
		}
		

	}
	?>
	<a id="<?php echo $post_id?>"><button class='btn btn-default' style='border: none;'><i style='font-size:28px;color: #2196F3; ' class='far fa-thumbs-up'  type='button' onclick='like(<?php echo $post_id ?>)'></i></button></a>
	
	<?php

}
}

?>

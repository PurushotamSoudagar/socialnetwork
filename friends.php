<?php
session_start();
include("functions/functions.php");

if(!isset($_SESSION['user_email']))
{
	header("location: index.php");
}

function accept_req()
{
$get_id = $_GET['u_id'];
if(isset($_POST['accept']))
{
	global $con;
	//global $user_id;
	$user = $_SESSION['user_email'];
	$get_user = "select * from users where user_email='$user'";
	$run_user = mysqli_query($con, $get_user);
	$row = mysqli_fetch_array($run_user);
	$user_id = $row['user_id'];
	$get_id = $_GET['u_id'];
	
	$req_recv = "select * from friends where user_id='$user_id' || 'get_id' AND friend_id='$get_id' || 'user_id' AND friends !='yes'";
	$run_request = mysqli_query($con, $req_recv);
	$row = mysqli_fetch_array($run_request);
	if($row < 1)
	{
		echo"No records";
	}
	else
	{
	
	$update_query = "update friends set friends='yes',request_send='accepted' where user_id='$get_id' and friend_id='$user_id'";
	$update_friends = mysqli_query($con, $update_query);

	$update_query1 = "update friends set request_recived='You accepted the friend request' where user_id='$user_id' and friend_id='$get_id'";
	$update_friends1 = mysqli_query($con, $update_query1);

	if($update_friends and $update_friends1 )
	{
		
		echo"<script>alert('You accepted the request..')</script>";
		echo "<script>window.open('home.php?u_id=$user_id', '_self')</script>";

	}
	else
	{
		echo"<script>alert('Un Succesfull..')</script>";
		echo "<script>window.open('friend_request.php?u_id=$user_id', '_self')</script>";
	}
}
}
}

if(isset($_POST['accept']))
{
accept_req();	
}

function reject_req()
{
$get_id = $_GET['u_id'];
if(isset($_POST['decline']))
{
	global $con;
	//global $user_id;
	$user = $_SESSION['user_email'];
	$get_user = "select * from users where user_email='$user'";
	$run_user = mysqli_query($con, $get_user);
	$row = mysqli_fetch_array($run_user);
	$user_id = $row['user_id'];
	$get_id = $_GET['u_id'];
	?>
	<script> alert("<?php echo $user_id ?>");</script>
	<script> alert("<?php echo $get_id ?>");</script>
	<?php
	$req_recv = "select * from friends where user_id='$user_id' AND friend_id='$get_id' AND friends !='yes'";
	$run_request = mysqli_query($con, $req_recv);
	$row = mysqli_fetch_array($run_request);
	if($row < 1)
	{
		echo"No records";
	}
	else
	{
	
	$update_query = "update friends set friends='no',request_send='rejected' where user_id='$get_id' and friend_id='$user_id'";
	$update_friends = mysqli_query($con, $update_query);

	$update_query1 = "update friends set request_recived='You rejected the friend request' where user_id='$user_id' and friend_id='$get_id'";
	$update_friends1 = mysqli_query($con, $update_query1);

	if($update_friends and $update_friends1 )
	{
		
		echo"<script>alert('You rejected the request..')</script>";
		echo "<script>window.open('home.php?u_id=$user_id', '_self')</script>";

	}
	else
	{
		echo"<script>alert('Un Succesfull..')</script>";
		echo "<script>window.open('friend_request.php?u_id=$user_id', '_self')</script>";
	}
}
}
}

if(isset($_POST['decline']))
{
	reject_req();
}	
?>
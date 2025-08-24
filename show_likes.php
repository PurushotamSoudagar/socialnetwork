<!DOCTYPE html>
<?php
session_start();
include("includes/header.php");
include("includes/connection.php");

if(!isset($_SESSION['user_email']))
{
	header("location: index.php");
}
?>
<html>
<head>
	<title>show_likes</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="./style/css/bootstrap.css">
	<script src="./style/js/jquery.js.js"></script>
	<script src="./style/js/bootstrap.js"></script>
	<link rel="stylesheet" type="text/css" href="./style/home_style2.css">
</head>
<body>
		<div class="row">
			<table border="0" width="75%" align="center" >
				<tr>">
				<thead>
				<tr style="height: 70px;" >
					<th style="text-align: center; font-size: 20px;" class="primary">Profile pic</th>
					<th style="text-align: center;font-size: 20px;" class="primary">Name</th>
				</tr>
				</thead>
<?php
if(isset($_GET['u_id']))
{
	$u_id = $_GET['u_id'];
	$get_user = "select * from likes where post_id='$u_id'";
	$run_user = mysqli_query($con,$get_user);
	while($row_post = mysqli_fetch_array($run_user))
	{
		$liked_by = $row_post['like_by_id'];
		$user = "select * from users where user_id='$liked_by'";
		$run_user1 = mysqli_query($con, $user);
		$row_u = mysqli_fetch_array($run_user1);
		$first_name = $row_u['f_name'];
		$last_name = $row_u['l_name'];
		$user_image = $row_u['user_image'];
		?>
				<tbody>
				<tr>
					<td style="text-align: center;padding-top: 5px;padding-bottom: 5px;"><img src="users/<?php echo $user_image; ?>" class="img-circle" width="70px" height="70px"></td>
					<td style="text-align: center;"><h4><?php echo $first_name;echo' ';echo $last_name; ?></h4></td>
				</tr>
			</tbody>
<?php
		
	}
	
}

?>
</table>
		</div>
</body>
</html>

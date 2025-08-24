<style>
	.pagination a{
		color: black;
		float: left;
		padding: 8px 16px;
		text-decoration: none;
		transition: background-color .3s;
	}
	.pagination a:hover:not(.active){
		background-color: #ddd;
	}
</style>

<?php
$user = $_SESSION['user_email'];
$get_user = "select * from users where user_email='$user'";
$run_user = mysqli_query($con,$get_user);
$row = mysqli_fetch_array($run_user);

$user_logged_in = $row['user_id'];


$friends = "select * from friends where user_id='$user_logged_in' and friends='yes'";
$run_friends = mysqli_query($con,$friends);
$row_friends = mysqli_fetch_array($run_friends);
if($row_friends < 1)
{
?>
<center>
			<div class="pagination">
				<a href="home.php?page=1">First page</a>
					<?php

	$query = "select * from posts where user_id='$user_logged_in'";

	$result = mysqli_query($con,$query);

	$total_posts = mysqli_num_rows($result);

	$total_pages = ceil($total_posts / $per_page);

					for ($i=1; $i <= $total_pages ; $i++) 
					{ 
						?>
							<a href="home.php?page=<?php echo $i ?>"><?php echo $i ?></a>
						<?php
					}
					?>
						<a href="home.php?page=<?php echo $total_pages ?>">Last Page</a>
				</div>
		</center>
<?php
}
else
{	
$friend_id= $row_friends['friend_id'];


	$query = "select * from posts";

	$result = mysqli_query($con,$query);

	$total_posts = mysqli_num_rows($result);

	$total_pages = ceil($total_posts / $per_page);

	?>
		<center>
			<div class="pagination" style="background-color: #e6e6e6;">
				<a href="home.php?page=1">First page</a>
					<?php
					for ($i=1; $i <= $total_pages ; $i++) 
					{ 
						?>
							<a href="home.php?page=<?php echo $i ?>"><?php echo $i ?></a>
						<?php
					}
					?>
						<a href="home.php?page=<?php echo $total_pages ?>">Last Page</a>
				</div>
		</center>
	<?php
}
?>
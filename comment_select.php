<?php
include("db.php");
if(isset($_POST['id'])){
    $id = $_POST['id'];

		$comment_sql=mysqli_query($conn,"SELECT comments.*,users.name, users.photo FROM comments 
		INNER JOIN users ON comments.user_id=users.id WHERE comments.post_id='$id'");
		while($comment=mysqli_fetch_assoc($comment_sql)){
		echo '<div class="media mb-2">
		<div class="media-left">
		<img src="img/'.$comment['photo'].'" class="media-object rounded-circle m-2" width="35px" height="35px">
		</div>
		
		<div class="media-body">
		<h6 class="font-weight-bold">'.$comment['name'].'</h6>
		<p>'.$comment['comment'].'</p>
		</div>
		</div>';
		}

    }
		?>
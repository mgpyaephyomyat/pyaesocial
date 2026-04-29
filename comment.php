<!DOCTYPE html>
<html>
<head>
	<title>Lobelia</title>
	<style type="text/css">
	.comment_box{
	border:none;
    resize: none;
    width: 98%;
  	height: 34px;
    outline:none;
    padding:5px 15px;
	}
	.comment_area{
		height: 300px;
		overflow-y: scroll;
	}
	.comment_area::-webkit-scrollbar {
    display: none;
}



	</style>
	<?php include('cdn.php'); ?>

</head>
<body style="background:#E9EBEE;">
<?php include ('nav.php'); ?>
<div class="container-fluid" style="margin-top: 80px;">
	<div class="row">
		<div class="col-md-2"></div>
		<div class="col-md-5">


		<?php
		include("db.php");

		if (isset($_GET['pid'])) {
			$id = $_GET['pid'];
			$post_sql = mysqli_query($conn, "SELECT posts.*, users.name, users.photo 
				FROM posts 
				INNER JOIN users ON posts.user_id = users.id 
				WHERE posts.id='$id'");

			$post = mysqli_fetch_assoc($post_sql);
				?>
				<div class="card mb-2">
					<div class="card-header bg-white">
						<a href="" class="card-link text-dark">
							<img src="img/<?php echo $post['photo']; ?>" width="30px" height="30px" class="rounded-circle mr-1">
							<b><?php echo $post['name']; ?></b>
						</a>
					</div>
					<div class="card-body">
						<h3><?php echo htmlspecialchars($post['title']); ?></h3>
						<p class="text-justify"><?php echo nl2br(htmlspecialchars($post['description'])); ?></p>
						<?php if($post['post_photo']) { ?>
							<img src="img/<?php echo $post['post_photo']; ?>" width="100%;">
						<?php } ?>
					</div>
				</div>
				<?php
			}
		?>

		</div>


		<div class="col-md-3">
			<div class="card">
				<div class="card-body">
					<div class="comment_area">

		<?php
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
		?>
		
		</div>


				</div>
						<div class="media pt-2 px-3 border-top">
							<img src="img/<?php echo $user['photo']; ?>" height="35px" width="35px" class="rounded-circle">
							<div class="media-body">
								<input type="text" id="comment_box" class="form-control ml-2 mb-2" placeholder="Write a comment..." required>
							</div>
						</div>
				</div>

						
				</div>
			</div>

		</div>
	</div>
</div>

<?php include("modal.php") ?>

<script>
$(document).ready(function () {
    $('#comment_box').keypress(function (e) {
        if (e.which == 13) {
            e.preventDefault();

            var comment = $(this).val().trim();
            var post_id = "<?php echo $id; ?>";

            if (comment === "") {
                alert("Please write a comment");
                return;
            }

            $.ajax({
                url: 'insertComment.php',
                type: 'POST',
                data: {
                    comment: comment,
                    post_id: post_id
                },
                success: function (response) {
                    alert(response);
                    $('#comment_box').val('');
                    location.reload();
                },
                error: function () {
                    alert("AJAX request failed");
                }
            });
        }
    });
});
</script>

<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
  <script>

    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('430a7325dd73b0ea2384', {
      cluster: 'ap1'
    });

    var channel = pusher.subscribe('my-channel');
    channel.bind('my-event', function(data) {
      alert(JSON.stringify(data));
    });
  </script>

</body>
</html>
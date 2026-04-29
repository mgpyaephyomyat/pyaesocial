<?php
// include("db.php");
?>
<!DOCTYPE html>
<html>
<head>
	<title>Pyae Phyo Myat Social media</title>
	<?php include('cdn.php'); ?>

<style type="text/css">
	.react{
		display: flex;
	}
	.react div{
		width: 33%;
		text-align: center;
	}
</style>

</head>
<body style="background:#E9EBEE;">
<?php include ('nav.php'); ?>
<div class="container-fluid" style="margin-top: 80px;">
	<div class="row">
		<div class="col-md-2">
			<?php include('leftside.php'); ?>
		</div>


		<div class="col-md-5">
				<div class="post_friend">
			<div class="card mb-3">
				<div class="card-header"><b>Create Posts</b></div>
				<div class="card-body">
					
				<div class="media">
				  <img src="img/<?php echo $user['photo'] ?>" width="50px;" height="50px" class="mr-3 rounded-circle" alt="...">
				  <div class="media-body">
				    <textarea class="form-control" data-toggle="modal" data-target="#create_post_Modal"></textarea>
				  </div>
				</div>

				</div>
				<div class="card-footer bg-white">
					<button class="btn btn-sm btn-info" data-toggle="modal" data-target="#create_post_Modal"><i class="fas fa-images mr-1"></i>Photo/Video</button>
					<button class="btn btn-sm btn-info" data-toggle="modal" data-target="#create_post_Modal"><i class="fas fa-plus-circle text-white mr-1"></i>Create</button>
					<button class="btn btn-sm btn-info" data-toggle="modal" data-target="#create_post_Modal"><i class="far fa-smile mr-1"></i>Feeling/Activity</button>
				</div>
			</div>



			<?php
			if(isset($_GET['id'])){
				$id = $_GET['id'];
				$post_sql = mysqli_query($conn, "SELECT posts.*,users.name,users.photo FROM 
				posts INNER JOIN users ON posts.user_id = users.id WHERE posts.user_id='$id' ORDER BY posts.id DESC");
			}else{
				$post_sql = mysqli_query($conn, "SELECT posts.*,users.name,users.photo FROM 
				posts INNER JOIN users ON posts.user_id = users.id ORDER BY posts.id DESC");
			}

				
				while($post = mysqli_fetch_assoc($post_sql))
				{ ?>
			<div class="card mb-2">
				<div class="card-header bg-white">
					<a href="" class="card-link text-dark"><img src="img/<?php echo $post['photo'];?>" width="30px" height="30px" class="rounded-circle mr-1">
					<b><?php echo $post['name'];?> </b></a>
					<div style="float: right;">
						<?php 
						if($_SESSION['id'] == $post['user_id']){
						?>
						<i class="fas fa-circle text-warning ebtn" data-toggle="modal" data-target="#edit_post_Modal"
						post_id=<?php echo $post['id'];?>
						title=<?php echo $post['title'];?>
						description=<?php echo $post['description'];?>
						post_photo=<?php echo $post['post_photo'];?>
						></i>
						<i><a href="post/postDelete.php?haha=<?php echo $post['id']; ?>" class="fas fa-times-circle text-danger"></a></i>
						<?php }?>
					</div>
				</div>
				

					<div class="card-body">
					<h3 class=""><?php echo $post['title']; ?></h3>
					<p class="text-justify"><?php echo $post['description']; ?></p>
					<?php 
					if($post['post_photo']){?>
					<img src="img/<?php echo $post['post_photo'];?>" width="100%;">
					<?php } ?> 
				</div>
				<div class="card-footer react bg-white">
				<div>
<!-- like session -->
			<?php 
			$like_sql2 = mysqli_query($conn, "SELECT * FROM like_data WHERE post_id='".$post['id']."'
			AND user_id='".$_SESSION['id']."'");

			if(mysqli_num_rows($like_sql2)>0){ ?>
					<i class="fas fa-thumbs-up mr-1 text-primary unlike" post_id="<?php echo $post['id'] ?>">
					</i><span class="badge badge-light">
			<?php }else{ ?>
					<i class="fas fa-thumbs-up mr-1 like" post_id="<?php echo $post['id'] ?>"></i>
			<?php }	?>
			</span>
			
				
			<span class="badge badge-light" id="like_number<?php echo $post['id']; ?>">
						
			<?php 
			$like_sql1 = mysqli_query($conn, "SELECT * FROM like_data WHERE post_id='".$post['id']."' ");
			echo mysqli_num_rows($like_sql1);
			?>
						</span>
					</div>


<!-- comment session  -->
					<div>
					<a href="comment.php?pid=<?php echo $post['id']; ?>" class="text-dark card-link">
						<i class="far fa-comment-alt mr-1"></i>
						<span class="badge badge-light comment">Comment</span>
					</a>
					
					</div>
					
					
					<div><i class="fas fa-share mr-1"></i></i>Share</div>
				</div>
			</div>
			<?php } ?>




			</div>
		</div>


		<div class="col-md-3">
			<?php include('popular.php'); ?>	
		</div>

		<div class="col-md-2">
			<ul class="list-group side_right">
				<li class="list-group-item"><i class="fas fa-circle text-danger" style="font-size:12px;"></i> 
				<b>Active Users</b> <span class="badge badge-info">3</span></li>

			  <li class="list-group-item border-top-0 border-bottom-0"><img src="img/4.png" 
			  class="rounded-circle" width="35px" > David Gata <span class="badge badge-info">3</span></li>

			</ul>
		</div>
	</div>
</div>

<?php include('modal.php'); ?>
<script type="text/javascript">
		$('.ebtn').click(function(){
		var post_id = $(this).attr('post_id');
		var title = $(this).attr('title');
		var description = $(this).attr('description');
		var post_photo =$(this).attr('post_photo');
		$('.post_id').val(post_id)
		$('.title').val(title)
		$('.description').val(description)
		$('.post_photo').attr('src','img/'+post_photo)
		})



		$('.like,.unlike').click(function(){
			var post_id = $(this).attr('post_id')
			$(this).toggleClass('text-primary')
		$.ajax({
		url:'like_unlike.php',
		method:'POST',
		data:{post_id},
		success: function(result)
		{
			likeCount(post_id)
		}
			})
		})

		function likeCount(id){
			$.ajax({
				url:'like_count.php',
				method:'POST',
				data:{id},
				success:function(result){
					$('#like_number'+id).
					text(result)
				}
			})
	}


	$('body').mouseenter(function(){
		
	})





</script>
</body>
</html>
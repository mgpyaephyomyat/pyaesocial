<?php
include("db.php");
session_start();

$online_sql = mysqli_query($conn, "SELECT users.name, users.photo, FROM online_users 
INNER JOIN users ON online_users.user_id = users.id");

$data = '<li class="list-group-item"><i class="fas fa-circle text-danger" style="font-size:12px;"></i> 
				<b>Active Users</b> <span class="badge badge-info">'.mysqli_num_rows($online_sql).'</span></li>';

while($online=mysqli_fetch_assoc($online_sql)){
    $data.= '<li class="list-group-item border-top-0 border-bottom-0"><img src="img/'.$online['photo'].'" 
			  class="rounded-circle" width="35px" > '.$online['name'].'</li>';
}
echo $data;
?>
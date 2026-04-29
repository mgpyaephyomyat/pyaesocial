<?php
include("../db.php");

if(isset($_GET))
{
    $id = $_GET['haha'];
    $post_delete_sql = mysqli_query($conn, "DELETE FROM posts WHERE id = '$id'");
    header("location:../home.php");

}


?>
<?php
include("../db.php");
session_start();

if (isset($_POST)) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $body = mysqli_real_escape_string($conn, $_POST['body']);
    $post_photo = $_FILES['photo']['name'];
    $tmp = $_FILES['photo']['tmp_name'];
    $user_id = $_SESSION['id'];

    if ($post_photo) {
        $post_photo = uniqid() . "_" . $post_photo;
        move_uploaded_file($tmp, "../img/$post_photo");
    }

    $post_sql = mysqli_query($conn,
        "INSERT INTO posts(title, description, post_photo, user_id, created_date, modified_date) 
        VALUES('$title', '$body', '$post_photo', '$user_id', NOW(), NOW())");

    header("location:../home.php");
}
?>

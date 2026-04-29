<?php
session_start();
include("db.php");

if (isset($_POST['comment']) && isset($_POST['post_id'])) {

    if (!isset($_SESSION['id'])) {
        echo "Session id not found";
        exit();
    }

    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    $post_id = mysqli_real_escape_string($conn, $_POST['post_id']);
    $user_id = $_SESSION['id'];

    if (empty($comment)) {
        echo "Comment is empty";
        exit();
    }

    $com_query = "INSERT INTO comments (comment, user_id, post_id) VALUES ('$comment', '$user_id', '$post_id')";
    $run = mysqli_query($conn, $com_query);

    if ($run) {
        echo "Comment inserted successfully";
    } else {
        echo "MySQL error: " . mysqli_error($conn);
    }
}
else {
    echo "POST data missing";
}
?>
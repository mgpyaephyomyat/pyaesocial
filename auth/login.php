<?php
include("../db.php");
session_start();
date_default_timezone_set('Asia/Yangon');

if (isset($_POST['name']) && isset($_POST['password'])) {
    $time = time();

    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    if ($name == '' || $password == '') {
        echo '<script>alert("Please enter name and password");location.href="/pyaesocial/index.php"</script>';
        exit();
    }

    $login_sql = mysqli_query($conn, "SELECT * FROM users WHERE name='$name' AND password='$password' LIMIT 1");

    if ($login_sql && mysqli_num_rows($login_sql) > 0) {
        $row = mysqli_fetch_assoc($login_sql);

        $user_status = isset($row['status']) ? $row['status'] : 'active';
        $user_role   = isset($row['role']) && $row['role'] != '' ? $row['role'] : 'user';

        // Block banned users
        if ($user_status == 'banned') {
            echo '<script>alert("Your account has been banned");location.href="/pyaesocial/index.php"</script>';
            exit();
        }

        $_SESSION['id'] = $row['id'];
        $_SESSION['role'] = $user_role;
        $_SESSION['login_date'] = date('Y-m-d H:i:s');

        mysqli_query($conn, "INSERT INTO online_users(user_id, login_date, active_date) 
            VALUES ('".$_SESSION['id']."','".$_SESSION['login_date']."','$time')");

        // Both admin and normal user go to home first
        header("Location: /pyaesocial/home.php");
        exit();

    } else {
        echo '<script>alert("Login failed");location.href="/pyaesocial/index.php"</script>';
        exit();
    }
}
?>
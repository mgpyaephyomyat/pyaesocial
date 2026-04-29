<?php
include("../db.php");
if(isset($_POST))
{
    $name = $_POST['name'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    // $hash_password = hash('md5', $password);
    // echo $password;

    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    

    $photo = $_FILES['photo']['name'];
    $tmp = $_FILES['photo']['tmp_name'];
    if($photo){
        $photo = uniqid()."_".$photo;
        move_uploaded_file($tmp, "../img/$photo");
    }else{
        $photo = "img/empty1.png";
    }
    $sql = mysqli_query($conn , "SELECT * FROM users WHERE name = '$name'");
    if(mysqli_num_rows($sql)>0)
    {
        echo '<script>alert("Username already exist!");location.href="../index.php"</script>';
    }
    else if($password == $cpassword)
    {
        mysqli_query($conn, "INSERT INTO users (name,password,email,phone,dob,gender,address,photo,created_date,modified_date) 
        VALUES('$name','$password','$email','$phone','$dob','$gender','$address','$photo',now(),now())");

        echo '<script>alert("Registered Successfully: Please Login!");location.href="../index.php"</script>';
    }else{
        echo '<script>alert("Password do not match");location.href="../index.php"</script>';
    }
        
    







}

?>
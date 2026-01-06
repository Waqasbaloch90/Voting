<?php
include("connect.php");


    if(isset($_POST['name'])){

    $name = $_POST['name'];
    $mobile = $_POST['mobile'] ;
    $password = $_POST['password'] ;
    $cpassword = $_POST['cpassword'] ;
    $address = $_POST['address'] ;
    $photo = $_FILES['image']['name'] ;
    $tmp_name = $_FILES['image']['tmp_name'] ;
    $role = $_POST['role'];

    if ($password == $cpassword) {
        move_uploaded_file($tmp_name, "../uploads/$photo");
        $insert = mysqli_query($connect, "INSERT INTO user (name,mobile,address,password,photo,role,status,vote) VALUES ('$name','$mobile','$address','$password','$photo','$role',0,0)");

        if ($insert) {

            echo '
       <script>
       alert("Registration Successfull");
       window.location = "../";
       </script>
    ';
        } else {
            echo '
       <script>
       alert("Some Error Occured");
       window.location = "../routes/register.html";
      </script>
    ';
        }
    } else {
        echo '
       <script>
       alert("Password does not match");
       window.location = "../routes/register.html";
    </script>
    ';
    }

    }
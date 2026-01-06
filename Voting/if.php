
<?php
include("connect.php");

$name = $_POST['name'] ;
$mobile  = $_POST['mobile'] ;
$password = $_POST['password'] ;
$cpassword = $_POST['cpassword'] ;
$address = $_POST['address'] ;
$image = $_Files['name']['photo'];
$tmp_name = $_Files['tmp_name']['photo'];
$role = $_POST['role'];

$sql =  "INSERT INTO `user`.`voting project`(name,mobile,password,address,photo,role,status,votes) VALUES ('$name','$mobile','$password','$address', '$image','$role',0,0)";    



if($password == $cpassword){
  move_uploaded_file($tmp_name,"../uploads/$image");
    
  

    
    echo '
    <script>
    alert(" Registration Successfull!");
    window.location = "../";
     </script>    
    ';
    }
  



else{
    echo '
    <script>
    alert(" Confirm password does not match");
    window.location = "../routes/Register.html";
     </script>    
    ';
    }
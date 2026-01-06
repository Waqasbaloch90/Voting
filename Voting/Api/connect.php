<?php
/*
$servername = "localhost";
$username = "root";
$password = "";
$database = "project_voting"; 

$conn =   new mysqli($servername, $username,$password,$database);

if($conn->connect_error){
    die("connection failed:" . $conn->connect_error);
}
echo "connected successfully";
*/

$connect = mysqli_connect("localhost","root","","voting") or die("connection failed");

if($connect){
   // echo "Connected successfully";
}
else{
    echo "Not connected";
}

?>
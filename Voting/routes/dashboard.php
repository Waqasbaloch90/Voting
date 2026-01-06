<?php
 session_start();
 if(!isset($_SESSION['userdata'])) {
   header("location: ../");
 };
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Voting Select</title>
    <link rel="stylesheet" href="../css/stylesheet.css"
    
</head>
<body>
    <button id="backbtn"  >Back</button>
    <button id="logout"  >Logout</button>
    <h1>Online Voting System</h1>
    <hr>
    <div id="Profile"></div>
    <div id="Group"></div>
    
</body>
</html>
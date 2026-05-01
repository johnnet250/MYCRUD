<?php
include "connect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="form">
    <form action="insert.php" method="POST" >
        <h1>Applicant form</h1>
        <label for="" class="l1">Full Name</label><br>
        <input type="text" placeholder="Enter full name" class="i1" name="n"><br> 
        <label for="" class="l1">Email</label><br>
        <input type="email" placeholder="Enter email" name="e" class="i1"><br>
        <label for="" class="l1" >Password</label><br>
        <input type="password" placeholder="enter password" name="p" class="i1"><br>
        <label for="" class="l1"> Phone number</label><br>
        <input type="number" placeholder="Enter phone" maxlenght="12" class="i1" name="pa">
        <br><input type="submit" value="Create Account" name="s" class="su">


    </form>
    </div>
</body>
</html>
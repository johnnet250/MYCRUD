<?php
include "connect.php";
if(isset($_POST['s'])){
$name=$_POST['n'];
$email=$_POST['e'];
$phone=$_POST['pa'];
$id=$_GET['id'];



$update=mysqli_query($conn,"update applicant set fullname='$name',email='$email',phonenumber='$phone' where id='$id';");
if($update){
    header("location:select.php");
}
else{
    header("location:update.php");
}



}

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
    
        
        <label for="" class="l1"> Phone number</label><br>
        <input type="number" placeholder="Enter phone"  class="i1" name="pa">
        <br><input type="submit" value="Update info" name="s" class="su">


    </form>
    </div>
</body>
</html>
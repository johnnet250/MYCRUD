<?php
include "connect.php";

if(isset($_POST['s'])){
$name=$_POST['n'];
$email=$_POST['e'];
$pass=$_POST['p'];
$phone=$_POST['pa'];



$insert=mysqli_query($conn,"insert into applicant value('','$name','$email','$phone','$pass');");
if($insert){
    
   
    header("location:select.php");
}
else{
    echo " Please Try again";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account</title>
</head>
<body>
    
</body>
</html>
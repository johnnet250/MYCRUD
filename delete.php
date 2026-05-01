<?php
include "connect.php";
if(isset($_GET['id'])){
    $name=$_POST['n'];
    $email=$_POST['e'];
    $pass=$_POST['p'];
    $phone=$_POST['pa'];
    $id=$_GET['id'];

    $delete=mysqli_query($conn,"delete from applicant where id='$id';");

    if($delete){
        header("location:select.php");
    }
    else{
    }


}
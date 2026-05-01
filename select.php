<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
    <style>

      
    
            
        table,th,td{
            border-collapse:collapse;
        }
    </style>
</head>
<body>
    
    <table border='1' width="50%">
        <tr>
            <th>ID</th>
            <th>Names</th>
            <th>Email</th>
            <th>Phone number</th>
            <th colspan="2">Actions</th>

            <th>
        </tr>
        <?php
        include "connect.php";
        $select=mysqli_query($conn,"select * from applicant;");
        while($array=mysqli_fetch_array($select)){
            ?>
            <tr>
                <td><?php echo $array['id'];?></td>
                <td><?php echo $array['fullname'];?></td>
                <td><?php echo $array['email'];?></td>
                <td><?php echo $array['phonenumber'];?></td>
                <td><a href="delete.php?id=<?php echo $array['id'];?>">Delete</a></td>
                <td><a href="update.php?id=<?php echo $array['id'];?>">Change</a></td>
            </tr>
            <?php
        }
        ?>
    </table>
   
</body>
</html>
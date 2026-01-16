<?php
   include 'connection.php';
   if(isset($_POST['update'])){
    $id=$_POST['id'];
    $name=$_POST['name'];
    $gender=$_POST['gender'];
    $age=$_POST['age'];
    $email=$_POST['email'];
    $position=$_POST['position'];
    $salary=$_POST['salary'];

    $update = "UPDATE tbl_employees SET Name='$name', Gender='$gender', Age='$age', Email='$email', Position='$position', Salary='$salary' 
    WHERE ID=$id";
    $result=$con->query($update);
    if($result==TRUE){
        header('location: table.php');
    }
   }
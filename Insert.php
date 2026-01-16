<?php
include 'connection.php';
if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $gender=$_POST['gender'];
    $age=$_POST['age'];
    $email=$_POST['email'];
    $position=$_POST['position'];

    $salary=$_POST['salary'];
    $insert = "INSERT INTO tbl_employees (Name,Gender,Age,Email,Position,Salary) 
    VALUES ('$name','$gender','$age','$email','$position','$salary')";
    $execute = mysqli_query($con, $insert);
    if ($execute) {
        header('Location: table.php');
        
        exit();
    } else {
        echo 'Insert failed: ' . mysqli_error($con);
        exit();
    }
}
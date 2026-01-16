<?php
  include 'connection.php';
  if(isset($_POST['id'])){
    $id=$_POST['id'];
    $delete="DELETE FROM tbl_employees WHERE ID=$id";
    $execute=mysqli_query($con,$delete);
    if($execute){
        header('location: table.php');
    }
  }
?>
<?php
include 'SQLconnection.php';
if(isset($_POST['btnSubmit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $gender=$_POST['gender'];
    $position=$_POST['position'];
    $salary=$_POST['salary'];
    $insert="INSERT INTO tbemployee(name,email,gender,position,salary) 
    VALUES('$name','$email','$gender','$position','$salary');
    ";
    $execute=mysqli_query($conn,$insert);
    if ($execute){
        echo '<script>alert("inserted successfully")</script>';
        header("Location: SQLform.php");
    }
}
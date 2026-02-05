<?php
    include 'SQLconnection.php';
    if(isset($_POST['btnDelete'])){
        $id=$_POST['id'];
        // echo $id;
        $delete="DELETE FROM tbemployee WHERE id='$id'";
        $execute=mysqli_query($conn,$delete);
        if($execute){
            echo '<script> alert("Data Deleted Successfully") </script>';
            header("Location: SQLtable.php");
        }
    }
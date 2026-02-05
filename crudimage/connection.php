<?php
    try {
        $conn=mysqli_connect('localhost','root','','db_php');
        // echo 'success';
    } catch (Exception $e) {
        echo $e->getMessage();
    }
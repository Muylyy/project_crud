<?php
    try {
        $conn=mysqli_connect('127.0.0.1','root','','dbtest');
        // echo 'success';
    } catch (Exception $th) {
        echo $th->getMessage();
    }
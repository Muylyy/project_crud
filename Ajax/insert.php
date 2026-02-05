<?php   
    require 'conn.php';
    if(isset($_SERVER['REQUEST_METHOD'])=='POST'){
        if(!is_dir('profile')){
            mkdir('profile',0777,true);
        }
        $name=$_POST['name'];
        $gender=$_POST['gender'];
        $file=$_FILES['profile']['name'];
        $tmp_name=$_FILES['profile']['tmp_name'];
        $path='profile/'.time().'-'.$file;
        move_uploaded_file($tmp_name,$path);
        $insert="INSERT INTO tb_student (name,gender,profile) 
        VALUES ('$name','$gender','$path')";
        $ex=$conn->query($insert);
        $select="SELECT id FROM tb_student ORDER BY id DESC LIMIT 1";
        $eykorban=$conn->query($select);
        $row=mysqli_fetch_assoc($eykorban);
        echo $row['id'];
    }
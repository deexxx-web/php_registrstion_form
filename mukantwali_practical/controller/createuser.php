<?php 
require("../model/db.php");
if(isset($_POST['submit'])){
    $username=$_POST['username'];
    $password=$_POST['password'];

    $sql="INSERT INTO shopkeeper(username,password) VALUES(?,?)";
    $stmt=$conn->prepare($sql);

    if($stmt){
        $stmt->bind_param('SS',$usernsme,$password);
        if($stmt->execute()){
            header("Location:../view/login.php");
            exit();
        }else{
            echo "error in stmt";
        }
    }else{
        echo "connection Error";
        }
        $conn->close();
}

?>
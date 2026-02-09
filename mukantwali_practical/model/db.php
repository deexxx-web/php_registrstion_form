<?php
$severname="localhost";
$username="root";
$password="";
$dbname="xz_shop";

$conn=new mysqli($severname,$username,$password,$dbname);

if($conn){
    echo"Db connected";
}else{
    echo"connection error";
}
?>

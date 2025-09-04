<?php 
$serverNmae = "localhost";
$userName = "root";
$pass = "";
$dbName = "my_app";

$conn = mysqli_connect($serverNmae , $userName , $pass , $dbName);

if($conn){
    echo "The connection succeeded";
}
else{
    echo "Connection failed" . mysqli_connect_error();
}
?>
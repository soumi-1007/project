<?php
$hostname='localhost';
$username='root';
$password='';
$database='library';
$conn=mysqli_connect($hostname,$username,$password,$database);
if($conn){
    echo"Connection successful";
}
else{
    die(mysqli_error($conn));
}
?>
<?php

$host="localhost";
$user="root";
$password="";
$db="task_manager";

$conn=mysqli_connect($host,$user,$password,$db);

if(!$conn){
die("Database connection failed");
}

?>
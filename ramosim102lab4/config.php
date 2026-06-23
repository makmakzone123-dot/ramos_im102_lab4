<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "im102_lab4";

$conn = mysqli_connect($host,$user,$password,$database);

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

?>
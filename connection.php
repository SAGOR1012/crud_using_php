<?php
error_reporting(0); //do not showing any server error problem ; 
$serverName = "localhost";
$userName = "root";
$password = "";
$dbName = "simple_form_db";

$conn = mysqli_connect($serverName, $userName, $password, $dbName);
if ($conn) {
    echo "connection is ok";
} else {
    echo "connection failed" . mysqli_connect_error();
}


?>
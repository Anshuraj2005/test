<?php
$servername = "localhost";
$username = "root";
$pasword = "";
$dbname = "userinfo";
// Create Connection
$conn = new mysqli($servername, $username, $pasword, $dbname);
//check connection
if($conn->connect_error){
    die("connection failed:". $conn->connect_error);
}
?>
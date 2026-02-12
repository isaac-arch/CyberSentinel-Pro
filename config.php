<?php
$conn = new mysqli("localhost","root","","cybersentinel");
if($conn->connect_error){
    die("Database Connection Failed");
}
?>
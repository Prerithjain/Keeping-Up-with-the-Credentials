<?php
$servername = "db";        // matches DB service name in docker-compose
$username = "ctfuser";
$password = "ctfflag123";
$dbname = "ctf";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
   die("Connection failed: " . $conn->connect_error);
}
?>

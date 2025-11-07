<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "todo_db";

$conn = new mysqli($servername, $username, $password, $todo_db);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>

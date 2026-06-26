<?php
$servername = "sql110.infinityfree.com";
$username   = "if0_40031356";
$password   = "kkcO8L4EsN5PQ"; // Replace with your vPanel password
$dbname     = "if0_40031356_utmsdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$semester = $_POST['semester'];
$class = $_POST['class'];
$room = $_POST['room'];
$department = $_POST['department'];

// Insert into log table
$sql = "INSERT INTO log (semester, class, room, department) VALUES ('$semester', '$class', '$room', '$department')";
if ($conn->query($sql) === TRUE) {
  echo "success";
} else {
  echo "error: " . $conn->error;
}

$conn->close();
?>

<?php
header('Content-Type: application/json');

// Database credentials
$servername = "sql110.infinityfree.com";
$username   = "if0_40031356";
$password   = "kkcO8L4EsN5PQ"; // Replace with your actual vPanel password
$dbname     = "if0_40031356_utmsdb";

// Connect to database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "DB connection error: " . $conn->connect_error]));
}

// Get POST parameters safely
$semester   = $_POST['semester'] ?? '';
$class      = $_POST['class'] ?? '';
$department = $_POST['department'] ?? '';
$room       = $_POST['room'] ?? '';

// Prepare update query
$sql = "UPDATE students 
        SET room=? 
        WHERE semester=? AND class=? AND department=? 
          AND (room IS NULL OR room = '')";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die(json_encode(["success" => false, "message" => "Prepare failed: " . $conn->error]));
}

$stmt->bind_param("ssss", $room, $semester, $class, $department);
$stmt->execute();

echo json_encode(["success" => true]);

$stmt->close();
$conn->close();

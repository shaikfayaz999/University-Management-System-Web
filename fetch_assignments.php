<?php
// fetch_assignments.php
header('Content-Type: application/json');

// Database connection details
$servername = "sql110.infinityfree.com";
$username = "if0_40031356";
$password = "kkcO8L4EsN5PQ"; // Replace with your actual vPanel password
$dbname = "if0_40031356_utmsdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    exit(json_encode(["error" => "Database connection failed: " . $conn->connect_error]));
}

// Get parameters safely
$sem  = $_GET['semester']   ?? '';
$cls  = $_GET['class']      ?? '';
$dept = $_GET['department'] ?? '';
$room = $_GET['room']       ?? '';

// Prepare query
$stmt = $conn->prepare(
    "SELECT subject, faculty
     FROM subfac
     WHERE semester = ? AND class = ? AND department = ? AND room = ?"
);
if (!$stmt) {
    exit(json_encode(["error" => "Query prepare failed: " . $conn->error]));
}

$stmt->bind_param("ssss", $sem, $cls, $dept, $room);
$stmt->execute();
$stmt->bind_result($subject, $faculty);

$out = [];
while ($stmt->fetch()) {
    $out[] = ['subject' => $subject, 'faculty' => $faculty];
}

$stmt->close();
$conn->close();

echo json_encode($out);

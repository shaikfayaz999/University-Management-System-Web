<?php
header('Content-Type: application/json');

// Database credentials
$servername = "sql110.infinityfree.com";
$username   = "if0_40031356";
$password   = "kkcO8L4EsN5PQ"; // Replace with your actual vPanel password
$dbname     = "if0_40031356_utmsdb";

// Connect to database
$mysqli = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "DB connection failed: " . $mysqli->connect_error]);
    exit;
}

// Get GET parameters safely
$sem   = $_GET['semester']   ?? '';
$cls   = $_GET['class']      ?? '';
$room  = $_GET['room']       ?? '';
$dept  = $_GET['department'] ?? '';

// Prepare SQL
$sql = "SELECT day, time_slot, subject, faculty, two_sections 
        FROM timetable
        WHERE semester = ?
          AND class = ?
          AND room = ?
          AND department = ?";

$stmt = $mysqli->prepare($sql);
if (!$stmt) {
    echo json_encode(["error" => "Prepare failed: " . $mysqli->error]);
    exit;
}

$stmt->bind_param("ssss", $sem, $cls, $room, $dept);
$stmt->execute();
$res = $stmt->get_result();

$out = [];
while ($row = $res->fetch_assoc()) {
    $out[] = $row;
}

$stmt->close();
$mysqli->close();

echo json_encode($out);

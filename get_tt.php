<?php
header('Content-Type: application/json');

// Database credentials
$servername = "sql110.infinityfree.com";
$username   = "if0_40031356";
$password   = "kkcO8L4EsN5PQ";
$dbname     = "if0_40031356_utmsdb";

// Connect to database
$mysqli = new mysqli($servername, $username, $password, $dbname);
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "DB connection failed: " . $mysqli->connect_error]);
    exit;
}

// Check if faculty parameter exists
if (!isset($_GET['faculty']) || empty(trim($_GET['faculty']))) {
    echo json_encode(['error' => 'Faculty name is required']);
    exit;
}

$faculty = trim($_GET['faculty']);

// Prepare SQL to fetch timetable for the faculty
$sql = "SELECT day, time_slot AS time, subject, semester, class AS section, room 
        FROM timetable 
        WHERE faculty = ? 
        ORDER BY FIELD(day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'), time_slot";

$stmt = $mysqli->prepare($sql);
if (!$stmt) {
    echo json_encode(["error" => "Prepare failed: " . $mysqli->error]);
    exit;
}

$stmt->bind_param("s", $faculty);
$stmt->execute();
$res = $stmt->get_result();

$out = [];
while ($row = $res->fetch_assoc()) {
    $out[] = $row;
}

$stmt->close();
$mysqli->close();

echo json_encode($out);

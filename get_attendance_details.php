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
    exit(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Get GET parameters safely
$rollnumber = $_GET['rollnumber'] ?? '';
$subject    = $_GET['subject'] ?? '';
$faculty    = $_GET['faculty'] ?? '';

$sql = "
    SELECT date, attendance_status
    FROM attendance
    WHERE roll_no = ? AND subject = ? AND faculty = ?
    ORDER BY date ASC
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    exit(json_encode(["error" => "Prepare failed: " . $conn->error]));
}

$stmt->bind_param("sss", $rollnumber, $subject, $faculty);
$stmt->execute();
$result = $stmt->get_result();

$details = [];
while ($row = $result->fetch_assoc()) {
    $details[] = [
        'date'              => date("d-m-Y", strtotime($row['date'])),
        'attendance_status' => $row['attendance_status']
    ];
}

$stmt->close();
$conn->close();

echo json_encode($details);

<?php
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
    exit(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Get GET parameters safely
$faculty   = $_GET['faculty_name'] ?? '';
$semester  = $_GET['semester'] ?? '';
$section   = $_GET['section'] ?? '';
$subject   = $_GET['subject'] ?? '';

// Prepare SQL
$sql = "SELECT student_roll, student_name, classes_attended, total_classes,
               ROUND((classes_attended / total_classes) * 100, 2) AS percentage
        FROM attendance
        WHERE faculty = ? AND semester = ? AND section = ? AND subject = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    exit(json_encode(["error" => "Prepare failed: " . $conn->error]));
}

// Bind parameters
$stmt->bind_param("ssss", $faculty, $semester, $section, $subject);
$stmt->execute();

// Get result
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

$stmt->close();
$conn->close();

echo json_encode($data);

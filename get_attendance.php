<?php
header('Content-Type: application/json');

// Database credentials
$servername = "sql110.infinityfree.com";
$username = "if0_40031356";
$password = "kkcO8L4EsN5PQ"; // Replace with your actual vPanel password
$dbname = "if0_40031356_utmsdb";

// Connect to database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    exit(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Get GET parameter safely
$rollnumber = $_GET['rollnumber'] ?? '';

$sql = "
    SELECT 
        subject,
        faculty,
        COUNT(*) AS total_classes,
        SUM(CASE WHEN attendance_status = 'present' THEN 1 ELSE 0 END) AS classes_attended
    FROM attendance
    WHERE roll_no = ?
    GROUP BY subject, faculty
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    exit(json_encode(["error" => "Prepare failed: " . $conn->error]));
}

$stmt->bind_param("s", $rollnumber);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $percentage = $row['total_classes'] > 0
        ? round(($row['classes_attended'] / $row['total_classes']) * 100, 2)
        : 0;

    $data[] = [
        'subject' => $row['subject'],
        'faculty' => $row['faculty'],
        'total_classes' => $row['total_classes'],
        'classes_attended' => $row['classes_attended'],
        'percentage' => $percentage
    ];
}

$stmt->close();
$conn->close();

echo json_encode($data);

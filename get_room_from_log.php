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

// Get GET parameters safely
$semester = $_GET['semester'] ?? '';
$class    = $_GET['class'] ?? '';

$sql = "SELECT room FROM log WHERE semester=? AND class=?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die(json_encode(["success" => false, "message" => "Query prepare error: " . $conn->error]));
}

$stmt->bind_param("ss", $semester, $class);
$stmt->execute();
$result = $stmt->get_result();

$response = ["room" => null];
if ($row = $result->fetch_assoc()) {
    $response["room"] = $row["room"];
}

$stmt->close();
$conn->close();

echo json_encode($response);

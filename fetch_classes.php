<?php
$servername = "sql110.infinityfree.com";
$username = "if0_40031356";
$password = "kkcO8L4EsN5PQ"; // Replace with your actual vPanel password
$dbname = "if0_40031356_utmsdb";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$semester = $_GET['semester'] ?? '';
$section = $_GET['section'] ?? '';

$sql = "SELECT * FROM class WHERE semester = ? AND section = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $semester, $section);
$stmt->execute();

$result = $stmt->get_result();
$rows = [];

while ($row = $result->fetch_assoc()) {
  $rows[] = $row;
}

echo json_encode($rows);

$stmt->close();
$conn->close();
?>

<?php
header('Content-Type: application/json');

// Database credentials
$servername = "sql110.infinityfree.com";
$username   = "if0_40031356";
$password   = "kkcO8L4EsN5PQ";
$dbname     = "if0_40031356_utmsdb";

// Create database connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "DB connection error: " . $conn->connect_error]));
}

// Get parameters safely
$semester   = $_GET['semester'] ?? '';
$class      = $_GET['class'] ?? '';
$room       = $_GET['room'] ?? '';
$department = $_GET['department'] ?? '';

// Step 1 — Fetch room for semester and class
$sqlRoom = "SELECT room FROM log WHERE semester=? AND class=? LIMIT 1";
$stmtRoom = $conn->prepare($sqlRoom);
if (!$stmtRoom) {
    die(json_encode(["status" => "error", "message" => "Query prepare error: " . $conn->error]));
}
$stmtRoom->bind_param("ss", $semester, $class);
$stmtRoom->execute();
$resultRoom = $stmtRoom->get_result();

$response = ["status" => "error", "room" => null, "start_date" => null, "subjects" => []];
if ($row = $resultRoom->fetch_assoc()) {
    $response["room"] = $row["room"];
}
$stmtRoom->close();
// Step 2 — Fetch semester start date
$sqlDate = "SELECT start_date FROM semester_dates WHERE semester=? AND class=? AND room=? AND department=? LIMIT 1";
$stmtDate = $conn->prepare($sqlDate);
if ($stmtDate) {
    $stmtDate->bind_param("ssss", $semester, $class, $response["room"], $department);
    $stmtDate->execute();
    $resultDate = $stmtDate->get_result();
    if ($rowDate = $resultDate->fetch_assoc()) {
        $response["status"] = "success";
        $response["start_date"] = $rowDate['start_date']; // RETURN RAW DATE
    } else {
        $response["status"] = "not_found";
    }
    $stmtDate->close();
}
// Step 3 — Fetch subjects
$sqlSubjects = "SELECT subject FROM subfac WHERE semester=? AND class=? AND room=? AND department=?";
$stmtSubjects = $conn->prepare($sqlSubjects);
if ($stmtSubjects) {
    $stmtSubjects->bind_param("ssss", $semester, $class, $response["room"], $department);
    $stmtSubjects->execute();
    $resultSubjects = $stmtSubjects->get_result();
    while ($row = $resultSubjects->fetch_assoc()) {
        $response["subjects"][] = $row['subject'];
    }
    $stmtSubjects->close();
}

$conn->close();

// Return ONE JSON object
echo json_encode($response);
?>

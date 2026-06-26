<?php
header('Content-Type: application/json');

// Database credentials
$servername = "sql110.infinityfree.com";
$username   = "if0_40031356";
$password   = "kkcO8L4EsN5PQ";
$dbname     = "if0_40031356_utmsdb";

// Create database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "DB connection error: " . $conn->connect_error]));
}

// Get query parameters
$faculty    = $_GET['name'] ?? '';
$semester   = $_GET['semester'] ?? '';
$class      = $_GET['class'] ?? '';
$department = $_GET['department'] ?? '';

// Prepare response
$response = [
    "status"     => "error",
    "room"       => null,
    "start_date" => null,
    "subject"    => null
];

// Step 1 — Fetch room
$sqlRoom = "SELECT room FROM log WHERE semester=? AND class=? LIMIT 1";
$stmtRoom = $conn->prepare($sqlRoom);
if ($stmtRoom) {
    $stmtRoom->bind_param("ss", $semester, $class);
    $stmtRoom->execute();
    $resultRoom = $stmtRoom->get_result();
    if ($row = $resultRoom->fetch_assoc()) {
        $response["room"] = $row["room"];
    }
    $stmtRoom->close();
}

// Step 2 — Fetch semester start date
if ($response["room"]) {
    $sqlDate = "SELECT start_date FROM semester_dates WHERE semester=? AND class=? AND room=? AND department=? LIMIT 1";
    $stmtDate = $conn->prepare($sqlDate);
    if ($stmtDate) {
        $stmtDate->bind_param("ssss", $semester, $class, $response["room"], $department);
        $stmtDate->execute();
        $resultDate = $stmtDate->get_result();
        if ($rowDate = $resultDate->fetch_assoc()) {
            $response["start_date"] = date("d/m/Y", strtotime($rowDate['start_date']));
        }
        $stmtDate->close();
    }
}

// Step 3 — Fetch subject
$sqlSub = "SELECT subject FROM subfac WHERE faculty = ? AND semester = ? AND class = ? LIMIT 1";
$stmtSub = $conn->prepare($sqlSub);
if ($stmtSub) {
    $stmtSub->bind_param("sss", $faculty, $semester, $class);
    $stmtSub->execute();
    $resultSub = $stmtSub->get_result();
    if ($rowSub = $resultSub->fetch_assoc()) {
        $response["subject"] = str_replace(" ", "-", $rowSub["subject"]);
        $response["status"] = "success";
    } else {
        $response["status"] = "not_found";
    }
    $stmtSub->close();
}

$conn->close();
echo json_encode($response);
?>

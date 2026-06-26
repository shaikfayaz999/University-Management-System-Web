 
<?php
header('Content-Type: application/json');

// Database credentials
$servername = "sql110.infinityfree.com";
$username   = "if0_40031356";
$password   = "kkcO8L4EsN5PQ"; // Replace with your actual vPanel password
$dbname     = "if0_40031356_utmsdb";

// Create database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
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

$response = ["room" => null];
if ($row = $resultRoom->fetch_assoc()) {
    $response["room"] = $row["room"];
}
$stmtRoom->close();

// Step 2 — Fetch semester start date
$sqlDate = "SELECT start_date FROM semester_dates WHERE semester=? AND class=? AND room=? AND department=? LIMIT 1";
$stmtDate = $conn->prepare($sqlDate);

if (!$stmtDate) {
    die(json_encode(["status" => "error", "message" => "Query prepare error: " . $conn->error]));
}

$stmtDate->bind_param("ssss", $semester, $class, $response["room"], $department);
$stmtDate->execute();
$resultDate = $stmtDate->get_result();

if ($rowDate = $resultDate->fetch_assoc()) {
    $formattedDate = date("d/m/Y", strtotime($rowDate['start_date']));
    $response["status"] = "success";
    $response["start_date"] = $formattedDate;
} else {
    $response["status"] = "not_found";
}

$stmtDate->close();
$conn->close();

echo json_encode($response);

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB connection failed"]);
    exit;
}

$semester = $_GET['semester'] ?? '';
$class = $_GET['class'] ?? '';
$room = $_GET['room'] ?? '';
$department = $_GET['department'] ?? '';

if (!$semester || !$class || !$room || !$department) {
    echo json_encode(["status" => "error", "message" => "Missing parameters"]);
    exit;
}

$sql = "SELECT start_date, end_date FROM semester_dates WHERE semester=? AND class=? AND room=? AND department=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $semester, $class, $room, $department);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode(["status" => "success", "start_date" => $row['start_date'], "end_date" => $row['end_date']]);
} else {
    echo json_encode(["status" => "empty"]);
}

$conn->close();
?>

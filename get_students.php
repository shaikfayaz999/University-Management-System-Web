 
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

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get parameters from the query string
$semester = $_GET['semester'] ?? '';
$section = $_GET['section'] ?? '';
$subject = $_GET['subject'] ?? '';
$faculty = $_GET['faculty'] ?? '';

// Prepare and execute query
$sql = "SELECT * FROM students WHERE semester = ? AND section = ? AND subject = ? AND faculty = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $semester, $section, $subject, $faculty);
$stmt->execute();
$result = $stmt->get_result();
$students = [];

while ($row = $result->fetch_assoc()) {
  $students[] = $row;
}

header('Content-Type: application/json');
echo json_encode($students);

$stmt->close();
$conn->close();
?>
                  
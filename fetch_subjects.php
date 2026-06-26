<?php
// Database connection
$servername = "sql110.infinityfree.com";
$username = "if0_40031356";
$password = "kkcO8L4EsN5PQ"; // Replace with your actual vPanel password
$dbname = "if0_40031356_utmsdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get query parameters
$semester = isset($_GET['semester']) ? $_GET['semester'] : '';
$class = isset($_GET['class']) ? $_GET['class'] : ''; 
$department = isset($_GET['department']) ? $_GET['department'] : '';
$room = isset($_GET['room']) ? $_GET['room'] : '';

// SQL query to fetch subjects based on parameters
$query = "
    SELECT subject_name
    FROM subjects
    WHERE semester = ? 
    AND class = ?
    AND department = ?
    AND room = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param('ssss', $semester, $class, $department, $room);
$stmt->execute();
$result = $stmt->get_result();

$subjects = [];
while ($row = $result->fetch_assoc()) {
    $subjects[] = $row['subject_name'];
}

// Return subjects as JSON
echo json_encode($subjects);

// Close the database connection
$stmt->close();
$conn->close();
?>

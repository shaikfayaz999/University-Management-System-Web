<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "sql110.infinityfree.com";
$username   = "if0_40031356";
$password   = "kkcO8L4EsN5PQ";
$dbname     = "if0_40031356_utmsdb";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['success'=>false,'message'=>"Connection failed: " . $conn->connect_error]));
}

// Read raw JSON
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    die(json_encode(['success'=>false,'message'=>'No data received']));
}

$faculty  = $input['faculty'] ?? '';
$semester = $input['semester'] ?? '';
$class    = $input['class'] ?? '';
$subject  = $input['subject'] ?? '';
$date     = $input['date'] ?? '';
$attendanceList = $input['attendance'] ?? [];

if (!$faculty || !$semester || !$class || !$subject || !$date || empty($attendanceList)) {
    die(json_encode(['success'=>false,'message'=>'Missing parameters']));
}

$successCount = 0;
$failedCount = 0;

foreach($attendanceList as $student){
    $roll = $student['roll'] ?? '';
    $name = $student['name'] ?? '';
    $status = $student['attendance'] ?? '';

    if (!$roll || !$name || !$status) { $failedCount++; continue; }

    // Check if record exists
    $check = $conn->prepare("SELECT * FROM attendance WHERE roll_no=? AND date=? AND subject=?");
    $check->bind_param("sss", $roll, $date, $subject);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE attendance SET attendance_status=? WHERE roll_no=? AND date=? AND subject=?");
        $stmt->bind_param("ssss", $status, $roll, $date, $subject);
    } else {
        $stmt = $conn->prepare("INSERT INTO attendance (student_name, roll_no, attendance_status, date, subject, faculty, semester, class) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssssssss", $name, $roll, $status, $date, $subject, $faculty, $semester, $class);
    }

    if($stmt->execute()) $successCount++;
    else $failedCount++;

    $stmt->close();
    $check->close();
}

$conn->close();

// Send JSON response
if ($failedCount === 0) {
    echo json_encode(['success'=>true]);
} elseif ($successCount > 0) {
    echo json_encode(['partial'=>true,'failedCount'=>$failedCount]);
} else {
    echo json_encode(['success'=>false,'message'=>'Failed to save attendance']);
}
?>

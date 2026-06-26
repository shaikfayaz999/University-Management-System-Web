<?php
// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

include 'db_connect.php';

// Read incoming JSON from frontend
$input = json_decode(file_get_contents("php://input"), true);

if (!$input || empty($input['photo'])) {
    echo json_encode(["status" => "error", "message" => "No photo received"]);
    exit;
}

$photoData = $input['photo'];
$subject = $input['subject'] ?? '';
$faculty = $input['faculty'] ?? '';
$semester = $input['semester'] ?? '';
$class = $input['class'] ?? '';
$date = date('Y-m-d');

// Convert base64 to image
$photoData = str_replace('data:image/jpeg;base64,', '', $photoData);
$photoData = str_replace(' ', '+', $photoData);
$photoBinary = base64_decode($photoData);

$tempFile = "temp_classroom.jpg";
file_put_contents($tempFile, $photoBinary);

// --- Send image to Flask Face Recognition API ---
$curl = curl_init();

$postFields = [
    "photo" => new CURLFile(realpath($tempFile), "image/jpeg", "classroom.jpg")
];

curl_setopt_array($curl, [
    CURLOPT_URL => "https://c8a8b266-1c3e-49d9-ad91-73bfa81a10d1-00-171p0cteur3cp.sisko.replit.dev/recognize_faces",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $postFields,
    CURLOPT_SSL_VERIFYPEER => false
]);

$response = curl_exec($curl);
$error = curl_error($curl);
curl_close($curl);

if ($error) {
    echo json_encode(["status" => "error", "message" => "Flask server error: $error"]);
    exit;
}

$data = json_decode($response, true);
if (!$data || $data['status'] != 'success') {
    echo json_encode(["status" => "error", "message" => "Recognition failed or no faces found"]);
    exit;
}

$recognized = $data['recognized_students'] ?? [];

// --- Mark attendance in MySQL ---
if (!empty($recognized)) {
    foreach ($recognized as $rollnumber) {
        $sql = "INSERT INTO attendance (rollnumber, subject, faculty, semester, class, date, status)
                VALUES (?, ?, ?, ?, ?, ?, 'Present')
                ON DUPLICATE KEY UPDATE status='Present'";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $rollnumber, $subject, $faculty, $semester, $class, $date);
        $stmt->execute();
    }

    echo json_encode([
        "status" => "success",
        "recognized" => $recognized,
        "message" => "Attendance marked successfully"
    ]);
} else {
    echo json_encode(["status" => "success", "recognized" => [], "message" => "No students recognized"]);
}

// Delete temp photo
if (file_exists($tempFile)) unlink($tempFile);
?>

<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo "<script>alert('Invalid request.'); window.location.href='stusignin.html';</script>";
    exit;
}

// --- Retrieve and clean inputs ---
$name = trim($_POST['name'] ?? '');
$rollnumber = strtolower(trim($_POST['rollnumber'] ?? ''));
$email = strtolower(trim($_POST['email'] ?? ''));
$passwordRaw = $_POST['password'] ?? '';
$department = trim($_POST['department'] ?? '');
$course = trim($_POST['course'] ?? '');
$year_sem = trim($_POST['year_sem'] ?? '');

// --- Validation ---
if (empty($name) || empty($rollnumber) || empty($email) || empty($passwordRaw) ||
    empty($department) || empty($course) || empty($year_sem)) {
    echo "<script>alert('Please fill in all required fields.'); window.location.href='stusignin.html';</script>";
    exit;
}

// --- Hash password ---
$password = password_hash($passwordRaw, PASSWORD_BCRYPT);

// --- Check for existing student ---
$check_query = "SELECT * FROM student WHERE LOWER(TRIM(rollnumber)) = ? OR LOWER(TRIM(email)) = ?";
$stmt = $conn->prepare($check_query);
$stmt->bind_param("ss", $rollnumber, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('Roll number or email already registered.'); window.location.href='stusignin.html';</script>";
    exit;
}

// --- Handle uploaded photos ---
$photoPaths = [];
if (!empty($_FILES['photos']['name'][0])) {
    $uploadDir = "uploads/students/{$rollnumber}/";
    if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

    foreach ($_FILES['photos']['name'] as $key => $nameFile) {
        $filename = time() . "_" . basename($nameFile);
        $targetFile = $uploadDir . $filename;

        if (is_uploaded_file($_FILES['photos']['tmp_name'][$key])) {
            if (move_uploaded_file($_FILES['photos']['tmp_name'][$key], $targetFile)) {
                $photoPaths[] = $targetFile;
            } else {
                error_log("Failed to move file: $targetFile");
            }
        }
    }
}

$photoPathsJson = json_encode($photoPaths);

// --- Insert student ---
$sql = "INSERT INTO student (name, rollnumber, email, password, department, course, year_sem, photos)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssss", $name, $rollnumber, $email, $password, $department, $course, $year_sem, $photoPathsJson);

if (!$stmt->execute()) {
    echo "<script>alert('Database insert failed.'); window.location.href='stusignin.html';</script>";
    exit;
}

// --- Send data to Flask embedding server ---
$curl = curl_init();
$postFields = ["rollnumber" => $rollnumber];

// Attach photos
foreach ($photoPaths as $filePath) {
    $realPath = realpath($filePath);
    if ($realPath && file_exists($realPath)) {
        $postFields["photos[]"] = new CURLFile(
            $realPath,
            mime_content_type($realPath),
            basename($realPath)
        );
    }
}

curl_setopt_array($curl, [
    CURLOPT_URL => "https://c8a8b266-1c3e-49d9-ad91-73bfa81a10d1-00-171p0cteur3cp.sisko.replit.dev/generate_embeddings",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $postFields,
    CURLOPT_SSL_VERIFYPEER => false
]);

$response = curl_exec($curl);
$error = curl_error($curl);
$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);

// --- Log response ---
file_put_contents("curl_debug.log", "HTTP: $http_code\nError: $error\nResponse: $response\n", FILE_APPEND);

// --- Redirect user ---
if ($error) {
    echo "<script>alert('Signup success, but embedding generation failed: $error'); window.location.href='stu1.html?name={$name}&rollnumber={$rollnumber}&department={$department}';</script>";
} else {
    $respData = json_decode($response, true);
    if (isset($respData['status']) && $respData['status'] === "success") {
        echo "<script>alert('Signup successful and embeddings generated!'); window.location.href='stu1.html?name={$name}&rollnumber={$rollnumber}&department={$department}';</script>";
    } else {
        echo "<script>alert('Signup success, but embedding generation failed.'); window.location.href='stu1.html?name={$name}&rollnumber={$rollnumber}&department={$department}';</script>";
    }
}
?>

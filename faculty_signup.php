<?php
// --- Database connection ---
$servername = "sql110.infinityfree.com";
$username = "if0_40031356";
$password = "kkcO8L4EsN5PQ"; // your InfinityFree password
$dbname = "if0_40031356_utmsdb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = strtolower(trim($_POST['email']));
    $department = htmlspecialchars(trim($_POST['department']));
    $password = $_POST['password'];

    // --- Validation ---
    if (empty($name) || empty($email) || empty($department) || empty($password)) {
        echo "<script>alert('All fields are required.'); window.location.href='facsignin.html';</script>";
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format.'); window.location.href='facsignin.html';</script>";
        exit();
    }

    // --- Check if already registered ---
    $checkStmt = $conn->prepare("SELECT email FROM faculty WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        echo "<script>alert('Email already registered!'); window.location.href='facsignin.html';</script>";
        exit();
    }
    $checkStmt->close();

    // --- Insert new faculty ---
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    $insertStmt = $conn->prepare("INSERT INTO faculty (name, email, department, password) VALUES (?, ?, ?, ?)");
    $insertStmt->bind_param("ssss", $name, $email, $department, $hashedPassword);

    if ($insertStmt->execute()) {
        // Redirect with parameters
        $encodedName = urlencode($name);
        $encodedDept = urlencode($department);
        $encodedEmail = urlencode($email);

        header("Location: staff1.html?name={$encodedName}&department={$encodedDept}&faculty_id={$encodedEmail}");
        exit();
    } else {
        error_log("Insert error: " . $insertStmt->error);
        echo "<script>alert('Something went wrong. Please try again later.'); window.location.href='facsignin.html';</script>";
        exit();
    }

    $insertStmt->close();
}

$conn->close();
?>

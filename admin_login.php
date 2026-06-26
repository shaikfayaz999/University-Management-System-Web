<?php
session_start();

// Debugging (remove after testing)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB credentials
$servername = "sql110.infinityfree.com";
$username   = "if0_40031356";
$password   = "kkcO8L4EsN5PQ"; 
$dbname     = "if0_40031356_utmsdb";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = strtolower(trim($_POST["email"] ?? ''));
    $passwordInput = $_POST["password"] ?? '';

    if (empty($email) || empty($passwordInput)) {
        echo "<script>alert('Please enter both email and password!'); window.location.href='adlogin.html';</script>";
        exit();
    }

    // ✅ Use prepared statement
    $stmt = $conn->prepare("SELECT * FROM admin WHERE LOWER(email) = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // If your DB stores plain text passwords, replace password_verify with ===
        if (password_verify($passwordInput, $row["password"])) {
            $_SESSION["admin"] = $row["name"];

            $encodedName = urlencode($row["name"]);
            $encodedDept = urlencode($row["department"]);
            header("Location: hodlog.html?name=$encodedName&department=$encodedDept");
            exit();
        } else {
            echo "<script>alert('Incorrect password!'); window.location.href='adlogin.html';</script>";
            exit();
        }
    } else {
        echo "<script>alert('No user found with this email!'); window.location.href='adlogin.html';</script>";
        exit();
    }
}
?>

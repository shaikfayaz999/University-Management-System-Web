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

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];

    // Fetch faculty info
    $stmt = $conn->prepare("SELECT name, email, department, password FROM faculty WHERE LOWER(email) = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($name, $faculty_email, $department, $hashedPassword);

    if ($stmt->num_rows > 0) {
        $stmt->fetch();
        if (password_verify($password, $hashedPassword)) {
            // Store session info
            $_SESSION['faculty_email'] = $faculty_email;
            $_SESSION['faculty_name'] = $name;
            $_SESSION['faculty_department'] = $department;

            // Redirect with query parameters
            $encodedName = urlencode($name);
            $encodedDept = urlencode($department);
            $encodedEmail = urlencode($faculty_email);

            header("Location: staff1.html?name={$encodedName}&department={$encodedDept}&faculty_id={$encodedEmail}");
            exit();
        } else {
            echo "<script>alert('Incorrect password.'); window.location.href='faclogin.html';</script>";
            exit();
        }
    } else {
        echo "<script>alert('No account found with this email.'); window.location.href='faclogin.html';</script>";
        exit();
    }

    $stmt->close();
}

$conn->close();
?>

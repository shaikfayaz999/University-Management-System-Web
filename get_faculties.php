<?php
// Database connection details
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

// Fetch faculty names
$sql = "SELECT name FROM faculty";
$result = $conn->query($sql);

$faculties = [];
if ($result->num_rows > 0) {
    // Fetch all faculty names into an array
    while ($row = $result->fetch_assoc()) {
        $faculties[] = $row['name'];
    }
}

// Return the list of faculties as JSON
echo json_encode($faculties);

// Close the connection
$conn->close();
?>

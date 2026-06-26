<?php
$data = json_decode(file_get_contents("php://input"), true);
$image = $data['photo'];
$name = $data['name'];
$semester = $data['semester'];
$class = $data['class'];
$subject = $data['subject'];
$date = $data['date'];

$img = str_replace('data:image/jpeg;base64,', '', $image);
$img = str_replace(' ', '+', $img);
$imageData = base64_decode($img);

$filePath = "uploads/attendance.jpg";
file_put_contents($filePath, $imageData);

// Call Python script for face detection
$command = escapeshellcmd("python3 detect_faces.py $filePath $semester $class $subject $date");
$output = shell_exec($command);

echo $output; // Expect JSON {"success":true,"present":["student1","student2"],"message":"Attendance marked"}
?>

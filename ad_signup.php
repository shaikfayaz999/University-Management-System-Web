<?php
header("Content-Type: application/json");

$conn = mysqli_connect(
    "sql110.infinityfree.com",
    "if0_40031356",
    "kkcO8L4EsN5PQ",
    "if0_40031356_utmsdb"
);

if (!$conn) {
    echo json_encode(["status"=>"error","message"=>"DB error"]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $department = $_POST["department"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if ($password !== $confirm) {
        echo json_encode(["status"=>"error","message"=>"Passwords do not match"]);
        exit();
    }

    $emailCheck = mysqli_query($conn,"SELECT id FROM admin WHERE email='$email'");
    if (mysqli_num_rows($emailCheck) > 0) {
        echo json_encode(["status"=>"error","message"=>"Email exists"]);
        exit();
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);

    $insert = mysqli_query(
        $conn,
        "INSERT INTO admin (name,email,department,password)
         VALUES ('$name','$email','$department','$hash')"
    );

    if ($insert) {
        echo json_encode([
            "status"=>"success",
            "name"=>$name,
            "department"=>$department
        ]);
    } else {
        echo json_encode(["status"=>"error","message"=>"Insert failed"]);
    }
}
?>

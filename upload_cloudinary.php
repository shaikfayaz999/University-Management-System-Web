<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ========================
// Cloudinary credentials
// ========================
$cloud_name = "dum0adiy6";
$api_key = "832117724476387";
$api_secret = "QS8gFyxOmFzdrUV_CpQC01N_IwA";
$url = "https://api.cloudinary.com/v1_1/$cloud_name/image/upload";

// ========================
// Database connection
// ========================
$servername = "sql110.infinityfree.com";
$username   = "if0_40031356";
$password   = "kkcO8L4EsN5PQ";
$dbname     = "if0_40031356_utmsdb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// ========================
// Upload image
// ========================
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $image = $_FILES['image']['tmp_name'];
    $timestamp = time();

    $signature = sha1("timestamp=$timestamp$api_secret");

    $post = [
        'file' => new CURLFile($image),
        'api_key' => $api_key,
        'timestamp' => $timestamp,
        'signature' => $signature
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post);

    $response = curl_exec($ch);

    if ($response === false) {
        echo "CURL Error: " . curl_error($ch);
        curl_close($ch);
        exit;
    }

    curl_close($ch);

    $data = json_decode($response, true);

    if (isset($data['secure_url'])) {
        $image_url = $data['secure_url'];

        $stmt = $conn->prepare("INSERT INTO uploads (image_url) VALUES (?)");
        $stmt->bind_param("s", $image_url);
        $stmt->execute();
        $stmt->close();

        echo "<h3>✅ Upload successful!</h3>";
        echo "<img src='$image_url' width='250' style='border-radius:10px;'><br>";
        echo "<p>Image URL stored in database successfully.</p>";
    } else {
        echo "<p>❌ Upload failed. Response:</p><pre>";
        print_r($data);
        echo "</pre>";
    }
} else {
    echo "<p>No image selected or upload error.</p>";
}
?>

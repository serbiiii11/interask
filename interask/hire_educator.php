<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sadproj";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    die("You must be logged in to hire an Educator.");
}

$student_id = $_SESSION["user_id"];
$educator_id = isset($_GET["educator_id"]) ? intval($_GET["educator_id"]) : 0;

// Validate input
if ($educator_id <= 0) {
    die("Invalid educator selection.");
}

// Check if already hired
$check_sql = "SELECT * FROM hired_educator WHERE student_id = ? AND educator_id = ?";
$stmt = $conn->prepare($check_sql);
$stmt->bind_param("ii", $student_id, $educator_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('You have already hired this educator!'); window.location.href='educator_list.php';</script>";
} else {
    // Insert hire record
    $insert_sql = "INSERT INTO hired_educator (student_id, educator_id, hired_at) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("ii", $student_id, $educator_id);
    if ($stmt->execute()) {
        echo "<script>alert('Educator hired successfully!'); window.location.href='upload_document.php?educator_id=$educator_id';</script>";
    } else {
        echo "Error hiring educator: " . $stmt->error;
    }
}

$stmt->close();
$conn->close();
?>

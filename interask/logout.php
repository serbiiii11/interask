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

//  Set Online Status to 0 Before Logout
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("UPDATE userss SET is_online = 0 WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $stmt->close();
}

//Destroy Session
session_destroy();
header("Location: login.php");
exit();
?>

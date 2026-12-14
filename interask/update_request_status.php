<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sadproj";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'error' => 'Connection failed']));
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die(json_encode(['success' => false, 'error' => 'Unauthorized']));
}

$data = json_decode(file_get_contents('php://input'), true);
$request_id = $data['request_id'];
$status = $data['status'];
$decline_reason = $data['decline_reason'] ?? '';

// Update request status
if ($status === 'Declined') {
    $sql = "UPDATE requests SET status = ?, decline_reason = ? WHERE id = ? AND educator_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssii", $status, $decline_reason, $request_id, $_SESSION['user_id']);
} else {
    $sql = "UPDATE requests SET status = ? WHERE id = ? AND educator_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $status, $request_id, $_SESSION['user_id']);
}

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $conn->error]);
}

$stmt->close();
$conn->close();
?>
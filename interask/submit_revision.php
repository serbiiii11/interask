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

// Check if user is logged in as educator
if (!isset($_SESSION['user_id']) || $_SESSION['user_as'] !== 'Educator') {
    die(json_encode(['success' => false, 'error' => 'Unauthorized']));
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $request_id = $_POST['request_id'];
    $revision_comment = $_POST['revision_comment'];

    if (isset($_FILES['revision_file']) && $_FILES['revision_file']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_name = uniqid() . '_' . basename($_FILES['revision_file']['name']);
        $file_path = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['revision_file']['tmp_name'], $file_path)) {
            // Update request with revision details
            $sql = "UPDATE requests SET revision_file_path = ?, revision_comment = ?, status = 'Completed' WHERE id = ? AND educator_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssii", $file_path, $revision_comment, $request_id, $_SESSION['user_id']);

            if ($stmt->execute()) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Database error']);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'error' => 'File upload failed']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'No file uploaded']);
    }
}

$conn->close();
?>
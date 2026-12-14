<?php
ob_start();
error_reporting(0);
header('Content-Type: application/json');

session_start();
require 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized access']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_POST;

if (!$input) {
    echo json_encode(['success' => false, 'error' => 'Invalid input data']);
    exit;
}

$request_id = (int)($input['request_id'] ?? 0);
$rating = (int)($input['rating'] ?? 0);
$feedback = trim($input['feedback'] ?? '');

if ($request_id < 1 || $rating < 1 || $rating > 10) {
    echo json_encode(['success' => false, 'error' => 'Invalid rating value']);
    exit;
}

try {
    $conn->begin_transaction();

    // 1. Get document_id from the request
    $stmt = $conn->prepare("SELECT document_id FROM requests WHERE id = ? AND student_id = ?");
    $stmt->bind_param("ii", $request_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Request not found or not yours");
    }
    
    $request = $result->fetch_assoc();
    $document_id = $request['document_id'];
    
    if (empty($document_id)) {
        throw new Exception("Document ID not found for this request");
    }

    // 2. Check for existing rating
    $stmt = $conn->prepare("SELECT id FROM ratings WHERE document_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $document_id, $_SESSION['user_id']);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows > 0) {
        throw new Exception("You've already rated this revision");
    }

    // 3. Insert new rating
    $stmt = $conn->prepare("INSERT INTO ratings (document_id, user_id, rating, comment, service_type) VALUES (?, ?, ?, ?, 'revision')");
    $stmt->bind_param("iiis", $document_id, $_SESSION['user_id'], $rating, $feedback);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to save rating: " . $conn->error);
    }

    // 4. Update request with rating
    $stmt = $conn->prepare("UPDATE requests SET student_rating = ?, student_feedback = ? WHERE id = ?");
    $stmt->bind_param("isi", $rating, $feedback, $request_id);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to update request: " . $conn->error);
    }

    // Calculate payment
    $payment = 150 + ($rating * 5);

    $conn->commit();
    echo json_encode([
        'success' => true,
        'message' => 'Rating submitted successfully',
        'payment' => $payment
    ]);

} catch (Exception $e) {
    if (isset($conn)) $conn->rollback();
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

ob_end_flush();
exit;
?>
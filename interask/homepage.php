<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sadproj";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Verify user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Get user role from session
$user_role = $_SESSION["user_as"] ?? '';

// Validate user role
$allowed_roles = ['Student', 'Educator', 'Admin'];
if (!in_array($user_role, $allowed_roles)) {
    die("Invalid user role. Please contact support.");
}

// Set user variables
$user_id = $_SESSION["user_id"];
$educator_id = isset($_GET["educator_id"]) ? intval($_GET["educator_id"]) : 0;
$message = "";

// Sorting parameters
$sort_by = isset($_GET['sort_by']) && in_array($_GET['sort_by'], ['upload_date', 'deadline'])
    ? $_GET['sort_by']
    : 'upload_date';
$sort_order = isset($_GET['sort_order']) && in_array($_GET['sort_order'], ['ASC', 'DESC'])
    ? $_GET['sort_order']
    : 'DESC';

    // Handle File Upload (Student Upload)
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["document"])) {
        $upload_dir = "uploads/";
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = basename($_FILES["document"]["name"]);
        $file_size = $_FILES["document"]["size"];
        $file_tmp = $_FILES["document"]["tmp_name"];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_exts = ["pdf", "docx", "txt"];
        $max_size = 100 * 1024 * 1024; // 100MB

        if (!in_array($file_ext, $allowed_exts)) {
            $message = '<div class="alert alert-danger">Invalid file format. Allowed: PDF, DOCX, TXT.</div>';
        } elseif ($file_size > $max_size) {
            $message = '<div class="alert alert-danger">File size exceeds 100MB limit.</div>';
        } else {
            $new_file_name = uniqid() . "_" . $file_name;
            $file_path = $upload_dir . $new_file_name;

            if (move_uploaded_file($file_tmp, $file_path)) {
                $deadline = $_POST["deadline"];
                $document_id = isset($_POST["document_id"]) ? intval($_POST["document_id"]) : 0;

                if ($document_id > 0) {
                    // Re-upload: Update existing document
                    $update_sql = "UPDATE documents SET file_name = ?, file_path = ?, deadline = ?, status = 'active', doc_status = 'Open for Revision' WHERE id = ? AND student_id = ?";
                    $stmt = $conn->prepare($update_sql);
                    $stmt->bind_param("sssii", $file_name, $file_path, $deadline, $document_id, $user_id);
                } else {
                    // New upload: Insert new document
                    $insert_sql = "INSERT INTO documents (student_id, educator_id, file_name, file_path, upload_date, deadline, status, doc_status) VALUES (?, ?, ?, ?, NOW(), ?, 'active', 'Open for Revision')";
                    $stmt = $conn->prepare($insert_sql);
                    $stmt->bind_param("iisss", $user_id, $educator_id, $file_name, $file_path, $deadline);
                }

                if ($stmt->execute()) {
                    $message = '<div class="alert alert-success">File uploaded successfully!</div>';
                } else {
                    $message = '<div class="alert alert-danger">Error uploading file: ' . $stmt->error . '</div>';
                }
            } else {
                $message = '<div class="alert alert-danger">File upload failed.</div>';
            }
        }
    }

    // Handle Comment and Reply Submission (with File Upload for Educator)
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["comment"])) {
        $comment = trim($_POST["comment"]);
        $document_id = intval($_POST["document_id"]);
        $parent_comment_id = isset($_POST["parent_comment_id"]) ? intval($_POST["parent_comment_id"]) : null;

        if (!empty($comment)) {
            // Handle File Upload for Educator
            $file_path = null;
            $is_revision = false;
            $comment_type = $parent_comment_id ? 'reply' : 'regular';

            if ($user_role == "Educator" && isset($_FILES["Educator_file"]) && $_FILES["Educator_file"]["error"] == 0) {
                $upload_dir = "uploads/";
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                $file_name = basename($_FILES["Educator_file"]["name"]);
                $file_size = $_FILES["Educator_file"]["size"];
                $file_tmp = $_FILES["Educator_file"]["tmp_name"];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                $allowed_exts = ["pdf", "docx", "txt"];
                $max_size = 100 * 1024 * 1024; // 100MB

                if (!in_array($file_ext, $allowed_exts)) {
                    $message = '<div class="alert alert-danger">Invalid file format. Allowed: PDF, DOCX, TXT.</div>';
                } elseif ($file_size > $max_size) {
                    $message = '<div class="alert alert-danger">File size exceeds 100MB limit.</div>';
                } else {
                    $new_file_name = uniqid() . "_" . $file_name;
                    $file_path = $upload_dir . $new_file_name;

                    if (move_uploaded_file($file_tmp, $file_path)) {
                        $is_revision = true;
                        $comment_type = 'revision';
                    } else {
                        $message = '<div class="alert alert-danger">File upload failed.</div>';
                    }
                }
            }

            // Insert Comment with File Path (if any)
            $comment_sql = "INSERT INTO comments (document_id, user_id, comment, created_at, parent_comment_id, file_path, is_revision, comment_type) 
                            VALUES (?, ?, ?, NOW(), ?, ?, ?, ?)";
            $stmt = $conn->prepare($comment_sql);
            $stmt->bind_param("iisssis", $document_id, $user_id, $comment, $parent_comment_id, $file_path, $is_revision, $comment_type);
            if ($stmt->execute()) {
                $message = '<div class="alert alert-success">' . ($parent_comment_id ? 'Reply' : 'Comment') . ' added successfully!</div>';

                // If educator uploaded a file, update document status
                if ($user_role == "Educator" && $file_path) {
                    $update_sql = "UPDATE documents SET doc_status = 'Student Checking...', revised_by = ? WHERE id = ?";
                    $stmt = $conn->prepare($update_sql);
                    $stmt->bind_param("ii", $user_id, $document_id);
                    $stmt->execute();
                }
            } else {
                $message = '<div class="alert alert-danger">Error adding ' . ($parent_comment_id ? 'reply' : 'comment') . ': ' . $stmt->error . '</div>';
            }
        }
    }

    // Handle Comment Deletion
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_comment"])) {
        $comment_id = intval($_POST["delete_comment"]);

        // First, get the comment to check ownership
        $check_sql = "SELECT user_id, document_id FROM comments WHERE id = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("i", $comment_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $comment = $result->fetch_assoc();

            // Check permissions:
            // Admin can delete any comment
            // Others can only delete their own comments
            if ($user_role == "Admin" || $comment['user_id'] == $user_id) {
                $delete_sql = "DELETE FROM comments WHERE id = ?";
                $stmt = $conn->prepare($delete_sql);
                $stmt->bind_param("i", $comment_id);

                if ($stmt->execute()) {
                    $message = '<div class="alert alert-success">Comment deleted successfully!</div>';
                } else {
                    $message = '<div class="alert alert-danger">Error deleting comment: ' . $stmt->error . '</div>';
                }
            } else {
                $message = '<div class="alert alert-danger">You are not authorized to delete this comment.</div>';
            }
        } else {
            $message = '<div class="alert alert-danger">Comment not found.</div>';
        }
    }

    // Handle Document Deletion (Soft Delete)
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_document"])) {
        $document_id = intval($_POST["delete_document"]);

        // Update the document status to 'deleted'
        $delete_sql = "UPDATE documents SET status = 'deleted' WHERE id = ? AND student_id = ?";
        $stmt = $conn->prepare($delete_sql);
        $stmt->bind_param("ii", $document_id, $user_id);

        if ($stmt->execute()) {
            $message = '<div class="alert alert-success">Document moved to Bin successfully!</div>';
        } else {
            $message = '<div class="alert alert-danger">Error moving document to Bin: ' . $stmt->error . '</div>';
        }
    }

    // Handle Reupload by Educator
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["reupload_document"])) {
        $document_id = intval($_POST["document_id"]);
        $comment = trim($_POST["comment"]);
        $file_path = null;

        if (isset($_FILES["Educator_file"]) && $_FILES["Educator_file"]["error"] == 0) {
            $upload_dir = "uploads/";
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_name = basename($_FILES["Educator_file"]["name"]);
            $file_size = $_FILES["Educator_file"]["size"];
            $file_tmp = $_FILES["Educator_file"]["tmp_name"];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            $allowed_exts = ["pdf", "docx", "txt"];
            $max_size = 100 * 1024 * 1024; // 100MB

            if (!in_array($file_ext, $allowed_exts)) {
                $message = '<div class="alert alert-danger">Invalid file format. Allowed: PDF, DOCX, TXT.</div>';
            } elseif ($file_size > $max_size) {
                $message = '<div class="alert alert-danger">File size exceeds 100MB limit.</div>';
            } else {
                $new_file_name = uniqid() . "_" . $file_name;
                $file_path = $upload_dir . $new_file_name;

                if (!move_uploaded_file($file_tmp, $file_path)) {
                    $message = '<div class="alert alert-danger">File upload failed.</div>';
                }
            }
        }

        if (!empty($comment) || $file_path) {
            // Insert Comment with File Path (if any) as a revision type
            $comment_sql = "INSERT INTO comments (document_id, user_id, comment, created_at, file_path, is_revision, comment_type) 
                            VALUES (?, ?, ?, NOW(), ?, 1, 'revision')";
            $stmt = $conn->prepare($comment_sql);
            $stmt->bind_param("iiss", $document_id, $user_id, $comment, $file_path);
            if ($stmt->execute()) {
                // Update the document to mark it as reuploaded
                $update_sql = "UPDATE documents SET is_reuploaded = 1, doc_status = 'Student Checking...', revised_by = ? WHERE id = ?";
                $stmt = $conn->prepare($update_sql);
                $stmt->bind_param("ii", $user_id, $document_id);
                $stmt->execute();

                $message = '<div class="alert alert-success">Reupload and comment added successfully!</div>';
            } else {
                $message = '<div class="alert alert-danger">Error adding reupload and comment: ' . $stmt->error . '</div>';
            }
        }
    }

// Handle Feedback Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit_feedback"])) {
    $document_id = intval($_POST["document_id"]);
    $comment = trim($_POST["comment"]); // This captures the student's feedback comment
    $rating = intval($_POST["rating"]);

    // Validate rating (1-10)
    if ($rating < 1 || $rating > 10) {
        $message = '<div class="alert alert-danger">Please provide a valid rating between 1 and 10.</div>';
    } else {
        // Get educator who revised this document
        $educator_sql = "SELECT user_id FROM comments 
                        WHERE document_id = ? AND file_path IS NOT NULL 
                        AND comment_type = 'revision'
                        ORDER BY created_at DESC LIMIT 1";
        $stmt = $conn->prepare($educator_sql);
        $stmt->bind_param("i", $document_id);
        $stmt->execute();
        $educator_result = $stmt->get_result();
        $educator = $educator_result->fetch_assoc();
        $educator_id = $educator['user_id'] ?? 0;

        // Fixed payment calculation (3000 × 0.25)
        $payment = 3000 * 0.25;

        // Insert the feedback into the database with payment amount and rating
        $feedback_sql = "INSERT INTO ratings (document_id, user_id, educator_id, rating, comment, payment_amount, rated_at, service_type) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW(), 'revision')";
        $stmt = $conn->prepare($feedback_sql);
        $stmt->bind_param("iiisds", $document_id, $user_id, $educator_id, $rating, $comment, $payment);

        if ($stmt->execute()) {
            // Update document status to "Closed for now" after feedback
            $update_sql = "UPDATE documents SET doc_status = 'Closed for now' WHERE id = ?";
            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param("i", $document_id);
            $stmt->execute();

            $message = '<div class="alert alert-success">Feedback submitted successfully! Educator earned ₱' . number_format($payment, 2) . '</div>';
        } else {
            $message = '<div class="alert alert-danger">Error submitting feedback: ' . $stmt->error . '</div>';
        }
    }
}

    // Fetch Documents Based on Role and Status
    if ($user_role == "Student") {
        // For students, show all their active documents
        $doc_sql = "SELECT d.*, u.profile_picture, u.firstname, u.lastname 
                    FROM documents d 
                    JOIN userss u ON d.student_id = u.id 
                    WHERE d.student_id = ? 
                    AND d.deadline > NOW()
                    AND d.status != 'deleted'
                    ORDER BY $sort_by $sort_order";
        $stmt = $conn->prepare($doc_sql);
        $stmt->bind_param("i", $user_id);
    } elseif ($user_role == "Educator") {
        // For educators, show documents that are open for revision or they've revised
        $doc_sql = "SELECT d.*, u.profile_picture, u.firstname, u.lastname 
                    FROM documents d 
                    JOIN userss u ON d.student_id = u.id 
                    WHERE d.status = 'active' 
                    AND d.deadline > NOW()
                    AND (d.doc_status = 'Open for Revision' OR (d.doc_status = 'Student Checking...' AND d.revised_by = ?))
                    ORDER BY $sort_by $sort_order";
        $stmt = $conn->prepare($doc_sql);
        $stmt->bind_param("i", $user_id);
    } else {
        // For admin, show all active documents
        $doc_sql = "SELECT d.*, u.profile_picture, u.firstname, u.lastname 
                    FROM documents d 
                    JOIN userss u ON d.student_id = u.id 
                    WHERE d.status = 'active' 
                    AND d.deadline > NOW()
                    ORDER BY $sort_by $sort_order";
        $stmt = $conn->prepare($doc_sql);
    }

    $stmt->execute();
    $docs = $stmt->get_result();

    if (!$docs) {
        die("Error fetching documents: " . $conn->error);
    }

    // Handle Reopen for Revision (Student)
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["reopen_for_revision"])) {
        $document_id = intval($_POST["document_id"]);

        // Update document status back to "Open for Revision"
        $update_sql = "UPDATE documents SET doc_status = 'Open for Revision' WHERE id = ? AND student_id = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("ii", $document_id, $user_id);

        if ($stmt->execute()) {
            $message = '<div class="alert alert-success">Document status changed back to "Open for Revision"! Please refresh the page.</div>';
        } else {
            $message = '<div class="alert alert-danger">Error changing document status: ' . $stmt->error . '</div>';
        }
    }
    ?>

    <!DOCTYPE html>
    <html lang="en">
    
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $user_role; ?> Dashboard | InterAsk</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Pacifico&display=swap" rel="stylesheet">
        <style>
            :root {
                --primary-color: #4e73df;
                --secondary-color: #6c757d;
                --success-color: #1cc88a;
                --info-color: #36b9cc;
                --warning-color: #f6c23e;
                --danger-color: #e74a3b;
                --light-color: #f8f9fc;
                --dark-color: #5a5c69;
            }
            
            body {
                background-color: #f8f9fc;
                font-family: 'Poppins', sans-serif;
                padding-top: 70px;
                color: #5a5c69;
            }
            
            .navbar {
                background-color: white !important;
                box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
                padding: 0.5rem 1rem;
            }
            
            .navbar-brand {
                font-family: 'Pacifico', cursive;
                font-size: 1.5rem;
                color: var(--primary-color) !important;
            }
            
            .nav-link {
                color: #d1d3e2 !important;
                font-weight: 500;
                padding: 0.5rem 1rem;
                border-radius: 0.35rem;
                margin: 0 0.1rem;
                transition: all 0.3s;
            }
            
            .nav-link:hover, .nav-link.active {
                color: var(--primary-color) !important;
                background-color: rgba(78, 115, 223, 0.1);
            }
            
            .nav-link i {
                margin-right: 0.5rem;
            }
            
            .container {
                max-width: 1200px;
                margin-top: 2rem;
            }
            
            .card {
                border: none;
                border-radius: 0.35rem;
                box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
                margin-bottom: 1.5rem;
                transition: transform 0.3s, box-shadow 0.3s;
            }
            
            .card:hover {
                transform: translateY(-5px);
                box-shadow: 0 0.5rem 1.5rem 0 rgba(58, 59, 69, 0.2);
            }
            
            .card-header {
                background-color: #f8f9fc;
                border-bottom: 1px solid #e3e6f0;
                font-weight: 600;
            }
            
            .profile-pic {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                object-fit: cover;
                border: 3px solid #e3e6f0;
                transition: border-color 0.3s;
            }
            
            .profile-pic:hover {
                border-color: var(--primary-color);
            }
            
            .btn-primary {
                background-color: var(--primary-color);
                border-color: var(--primary-color);
            }
            
            .btn-success {
                background-color: var(--success-color);
                border-color: var(--success-color);
            }
            
            .btn-warning {
                background-color: var(--warning-color);
                border-color: var(--warning-color);
                color: #000;
            }
            
            .btn-danger {
                background-color: var(--danger-color);
                border-color: var(--danger-color);
            }
            
            .btn-info {
                background-color: var(--info-color);
                border-color: var(--info-color);
            }
            
            .status-badge {
                font-size: 0.8rem;
                padding: 0.35rem 0.65rem;
                border-radius: 0.35rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }
            
            .status-open {
                background-color: rgba(28, 200, 138, 0.1);
                color: var(--success-color);
            }
            
            .status-closed {
                background-color: rgba(231, 74, 59, 0.1);
                color: var(--danger-color);
            }
            
            .status-checking {
                background-color: rgba(246, 194, 62, 0.1);
                color: #b68a00;
            }
            
            .section-title {
                margin: 2rem 0 1.5rem;
                padding-bottom: 0.5rem;
                border-bottom: 2px solid #e3e6f0;
                font-weight: 600;
                color: var(--dark-color);
            }
            
            .reply {
                margin-left: 3rem;
                position: relative;
            }
            
            .reply:before {
                content: "";
                position: absolute;
                left: -2rem;
                top: 0;
                bottom: 0;
                width: 2px;
                background-color: #e3e6f0;
            }
            
            .comment-box {
                border-left: 3px solid var(--primary-color);
                background-color: #f8f9fc;
                padding: 1rem;
                margin-bottom: 1rem;
                border-radius: 0 0.35rem 0.35rem 0;
            }
            
            .revision-comment {
                border-left: 3px solid var(--info-color);
                background-color: #f0f6ff;
            }
            
            .delete-icon {
                color: var(--danger-color);
                cursor: pointer;
                transition: color 0.3s;
            }
            
            .delete-icon:hover {
                color: #c82333;
            }
            
            .rating-stars {
                display: flex;
                gap: 0.5rem;
                margin-bottom: 1rem;
            }
            
            .rating-stars .star {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 2.5rem;
                height: 2.5rem;
                background-color: #e3e6f0;
                border-radius: 50%;
                cursor: pointer;
                transition: all 0.2s;
                font-weight: 600;
            }
            
            .rating-stars .star:hover,
            .rating-stars .star.active {
                background-color: var(--warning-color);
                color: white;
                transform: scale(1.1);
            }
            
            footer {
                background-color: white;
                padding: 1.5rem;
                box-shadow: 0 -0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
                margin-top: 3rem;
            }
            
            .document-actions {
                display: flex;
                gap: 0.5rem;
                flex-wrap: wrap;
            }
            
            .document-actions .btn {
                flex: 1;
                min-width: 120px;
            }
            
            .sort-controls {
                background-color: white;
                padding: 1rem;
                border-radius: 0.35rem;
                box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
                margin-bottom: 1.5rem;
            }
            
            .empty-state {
                text-align: center;
                padding: 3rem;
                background-color: white;
                border-radius: 0.35rem;
                box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            }
            
            .empty-state i {
                font-size: 3rem;
                color: #d1d3e2;
                margin-bottom: 1rem;
            }
            
            .document-card {
                position: relative;
            }
            
            .document-meta {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 0.5rem;
                font-size: 0.9rem;
                color: #858796;
            }
            
            .document-user {
                display: flex;
                align-items: center;
                gap: 0.75rem;
            }
            
            .document-name {
                font-weight: 600;
                color: var(--dark-color);
                margin: 0.5rem 0;
            }
            
            .modal-header {
                border-bottom: 1px solid #e3e6f0;
            }
            
            .modal-footer {
                border-top: 1px solid #e3e6f0;
            }
            
            @media (max-width: 768px) {
                .document-actions .btn {
                    min-width: 100%;
                }
                
                .reply {
                    margin-left: 1.5rem;
                }
                
                .reply:before {
                    left: -1rem;
                }
            }
        </style>
    </head>
    
    <body>
        <!-- Navigation Bar -->
        <nav class="navbar navbar-expand-lg navbar-light fixed-top">
            <div class="container-fluid">
                <a class="navbar-brand" href="homepage.php">INTERASK</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="homepage.php">
                                <i class="fas fa-home"></i>Home
                            </a>
                        </li>
                        <?php if ($_SESSION["user_as"] == 'Admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="admin.php">
                                    <i class="fas fa-user-shield"></i> Admin Panel
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if ($user_role == "Student" || $user_role == "Admin"): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="educator.php">
                                    <i class="fas fa-user-graduate"></i>Direct Requests
                                </a>
                            </li>
                        <?php elseif ($user_role == "Educator"): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="students.php">
                                    <i class="fas fa-graduation-cap"></i>Students Requests
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="feedbackhistory.php">
                                    <i class="fas fa-star"></i>Feedback History
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if ($user_role == "Student"): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="pastdue.php">
                                    <i class="fas fa-calendar-times"></i>Past Due
                                </a>
                            </li>
                        <?php endif; ?>
    
                        <?php if ($user_role == "Student"): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="delete.php">
                                    <i class="fas fa-trash"></i>Bin
                                </a>
                            </li>
                        <?php endif; ?>
    
                        <?php if ($user_role == "Student"): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="educator_list.php">
                                    <i class="fas fa-users"></i>View Educator
                                </a>
                            </li>
                        <?php elseif ($user_role == "Educator"): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="educator_list.php">
                                    <i class="fas fa-users"></i>Colleagues
                                </a>
                            </li>
                        <?php endif; ?>
    
                        <li class="nav-item">
                            <a class="nav-link" href="profile.php">
                                <i class="fas fa-user"></i><?php echo htmlspecialchars($_SESSION["username"]); ?>
                            </a>
                        </li>
    
                        <li class="nav-item">
                            <a class="nav-link" href="about.php">
                                <i class="fas fa-info-circle"></i>About
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    
        <!-- Main Content -->
        <div class="container">
            <?php if (!empty($message)): ?>
                <div class="row">
                    <div class="col-12">
                        <?php echo $message; ?>
                    </div>
                </div>
            <?php endif; ?>
    
            <!-- Upload Document Section (Only for Non-Educator) -->
            <?php if ($user_role != "Educator"): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"><i class="fas fa-upload me-2"></i>Upload Document</h5>
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-3">Select a file to upload for the Educator.</p>
                                <form action="" method="POST" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label for="documentInput" class="form-label">Document File</label>
                                        <input type="file" name="document" class="form-control" id="documentInput" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="deadlineInput" class="form-label">Deadline</label>
                                        <input type="datetime-local" name="deadline" class="form-control" id="deadlineInput" disabled required>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-cloud-upload-alt me-2"></i>Upload Document
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
    
            <!-- Uploaded Documents Section -->
            <div class="row">
                <div class="col-12">
                    <div class="sort-controls">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="mb-0"><i class="fas fa-file-alt me-2"></i>Documents</h2>
                            <form action="" method="GET" class="d-flex">
                                <select name="sort_by" class="form-select me-2" onchange="this.form.submit()">
                                    <option value="upload_date" <?php echo (isset($_GET['sort_by']) && $_GET['sort_by'] === 'upload_date') ? 'selected' : ''; ?>>Upload Date</option>
                                    <option value="deadline" <?php echo (isset($_GET['sort_by']) && $_GET['sort_by'] === 'deadline') ? 'selected' : ''; ?>>Deadline</option>
                                </select>
                                <select name="sort_order" class="form-select" onchange="this.form.submit()">
                                    <option value="DESC" <?php echo (isset($_GET['sort_order']) && $_GET['sort_order'] === 'DESC') ? 'selected' : ''; ?>>Newest First</option>
                                    <option value="ASC" <?php echo (isset($_GET['sort_order']) && $_GET['sort_order'] === 'ASC') ? 'selected' : ''; ?>>Oldest First</option>
                                </select>
                            </form>
                        </div>
                    </div>
    
                    <?php if ($docs->num_rows > 0): ?>
                        <!-- Documents Open for Revision -->
                        <?php if ($user_role == "Educator"): ?>
                            <h3 class="section-title"><i class="fas fa-edit me-2"></i>Documents Open for Revision</h3>
                        <?php endif; ?>
    
                        <?php
                        $has_open_documents = false;
                        while ($doc = $docs->fetch_assoc()):
                            if ($doc['doc_status'] == 'Open for Revision'):
                                $has_open_documents = true;
                        ?>
                                <div class="card document-card">
                                    <div class="card-body">
                                        <div class="document-meta">
                                            <div class="document-user">
                                                <img src="uploads/<?php echo htmlspecialchars($doc['profile_picture']); ?>" class="profile-pic" alt="Profile Picture">
                                                <div>
                                                    <strong><?php echo htmlspecialchars($doc['firstname'] . ' ' . $doc['lastname']); ?></strong>
                                                    <div class="text-muted small">Uploaded on <?php echo htmlspecialchars($doc['upload_date']); ?></div>
                                                </div>
                                            </div>
                                            <span class="status-badge status-open"><?php echo htmlspecialchars($doc['doc_status']); ?></span>
                                        </div>
                                        
                                        <h5 class="document-name"><?php echo htmlspecialchars($doc['file_name']); ?></h5>
                                        <p class="text-muted mb-3"><i class="far fa-clock me-2"></i>Deadline: <?php echo htmlspecialchars($doc['deadline']); ?></p>
                                        
                                        <div class="document-actions mb-3">
                                            <a href="<?php echo htmlspecialchars($doc['file_path']); ?>" download class="btn btn-primary">
                                                <i class="fas fa-download me-2"></i>Download
                                            </a>
    
                                            <?php if ($user_role == "Educator"): ?>
                                                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#reuploadModal<?php echo $doc['id']; ?>">
                                                    <i class="fas fa-upload me-2"></i> Reupload
                                                </button>
                                            <?php endif; ?>
    
                                            <?php if ($user_role == "Student" && $doc['student_id'] == $user_id): ?>
                                                <button type="button" class="btn btn-danger" onclick="confirmDelete(<?php echo $doc['id']; ?>)">
                                                    <i class="fas fa-trash me-2"></i> Delete
                                                </button>
                                            <?php endif; ?>
                                        </div>
    
                                        <!-- Reupload Modal -->
                                        <div class="modal fade" id="reuploadModal<?php echo $doc['id']; ?>" tabindex="-1" aria-labelledby="reuploadModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="reuploadModalLabel">Reupload Document</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form action="" method="POST" enctype="multipart/form-data">
                                                            <input type="hidden" name="document_id" value="<?php echo $doc['id']; ?>">
                                                            <div class="mb-3">
                                                                <label for="Educator_file">Upload Revised File:</label>
                                                                <input type="file" name="Educator_file" class="form-control" id="Educator_file">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="comment">Revision Notes:</label>
                                                                <textarea name="comment" class="form-control" id="comment" placeholder="Add revision notes..." rows="3"></textarea>
                                                            </div>
                                                            <div class="d-grid">
                                                                <button type="submit" name="reupload_document" class="btn btn-primary">
                                                                    <i class="fas fa-check me-2"></i>Submit Revision
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
    
                                        <!-- Comment Form -->
                                        <form action="" method="POST" enctype="multipart/form-data" class="mb-4">
                                            <input type="hidden" name="document_id" value="<?php echo $doc['id']; ?>">
                                            <div class="mb-3">
                                                <label for="comment" class="form-label">Add Comment</label>
                                                <textarea name="comment" class="form-control" id="comment" placeholder="Write your comment here..." rows="2" required></textarea>
                                            </div>
                                            <?php if ($user_role == "Educator"): ?>
                                                <div class="mb-3">
                                                    <label for="Educator_file" class="form-label">Attach File (Optional)</label>
                                                    <input type="file" name="Educator_file" class="form-control" id="Educator_file">
                                                </div>
                                            <?php endif; ?>
                                            <div class="d-grid">
                                                <button type="submit" class="btn btn-success">
                                                    <i class="fas fa-paper-plane me-2"></i>Post Comment
                                                </button>
                                            </div>
                                        </form>
    
                                        <!-- Display Comments and Replies -->
                                        <h6 class="mb-3"><i class="fas fa-comments me-2"></i>Discussion</h6>
                                        <?php
                                        $comment_sql = "SELECT c.*, u.firstname, u.lastname 
                                                FROM comments c 
                                                JOIN userss u ON c.user_id = u.id 
                                                WHERE c.document_id = ? 
                                                AND c.parent_comment_id IS NULL 
                                                AND (c.file_path IS NULL OR u.user_as != 'Educator')
                                                ORDER BY c.created_at ASC";
                                        $stmt = $conn->prepare($comment_sql);
                                        $stmt->bind_param("i", $doc['id']);
                                        $stmt->execute();
                                        $comments = $stmt->get_result();
    
                                        while ($comment = $comments->fetch_assoc()):
                                            $comment_class = $comment['comment_type'] == 'revision' ? 'revision-comment' : '';
                                        ?>
                                            <div class="comment-box <?php echo $comment_class; ?>">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <div class="d-flex align-items-center">
                                                        <img src="uploads/<?php echo htmlspecialchars($doc['profile_picture']); ?>" class="profile-pic me-2" width="30" height="30">
                                                        <strong><?php echo htmlspecialchars($comment['firstname'] . ' ' . $comment['lastname']); ?></strong>
                                                        <?php if ($comment['comment_type'] == 'revision'): ?>
                                                            <span class="badge bg-info ms-2">Revision</span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <small class="text-muted"><?php echo htmlspecialchars($comment['created_at']); ?></small>
                                                </div>
                                                <p class="mb-2"><?php echo htmlspecialchars($comment['comment']); ?></p>
                                                
                                                <?php if (!empty($comment['file_path'])): ?>
                                                    <div class="mb-2">
                                                        <a href="<?php echo htmlspecialchars($comment['file_path']); ?>" download class="btn btn-sm btn-primary">
                                                            <i class="fas fa-download me-2"></i>Download Attachment
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <button class="btn btn-sm btn-outline-secondary" onclick="toggleReplyForm(<?php echo $comment['id']; ?>)">
                                                        <i class="fas fa-reply me-2"></i>Reply
                                                    </button>
                                                    
                                                    <?php if ($user_role == "Admin" || $comment['user_id'] == $user_id): ?>
                                                        <form action="" method="POST" class="d-inline">
                                                            <input type="hidden" name="delete_comment" value="<?php echo $comment['id']; ?>">
                                                            <button type="submit" class="btn btn-link p-0 text-danger" onclick="return confirm('Are you sure you want to delete this comment?');">
                                                                <i class="fas fa-trash-alt me-1"></i>Delete
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                                
                                                <!-- Reply Form (Hidden by Default) -->
                                                <div id="reply-form-<?php echo $comment['id']; ?>" class="mt-3" style="display: none;">
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <input type="hidden" name="document_id" value="<?php echo $doc['id']; ?>">
                                                        <input type="hidden" name="parent_comment_id" value="<?php echo $comment['id']; ?>">
                                                        <div class="mb-2">
                                                            <textarea name="comment" class="form-control" placeholder="Write your reply..." rows="2" required></textarea>
                                                        </div>
                                                        <?php if ($user_role == "Educator"): ?>
                                                            <div class="mb-2">
                                                                <input type="file" name="Educator_file" class="form-control form-control-sm">
                                                            </div>
                                                        <?php endif; ?>
                                                        <div class="d-flex justify-content-end">
                                                            <button type="submit" class="btn btn-sm btn-success">
                                                                <i class="fas fa-paper-plane me-2"></i>Post Reply
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                                
                                                <!-- Fetch and Display Replies -->
                                                <?php
                                                $reply_sql = "SELECT c.*, u.firstname, u.lastname 
                                                        FROM comments c 
                                                        JOIN userss u ON c.user_id = u.id 
                                                        WHERE c.parent_comment_id = ? 
                                                        AND (c.file_path IS NULL OR u.user_as != 'Educator')
                                                        ORDER BY c.created_at ASC";
                                                $stmt = $conn->prepare($reply_sql);
                                                $stmt->bind_param("i", $comment['id']);
                                                $stmt->execute();
                                                $replies = $stmt->get_result();
    
                                                while ($reply = $replies->fetch_assoc()):
                                                    $reply_class = $reply['comment_type'] == 'revision' ? 'revision-comment' : '';
                                                ?>
                                                    <div class="reply mt-3">
                                                        <div class="comment-box <?php echo $reply_class; ?>">
                                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                                <div class="d-flex align-items-center">
                                                                    <img src="uploads/<?php echo htmlspecialchars($doc['profile_picture']); ?>" class="profile-pic me-2" width="30" height="30">
                                                                    <strong><?php echo htmlspecialchars($reply['firstname'] . ' ' . $reply['lastname']); ?></strong>
                                                                    <?php if ($reply['comment_type'] == 'revision'): ?>
                                                                        <span class="badge bg-info ms-2">Revision</span>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <small class="text-muted"><?php echo htmlspecialchars($reply['created_at']); ?></small>
                                                            </div>
                                                            <p class="mb-2"><?php echo htmlspecialchars($reply['comment']); ?></p>
                                                            
                                                            <?php if (!empty($reply['file_path'])): ?>
                                                                <div class="mb-2">
                                                                    <a href="<?php echo htmlspecialchars($reply['file_path']); ?>" download class="btn btn-sm btn-primary">
                                                                        <i class="fas fa-download me-2"></i>Download Attachment
                                                                    </a>
                                                                </div>
                                                            <?php endif; ?>
                                                            
                                                            <?php if ($user_role == "Admin" || $reply['user_id'] == $user_id): ?>
                                                                <div class="text-end">
                                                                    <form action="" method="POST" class="d-inline">
                                                                        <input type="hidden" name="delete_comment" value="<?php echo $reply['id']; ?>">
                                                                        <button type="submit" class="btn btn-link p-0 text-danger" onclick="return confirm('Are you sure you want to delete this reply?');">
                                                                            <i class="fas fa-trash-alt me-1"></i>Delete
                                                                        </button>
                                                                    </form>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                <?php endwhile; ?>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endwhile; ?>
    
                        <?php if (!$has_open_documents && $user_role == "Educator"): ?>
                            <div class="empty-state">
                                <i class="far fa-folder-open fa-3x mb-3"></i>
                                <h4>No documents open for revision</h4>
                                <p class="text-muted">When students upload documents for review, they'll appear here.</p>
                            </div>
                        <?php endif; ?>
    
                        <!-- Documents in Student Checking Status -->
                        <?php
                        $docs->data_seek(0);
                        $has_checking_documents = false;
                        ?>
                        <?php if ($user_role == "Student"): ?>
                            <h3 class="section-title"><i class="fas fa-search me-2"></i>Revision Checking</h3>
                        <?php elseif ($user_role == "Educator"): ?>
                            <h3 class="section-title"><i class="fas fa-hourglass-half me-2"></i>Documents Being Checked</h3>
                        <?php endif; ?>
                        
                        <?php while ($doc = $docs->fetch_assoc()): ?>
                            <?php if ($doc['doc_status'] == 'Student Checking...'): ?>
                                <?php if (($user_role == "Educator" && $doc['revised_by'] == $user_id) || $user_role == "Student"): ?>
                                    <?php $has_checking_documents = true; ?>
                                    <div class="card document-card">
                                        <div class="card-body">
                                            <div class="document-meta">
                                                <div class="document-user">
                                                    <img src="uploads/<?php echo htmlspecialchars($doc['profile_picture']); ?>" class="profile-pic" alt="Profile Picture">
                                                    <div>
                                                        <strong><?php echo htmlspecialchars($doc['firstname'] . ' ' . $doc['lastname']); ?></strong>
                                                        <div class="text-muted small">Uploaded on <?php echo htmlspecialchars($doc['upload_date']); ?></div>
                                                    </div>
                                                </div>
                                                <span class="status-badge status-checking"><?php echo htmlspecialchars($doc['doc_status']); ?></span>
                                            </div>
                                            
                                            <h5 class="document-name"><?php echo htmlspecialchars($doc['file_name']); ?></h5>
                                            <p class="text-muted mb-3"><i class="far fa-clock me-2"></i>Deadline: <?php echo htmlspecialchars($doc['deadline']); ?></p>
                                            
                                            <div class="document-actions mb-3">
                                                <a href="<?php echo htmlspecialchars($doc['file_path']); ?>" download class="btn btn-primary">
                                                    <i class="fas fa-download me-2"></i>Download Original
                                                </a>
    
                                                <?php
                                                $reupload_sql = "SELECT c.*, u.firstname, u.lastname 
                                                            FROM comments c 
                                                            JOIN userss u ON c.user_id = u.id 
                                                            WHERE c.document_id = ? 
                                                            AND c.comment_type = 'revision'
                                                            ORDER BY c.created_at DESC LIMIT 1";
                                                $stmt = $conn->prepare($reupload_sql);
                                                $stmt->bind_param("i", $doc['id']);
                                                $stmt->execute();
                                                $reupload = $stmt->get_result()->fetch_assoc();
                                                ?>
    
                                                <?php if ($reupload): ?>
                                                    <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#revisionModal<?php echo $doc['id']; ?>">
                                                        <i class="fas fa-file-download me-2"></i> View Revision
                                                    </button>
    
                                                    <!-- Revision Modal -->
                                                    <div class="modal fade" id="revisionModal<?php echo $doc['id']; ?>" tabindex="-1" aria-labelledby="revisionModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="revisionModalLabel">Revision Details</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="mb-4">
                                                                        <h6>Revised by: <?php echo htmlspecialchars($reupload['firstname'] . ' ' . $reupload['lastname']); ?></h6>
                                                                        <?php if (!empty($reupload['comment'])): ?>
                                                                            <div class="alert alert-light">
                                                                                <h6 class="alert-heading">Revision Notes:</h6>
                                                                                <p><?php echo htmlspecialchars($reupload['comment']); ?></p>
                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </div>
    
                                                                    <div class="mb-3">
                                                                        <h6>Revised File:</h6>
                                                                        <?php
                                                                        $file_ext = pathinfo($reupload['file_path'], PATHINFO_EXTENSION);
                                                                        $is_image = in_array(strtolower($file_ext), ['jpg', 'jpeg', 'png', 'gif']);
                                                                        ?>
    
                                                                        <?php if ($is_image): ?>
                                                                            <img src="<?php echo htmlspecialchars($reupload['file_path']); ?>" class="img-fluid rounded border" alt="Revised Document">
                                                                        <?php else: ?>
                                                                            <div class="alert alert-info">
                                                                                <i class="fas fa-info-circle me-2"></i>This file type cannot be previewed. Please download to view.
                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </div>
    
                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                        <div>
                                                                            <strong>File Name:</strong> <?php echo htmlspecialchars(basename($reupload['file_path'])); ?>
                                                                        </div>
                                                                        <a href="<?php echo htmlspecialchars($reupload['file_path']); ?>" download class="btn btn-primary">
                                                                            <i class="fas fa-download me-2"></i> Download File
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
    
                                                <?php if ($user_role == "Student" && $doc['student_id'] == $user_id): ?>
                                                    <form action="" method="POST" class="d-inline-flex">
                                                        <input type="hidden" name="delete_document" value="<?php echo $doc['id']; ?>">
                                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this document? It will be moved to Bin.');">
                                                            <i class="fas fa-trash me-2"></i> Delete
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
    
                                            <?php if ($user_role == "Student" && $doc['student_id'] == $user_id): ?>
                                                <div class="document-actions mb-3">
                                                    <form action="" method="POST" class="d-inline-flex">
                                                        <input type="hidden" name="document_id" value="<?php echo $doc['id']; ?>">
                                                        <button type="submit" name="reopen_for_revision" class="btn btn-warning" onclick="return confirm('Are you sure you want to reopen this document for revision?');">
                                                            <i class="fas fa-redo me-2"></i> Reopen for Revision
                                                        </button>
                                                    </form>
    
                                                    <?php
                                                    $feedback_check_sql = "SELECT id FROM ratings WHERE document_id = ? AND user_id = ?";
                                                    $stmt = $conn->prepare($feedback_check_sql);
                                                    $stmt->bind_param("ii", $doc['id'], $user_id);
                                                    $stmt->execute();
                                                    $feedback_exists = $stmt->get_result()->num_rows > 0;   
                                                    ?>
    
                                                    <?php if (!$feedback_exists): ?>
                                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#feedbackModal<?php echo $doc['id']; ?>">
                                                            <i class="fas fa-check-circle me-2"></i> Submit Feedback
                                                        </button>
    
                                                        <!-- Feedback Modal -->
                                                        <div class="modal fade" id="feedbackModal<?php echo $doc['id']; ?>" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="feedbackModalLabel">Submit Feedback</h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <form action="" method="POST">
                                                                            <input type="hidden" name="document_id" value="<?php echo $doc['id']; ?>">
                                                                            
                                                                            <div class="mb-4">
                                                                                <label class="form-label">Rating (1-10):</label>
                                                                                <div class="rating-stars mb-2">
                                                                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                                                                        <span class="star" onclick="setRating(<?php echo $i; ?>, <?php echo $doc['id']; ?>)">
                                                                                            <?php echo $i; ?>
                                                                                        </span>
                                                                                    <?php endfor; ?>
                                                                                </div>
                                                                                <input type="hidden" name="rating" id="rating-input-<?php echo $doc['id']; ?>" value="5" required>
                                                                            </div>
                                                                            
                                                                            <div class="mb-3">
                                                                                <label for="comment" class="form-label">Feedback Comment:</label>
                                                                                <textarea name="comment" class="form-control" id="comment" rows="4" placeholder="Please provide your feedback about the revision..." required></textarea>
                                                                            </div>
                                                                            <div class="d-grid">
                                                                                <button type="submit" name="submit_feedback" class="btn btn-primary">
                                                                                    <i class="fas fa-check-circle me-2"></i>Submit Feedback
                                                                                </button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
    
                                            <!-- Comment Form -->
                                            <form action="" method="POST" enctype="multipart/form-data" class="mb-4">
                                                <input type="hidden" name="document_id" value="<?php echo $doc['id']; ?>">
                                                <div class="mb-3">
                                                    <label for="comment" class="form-label">Add Comment</label>
                                                    <textarea name="comment" class="form-control" id="comment" placeholder="Write your comment here..." rows="2" required></textarea>
                                                </div>
                                                <div class="d-grid">
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="fas fa-paper-plane me-2"></i>Post Comment
                                                    </button>
                                                </div>
                                            </form>
    
                                            <!-- Display Comments and Replies -->
                                            <h6 class="mb-3"><i class="fas fa-comments me-2"></i>Discussion</h6>
                                            <?php
                                            $comment_sql = "SELECT c.*, u.firstname, u.lastname 
                                                    FROM comments c 
                                                    JOIN userss u ON c.user_id = u.id 
                                                    WHERE c.document_id = ? 
                                                    AND c.parent_comment_id IS NULL 
                                                    AND (c.comment_type = 'regular' OR c.comment_type IS NULL)
                                                    AND c.is_revision = 0
                                                    ORDER BY c.created_at ASC";
                                            $stmt = $conn->prepare($comment_sql);
                                            $stmt->bind_param("i", $doc['id']);
                                            $stmt->execute();
                                            $comments = $stmt->get_result();
    
                                            while ($comment = $comments->fetch_assoc()):
                                                $comment_class = $comment['comment_type'] == 'revision' ? 'revision-comment' : '';
                                            ?>
                                                <div class="comment-box <?php echo $comment_class; ?>">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <div class="d-flex align-items-center">
                                                            <img src="uploads/<?php echo htmlspecialchars($doc['profile_picture']); ?>" class="profile-pic me-2" width="30" height="30">
                                                            <strong><?php echo htmlspecialchars($comment['firstname'] . ' ' . $comment['lastname']); ?></strong>
                                                            <?php if ($comment['comment_type'] == 'revision'): ?>
                                                                <span class="badge bg-info ms-2">Revision</span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <small class="text-muted"><?php echo htmlspecialchars($comment['created_at']); ?></small>
                                                    </div>
                                                    <p class="mb-2"><?php echo htmlspecialchars($comment['comment']); ?></p>
                                                    
                                                    <?php if (!empty($comment['file_path'])): ?>
                                                        <div class="mb-2">
                                                            <a href="<?php echo htmlspecialchars($comment['file_path']); ?>" download class="btn btn-sm btn-primary">
                                                                <i class="fas fa-download me-2"></i>Download Attachment
                                                            </a>
                                                        </div>
                                                    <?php endif; ?>
                                                    
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <button class="btn btn-sm btn-outline-secondary" onclick="toggleReplyForm(<?php echo $comment['id']; ?>)">
                                                            <i class="fas fa-reply me-2"></i>Reply
                                                        </button>
                                                        
                                                        <?php if ($user_role == "Admin" || $comment['user_id'] == $user_id): ?>
                                                            <form action="" method="POST" class="d-inline">
                                                                <input type="hidden" name="delete_comment" value="<?php echo $comment['id']; ?>">
                                                                <button type="submit" class="btn btn-link p-0 text-danger" onclick="return confirm('Are you sure you want to delete this comment?');">
                                                                    <i class="fas fa-trash-alt me-1"></i>Delete
                                                                </button>
                                                            </form>
                                                        <?php endif; ?>
                                                    </div>
                                                    
                                                    <!-- Reply Form (Hidden by Default) -->
                                                    <div id="reply-form-<?php echo $comment['id']; ?>" class="mt-3" style="display: none;">
                                                        <form action="" method="POST" enctype="multipart/form-data">
                                                            <input type="hidden" name="document_id" value="<?php echo $doc['id']; ?>">
                                                            <input type="hidden" name="parent_comment_id" value="<?php echo $comment['id']; ?>">
                                                            <div class="mb-2">
                                                                <textarea name="comment" class="form-control" placeholder="Write your reply..." rows="2" required></textarea>
                                                            </div>
                                                            <div class="d-flex justify-content-end">
                                                                <button type="submit" class="btn btn-sm btn-success">
                                                                    <i class="fas fa-paper-plane me-2"></i>Post Reply
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    
                                                    <!-- Fetch and Display Replies -->
                                                    <?php
                                                    $reply_sql = "SELECT c.*, u.firstname, u.lastname 
                                                            FROM comments c 
                                                            JOIN userss u ON c.user_id = u.id 
                                                            WHERE c.parent_comment_id = ? 
                                                            ORDER BY c.created_at ASC";
                                                    $stmt = $conn->prepare($reply_sql);
                                                    $stmt->bind_param("i", $comment['id']);
                                                    $stmt->execute();
                                                    $replies = $stmt->get_result();
    
                                                    while ($reply = $replies->fetch_assoc()):
                                                        $reply_class = $reply['comment_type'] == 'revision' ? 'revision-comment' : '';
                                                    ?>
                                                        <div class="reply mt-3">
                                                            <div class="comment-box <?php echo $reply_class; ?>">
                                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                                    <div class="d-flex align-items-center">
                                                                        <img src="uploads/<?php echo htmlspecialchars($doc['profile_picture']); ?>" class="profile-pic me-2" width="30" height="30">
                                                                        <strong><?php echo htmlspecialchars($reply['firstname'] . ' ' . $reply['lastname']); ?></strong>
                                                                        <?php if ($reply['comment_type'] == 'revision'): ?>
                                                                            <span class="badge bg-info ms-2">Revision</span>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                    <small class="text-muted"><?php echo htmlspecialchars($reply['created_at']); ?></small>
                                                                </div>
                                                                <p class="mb-2"><?php echo htmlspecialchars($reply['comment']); ?></p>
                                                                
                                                                <?php if (!empty($reply['file_path'])): ?>
                                                                    <div class="mb-2">
                                                                        <a href="<?php echo htmlspecialchars($reply['file_path']); ?>" download class="btn btn-sm btn-primary">
                                                                            <i class="fas fa-download me-2"></i>Download Attachment
                                                                        </a>
                                                                    </div>
                                                                <?php endif; ?>
                                                                
                                                                <?php if ($user_role == "Admin" || $reply['user_id'] == $user_id): ?>
                                                                    <div class="text-end">
                                                                        <form action="" method="POST" class="d-inline">
                                                                            <input type="hidden" name="delete_comment" value="<?php echo $reply['id']; ?>">
                                                                            <button type="submit" class="btn btn-link p-0 text-danger" onclick="return confirm('Are you sure you want to delete this reply?');">
                                                                                <i class="fas fa-trash-alt me-1"></i>Delete
                                                                            </button>
                                                                        </form>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    <?php endwhile; ?>
                                                </div>
                                            <?php endwhile; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endwhile; ?>
    
                        <?php if (!$has_checking_documents): ?>
                            <div class="empty-state">
                                <i class="far fa-hourglass fa-3x mb-3"></i>
                                <h4>No documents in review</h4>
                                <p class="text-muted"><?php echo $user_role == "Student" ? "When educators provide revisions, they'll appear here." : "When students review your revisions, they'll appear here."; ?></p>
                            </div>
                        <?php endif; ?>
    
                        <!-- Closed Documents (For Students) -->
                        <?php if ($user_role == "Student"): ?>
                            <?php
                            $docs->data_seek(0);
                            $has_closed_documents = false;
                            ?>
    
                            <h3 class="section-title"><i class="fas fa-check-circle me-2"></i>Completed Documents</h3>
    
                            <?php while ($doc = $docs->fetch_assoc()): ?>
                                <?php if ($doc['doc_status'] == 'Closed for now'): ?>
                                    <?php $has_closed_documents = true; ?>
                                    <div class="card document-card">
                                        <div class="card-body">
                                            <div class="document-meta">
                                                <div class="document-user">
                                                    <img src="uploads/<?php echo htmlspecialchars($doc['profile_picture']); ?>" class="profile-pic" alt="Profile Picture">
                                                    <div>
                                                        <strong><?php echo htmlspecialchars($doc['firstname'] . ' ' . $doc['lastname']); ?></strong>
                                                        <div class="text-muted small">Uploaded on <?php echo htmlspecialchars($doc['upload_date']); ?></div>
                                                    </div>
                                                </div>
                                                <span class="status-badge status-closed"><?php echo htmlspecialchars($doc['doc_status']); ?></span>
                                            </div>
                                            
                                            <h5 class="document-name"><?php echo htmlspecialchars($doc['file_name']); ?></h5>
                                            <p class="text-muted mb-3"><i class="far fa-clock me-2"></i>Deadline: <?php echo htmlspecialchars($doc['deadline']); ?></p>
                                            
                                            <div class="document-actions mb-3">
                                                <a href="<?php echo htmlspecialchars($doc['file_path']); ?>" download class="btn btn-primary">
                                                    <i class="fas fa-download me-2"></i>Download Original
                                                </a>
    
                                                <?php
                                                $reupload_sql = "SELECT c.*, u.firstname, u.lastname 
                                                            FROM comments c 
                                                            JOIN userss u ON c.user_id = u.id 
                                                            WHERE c.document_id = ? 
                                                            AND c.comment_type = 'revision'
                                                            ORDER BY c.created_at DESC LIMIT 1";
                                                $stmt = $conn->prepare($reupload_sql);
                                                $stmt->bind_param("i", $doc['id']);
                                                $stmt->execute();
                                                $reupload = $stmt->get_result()->fetch_assoc();
                                                ?>
    
                                                <?php if ($reupload): ?>
                                                    <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#revisionModal<?php echo $doc['id']; ?>">
                                                        <i class="fas fa-file-download me-2"></i> View Revision
                                                    </button>
    
                                                    <!-- Revision Modal -->
                                                    <div class="modal fade" id="revisionModal<?php echo $doc['id']; ?>" tabindex="-1" aria-labelledby="revisionModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="revisionModalLabel">Revision Details</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="mb-4">
                                                                        <h6>Revised by: <?php echo htmlspecialchars($reupload['firstname'] . ' ' . $reupload['lastname']); ?></h6>
                                                                        <?php if (!empty($reupload['comment'])): ?>
                                                                            <div class="alert alert-light">
                                                                                <h6 class="alert-heading">Revision Notes:</h6>
                                                                                <p><?php echo htmlspecialchars($reupload['comment']); ?></p>
                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </div>
    
                                                                    <div class="mb-3">
                                                                        <h6>Revised File:</h6>
                                                                        <?php
                                                                        $file_ext = pathinfo($reupload['file_path'], PATHINFO_EXTENSION);
                                                                        $is_image = in_array(strtolower($file_ext), ['jpg', 'jpeg', 'png', 'gif']);
                                                                        ?>
    
                                                                        <?php if ($is_image): ?>
                                                                            <img src="<?php echo htmlspecialchars($reupload['file_path']); ?>" class="img-fluid rounded border" alt="Revised Document">
                                                                        <?php else: ?>
                                                                            <div class="alert alert-info">
                                                                                <i class="fas fa-info-circle me-2"></i>This file type cannot be previewed. Please download to view.
                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </div>
    
                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                        <div>
                                                                            <strong>File Name:</strong> <?php echo htmlspecialchars(basename($reupload['file_path'])); ?>
                                                                        </div>
                                                                        <a href="<?php echo htmlspecialchars($reupload['file_path']); ?>" download class="btn btn-primary">
                                                                            <i class="fas fa-download me-2"></i> Download File
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
    
                                                <?php if ($doc['student_id'] == $user_id): ?>
                                                    <form action="" method="POST" class="d-inline-flex">
                                                        <input type="hidden" name="delete_document" value="<?php echo $doc['id']; ?>">
                                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to move this document to Bin?');">
                                                            <i class="fas fa-trash me-2"></i> Move to Bin
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
    
                                            <!-- Comment Form -->
                                            <form action="" method="POST" enctype="multipart/form-data" class="mb-4">
                                                <input type="hidden" name="document_id" value="<?php echo $doc['id']; ?>">
                                                <div class="mb-3">
                                                    <label for="comment" class="form-label">Add Comment</label>
                                                    <textarea name="comment" class="form-control" id="comment" placeholder="Write your comment here..." rows="2" required></textarea>
                                                </div>
                                                <div class="d-grid">
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="fas fa-paper-plane me-2"></i>Post Comment
                                                    </button>
                                                </div>
                                            </form>
    
                                            <!-- Display Comments and Replies -->
                                            <h6 class="mb-3"><i class="fas fa-comments me-2"></i>Discussion</h6>
                                            <?php
                                            $comment_sql = "SELECT c.*, u.firstname, u.lastname 
                                                    FROM comments c 
                                                    JOIN userss u ON c.user_id = u.id 
                                                    WHERE c.document_id = ? 
                                                    AND c.parent_comment_id IS NULL 
                                                    AND (c.comment_type = 'regular' OR c.comment_type IS NULL)
                                                    AND c.is_revision = 0
                                                    ORDER BY c.created_at ASC";
                                            $stmt = $conn->prepare($comment_sql);
                                            $stmt->bind_param("i", $doc['id']);
                                            $stmt->execute();
                                            $comments = $stmt->get_result();
    
                                            while ($comment = $comments->fetch_assoc()):
                                                $comment_class = $comment['comment_type'] == 'revision' ? 'revision-comment' : '';
                                            ?>
                                                <div class="comment-box <?php echo $comment_class; ?>">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <div class="d-flex align-items-center">
                                                            <img src="uploads/<?php echo htmlspecialchars($doc['profile_picture']); ?>" class="profile-pic me-2" width="30" height="30">
                                                            <strong><?php echo htmlspecialchars($comment['firstname'] . ' ' . $comment['lastname']); ?></strong>
                                                            <?php if ($comment['comment_type'] == 'revision'): ?>
                                                                <span class="badge bg-info ms-2">Revision</span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <small class="text-muted"><?php echo htmlspecialchars($comment['created_at']); ?></small>
                                                    </div>
                                                    <p class="mb-2"><?php echo htmlspecialchars($comment['comment']); ?></p>
                                                    
                                                    <?php if (!empty($comment['file_path'])): ?>
                                                        <div class="mb-2">
                                                            <a href="<?php echo htmlspecialchars($comment['file_path']); ?>" download class="btn btn-sm btn-primary">
                                                                <i class="fas fa-download me-2"></i>Download Attachment
                                                            </a>
                                                        </div>
                                                    <?php endif; ?>
                                                    
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <button class="btn btn-sm btn-outline-secondary" onclick="toggleReplyForm(<?php echo $comment['id']; ?>)">
                                                            <i class="fas fa-reply me-2"></i>Reply
                                                        </button>
                                                        
                                                        <?php if ($user_role == "Admin" || $comment['user_id'] == $user_id): ?>
                                                            <form action="" method="POST" class="d-inline">
                                                                <input type="hidden" name="delete_comment" value="<?php echo $comment['id']; ?>">
                                                                <button type="submit" class="btn btn-link p-0 text-danger" onclick="return confirm('Are you sure you want to delete this comment?');">
                                                                    <i class="fas fa-trash-alt me-1"></i>Delete
                                                                </button>
                                                            </form>
                                                        <?php endif; ?>
                                                    </div>
                                                    
                                                    <!-- Reply Form (Hidden by Default) -->
                                                    <div id="reply-form-<?php echo $comment['id']; ?>" class="mt-3" style="display: none;">
                                                        <form action="" method="POST" enctype="multipart/form-data">
                                                            <input type="hidden" name="document_id" value="<?php echo $doc['id']; ?>">
                                                            <input type="hidden" name="parent_comment_id" value="<?php echo $comment['id']; ?>">
                                                            <div class="mb-2">
                                                                <textarea name="comment" class="form-control" placeholder="Write your reply..." rows="2" required></textarea>
                                                            </div>
                                                            <div class="d-flex justify-content-end">
                                                                <button type="submit" class="btn btn-sm btn-success">
                                                                    <i class="fas fa-paper-plane me-2"></i>Post Reply
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    
                                                    <!-- Fetch and Display Replies -->
                                                    <?php
                                                    $reply_sql = "SELECT c.*, u.firstname, u.lastname 
                                                            FROM comments c 
                                                            JOIN userss u ON c.user_id = u.id 
                                                            WHERE c.parent_comment_id = ? 
                                                            ORDER BY c.created_at ASC";
                                                    $stmt = $conn->prepare($reply_sql);
                                                    $stmt->bind_param("i", $comment['id']);
                                                    $stmt->execute();
                                                    $replies = $stmt->get_result();
    
                                                    while ($reply = $replies->fetch_assoc()):
                                                        $reply_class = $reply['comment_type'] == 'revision' ? 'revision-comment' : '';
                                                    ?>
                                                        <div class="reply mt-3">
                                                            <div class="comment-box <?php echo $reply_class; ?>">
                                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                                    <div class="d-flex align-items-center">
                                                                        <img src="uploads/<?php echo htmlspecialchars($doc['profile_picture']); ?>" class="profile-pic me-2" width="30" height="30">
                                                                        <strong><?php echo htmlspecialchars($reply['firstname'] . ' ' . $reply['lastname']); ?></strong>
                                                                        <?php if ($reply['comment_type'] == 'revision'): ?>
                                                                            <span class="badge bg-info ms-2">Revision</span>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                    <small class="text-muted"><?php echo htmlspecialchars($reply['created_at']); ?></small>
                                                                </div>
                                                                <p class="mb-2"><?php echo htmlspecialchars($reply['comment']); ?></p>
                                                                
                                                                <?php if (!empty($reply['file_path'])): ?>
                                                                    <div class="mb-2">
                                                                        <a href="<?php echo htmlspecialchars($reply['file_path']); ?>" download class="btn btn-sm btn-primary">
                                                                            <i class="fas fa-download me-2"></i>Download Attachment
                                                                        </a>
                                                                    </div>
                                                                <?php endif; ?>
                                                                
                                                                <?php if ($user_role == "Admin" || $reply['user_id'] == $user_id): ?>
                                                                    <div class="text-end">
                                                                        <form action="" method="POST" class="d-inline">
                                                                            <input type="hidden" name="delete_comment" value="<?php echo $reply['id']; ?>">
                                                                            <button type="submit" class="btn btn-link p-0 text-danger" onclick="return confirm('Are you sure you want to delete this reply?');">
                                                                                <i class="fas fa-trash-alt me-1"></i>Delete
                                                                            </button>
                                                                        </form>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    <?php endwhile; ?>
                                                </div>
                                            <?php endwhile; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endwhile; ?>
    
                            <?php if (!$has_closed_documents): ?>
                                <div class="empty-state">
                                    <i class="far fa-check-circle fa-3x mb-3"></i>
                                    <h4>No completed documents yet</h4>
                                    <p class="text-muted">When you complete document revisions, they'll appear here.</p>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="far fa-folder-open fa-3x mb-3"></i>
                            <h4>No documents uploaded yet</h4>
                            <p class="text-muted"><?php echo $user_role == "Student" ? "Upload your first document to get started!" : "When students upload documents, they'll appear here."; ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    
        <footer class="text-center py-3">
            <div class="container">
                <p class="mb-0">&copy; 2025 InterAsk. All rights reserved.</p>
            </div>
        </footer>
    
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            function confirmDelete(documentId) {
                if (confirm('Are you sure you want to delete this document? It will be moved to Bin.')) {
                    document.getElementById('deleteForm' + documentId).submit();
                }
            }
    
            function toggleReplyForm(commentId) {
                const replyForm = document.getElementById(`reply-form-${commentId}`);
                if (replyForm.style.display === "none") {
                    replyForm.style.display = "block";
                } else {
                    replyForm.style.display = "none";
                }
            }
    
            // Enable deadline input when a file is chosen
            document.getElementById('documentInput').addEventListener('change', function() {
                const deadlineInput = document.getElementById('deadlineInput');
                if (this.files.length > 0) {
                    deadlineInput.disabled = false;
                } else {
                    deadlineInput.disabled = true;
                }
            });
    
            // Rating system
            function setRating(rating, docId) {
                const stars = document.querySelectorAll(`#feedbackModal${docId} .star`);
                const ratingInput = document.getElementById(`rating-input-${docId}`);
    
                // Update star display
                stars.forEach((star, index) => {
                    if (index < rating) {
                        star.classList.add('active');
                    } else {
                        star.classList.remove('active');
                    }
                });
    
                // Update hidden input value
                ratingInput.value = rating;
            }
    
            // Initialize with default rating of 5
            document.addEventListener('DOMContentLoaded', function() {
                const modals = document.querySelectorAll('[id^="feedbackModal"]');
                modals.forEach(modal => {
                    const docId = modal.id.replace('feedbackModal', '');
                    setRating(5, docId); // Set default rating to 5
                });
            });
        </script>
    </body>
    
    </html>
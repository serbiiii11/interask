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

if (!isset($_SESSION["user_id"])) {
    die("You must be logged in to view documents.");
}

$user_id = $_SESSION["user_id"];
$educator_id = isset($_GET["educator_id"]) ? intval($_GET["educator_id"]) : 0;

// Validate input
if ($educator_id <= 0) {
    die("Invalid educator selection.");
}

// Check if the user is the student who hired or the hired educator
$check_sql = "SELECT * FROM hired_educator WHERE (student_id = ? OR educator_id = ?) AND educator_id = ?";
$stmt = $conn->prepare($check_sql);
$stmt->bind_param("iii", $user_id, $user_id, $educator_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("You are not authorized to view these documents.");
}

// Fetch uploaded documents
$doc_sql = "SELECT d.*, u.profile_picture, u.firstname, u.lastname FROM documents d JOIN userss u ON d.student_id = u.id WHERE d.educator_id = ?";
$stmt = $conn->prepare($doc_sql);
$stmt->bind_param("i", $educator_id);
$stmt->execute();
$docs = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Documents</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 700px;
            margin-top: 50px;
        }
        .post-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
        }
        .post-header {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .profile-pic {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            background-color: #ddd;
        }
        .post-content {
            margin-top: 10px;
        }
        .download-btn {
            background-color: #6264a7;
            color: white;
            border: none;
        }
        .download-btn:hover {
            background-color: #464775;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="mb-4">Uploaded Documents</h2>

    <?php if ($docs->num_rows > 0): ?>
        <?php while ($doc = $docs->fetch_assoc()): ?>
            <div class="post-box">
                <div class="post-header">
                    <img src="uploads/<?php echo htmlspecialchars($doc['profile_picture']); ?>" class="profile-pic" alt="Profile Picture">
                    <div>
                        <strong><?php echo htmlspecialchars($doc['firstname'] . ' ' . $doc['lastname']); ?></strong>
                        <p class="text-muted mb-0">Uploaded on <?php echo htmlspecialchars($doc['upload_date']); ?></p>
                    </div>
                </div>
                <div class="post-content">
                    <p><strong><?php echo htmlspecialchars($doc['file_name']); ?></strong></p>
                    <a href="<?php echo htmlspecialchars($doc['file_path']); ?>" download class="btn download-btn">Download</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info">No documents uploaded yet.</div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

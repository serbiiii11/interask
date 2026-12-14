<?php
session_start();

// Ensure the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Ensure the user is a student
if ($_SESSION["user_as"] != 'Student') {
    header("Location: homepage.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sadproj";

// Connect to the database
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION["user_id"];

// Handle Restore by Student (Deadline Extension)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["restore_document"])) {
    $document_id = intval($_POST["document_id"]);
    $new_deadline = $_POST["new_deadline"];

    // Update the document with the new deadline
    $update_sql = "UPDATE documents SET deadline = ?, status = 'active' WHERE id = ? AND student_id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("sii", $new_deadline, $document_id, $user_id);

    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">Deadline extended successfully!</div>';
    } else {
        $message = '<div class="alert alert-danger">Error extending deadline: ' . $stmt->error . '</div>';
    }
}

// Fetch past due documents
$past_due_sql = "SELECT d.*, u.profile_picture, u.firstname, u.lastname 
                 FROM documents d 
                 JOIN userss u ON d.student_id = u.id 
                 WHERE d.student_id = ? 
                 AND d.deadline <= NOW()
                 ORDER BY d.deadline DESC";
$stmt = $conn->prepare($past_due_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$past_due_docs = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Past Due Documents</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #eef2f3;
            font-family: 'Arial', sans-serif;
            padding-top: 70px;
            margin-top: 100px;
            margin-bottom: 100px;
            padding: 20px;
        }
        .container {
            max-width: 700px;
            margin-top: 20px;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            background: #ffffff;
        }
        .profile-pic {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            background-color: #ddd;
            border: 2px solid #007bff;
        }
        .download-btn {
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            transition: 0.3s;
        }
        .download-btn:hover {
            background-color: #0056b3;
        }
        .navbar-brand {
            font-family: 'Pacifico', cursive;
            font-size: 24px;
            color: #fff !important;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-secondary fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">INTERASK</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="homepage.php">
                        <i class="fas fa-home"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pastdue.php">
                        <i class="fas fa-calendar-times"></i>Past Due
                    </a>
                </li>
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

<div class="container">
    <h2 class="mb-4">Past Due Documents</h2>

    <?php if (isset($message)): ?>
        <?php echo $message; ?>
    <?php endif; ?>

    <?php if ($past_due_docs->num_rows > 0): ?>
        <?php while ($doc = $past_due_docs->fetch_assoc()): ?>
            <div class="card p-4 mb-3">
                <div class="d-flex align-items-center">
                    <img src="uploads/<?php echo htmlspecialchars($doc['profile_picture']); ?>" class="profile-pic" alt="Profile Picture">
                    <div class="ms-3">
                        <strong><?php echo htmlspecialchars($doc['firstname'] . ' ' . $doc['lastname']); ?></strong>
                        <p class="text-muted mb-0">Uploaded on <?php echo htmlspecialchars($doc['upload_date']); ?></p>
                    </div>
                </div>
                <p class="mt-2"><strong><?php echo htmlspecialchars($doc['file_name']); ?></strong></p>
                <p class="text-muted">Deadline: <?php echo htmlspecialchars($doc['deadline']); ?></p>

                <!-- Restore Button -->
                <button type="button" class="btn btn-warning w-100 mt-2" data-bs-toggle="modal" data-bs-target="#restoreModal<?php echo $doc['id']; ?>">
                    <i class="fas fa-upload"></i> Extend 
                </button>

                <!-- Restore Modal -->
                <div class="modal fade" id="restoreModal<?php echo $doc['id']; ?>" tabindex="-1" aria-labelledby="restoreModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="restoreModalLabel">Restore Document</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="" method="POST">
                                    <input type="hidden" name="document_id" value="<?php echo $doc['id']; ?>">
                                    <div class="mb-3">
                                        <label for="new_deadline">New Deadline:</label>
                                        <input type="datetime-local" name="new_deadline" class="form-control" id="new_deadline" required>
                                    </div>
                                    <button type="submit" name="restore_document" class="btn btn-primary">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info">No past due documents found.</div>
    <?php endif; ?>
</div>

<footer class="text-center py-3 mt-4">
    <p>&copy; 2025 InterAsk. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
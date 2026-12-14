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
    die("You must be logged in to upload documents.");
}

$student_id = $_SESSION["user_id"];
$educator_id = isset($_GET["educator_id"]) ? intval($_GET["educator_id"]) : 0;

// Validate input
if ($educator_id <= 0) {
    die("Invalid educator selection.");
}

// Check if the student hired this educator
$check_sql = "SELECT * FROM hired_educator WHERE student_id = ? AND educator_id = ?";
$stmt = $conn->prepare($check_sql);
$stmt->bind_param("ii", $student_id, $educator_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("You are not authorized to upload documents for this educator.");
}

// Handle file upload
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["document"])) {
    $upload_dir = "uploads/";
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_name = basename($_FILES["document"]["name"]);
    $file_size = $_FILES["document"]["size"];
    $file_tmp = $_FILES["document"]["tmp_name"];
    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
    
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
            $insert_sql = "INSERT INTO documents (student_id, educator_id, file_name, file_path, upload_date) VALUES (?, ?, ?, ?, NOW())";
            $stmt = $conn->prepare($insert_sql);
            $stmt->bind_param("iiss", $student_id, $educator_id, $file_name, $file_path);
            if ($stmt->execute()) {
                $message = '<div class="alert alert-success">File uploaded successfully! Redirecting...</div>';
                echo "<script>setTimeout(function(){ window.location.href='view_documents.php?educator_id=$educator_id'; }, 2000);</script>";
            } else {
                $message = '<div class="alert alert-danger">Error uploading file: ' . $stmt->error . '</div>';
            }
        } else {
            $message = '<div class="alert alert-danger">File upload failed.</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #2b2d42; /* Teams-like background */
            color: #ffffff;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 500px;
            margin-top: 100px;
            background: #3b3e58;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        .btn-upload {
            background-color: #6264a7;
            border: none;
            color: white;
        }
        .btn-upload:hover {
            background-color: #464775;
        }
        .form-control {
            background: #575a89;
            color: white;
            border: none;
        }
        .form-control:focus {
            background: #575a89;
            color: white;
            box-shadow: none;
        }
        .alert {
            font-size: 14px;
            margin-top: 10px;
        }
        .back-btn {
            margin-top: 15px;
            color: white;
        }
        .back-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Upload Document</h2>
    <p class="text-muted">Select a file to upload for the educator.</p>

    <?php echo $message; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <input type="file" name="document" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-upload w-100">Upload</button>
    </form>

    <a href="view_documents.php?educator_id=<?php echo $educator_id; ?>" class="back-btn">View Uploaded Documents</a>
    <a href="educator_list.php" class="btn btn-secondary mt-3">Back to Educators List</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

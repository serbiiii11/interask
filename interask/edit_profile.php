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

// Ensure user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$message = "";

// Fetch user details
$stmt = $conn->prepare("SELECT firstname, lastname, profile_picture FROM userss WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_firstname = htmlspecialchars($_POST['firstname']);
    $new_lastname = htmlspecialchars($_POST['lastname']);

    // Update password if provided
    if (!empty($_POST['new_password'])) {
        $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $password_stmt = $conn->prepare("UPDATE userss SET password = ? WHERE username = ?");
        $password_stmt->bind_param("ss", $new_password, $username);
        $password_stmt->execute();
        $password_stmt->close();
    }

    // Handle profile picture upload
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $photo_name = uniqid() . '_' . basename($_FILES['profile_picture']['name']);
        $photo_tmp = $_FILES['profile_picture']['tmp_name'];
        $photo_path = "uploads/" . $photo_name;
        move_uploaded_file($photo_tmp, $photo_path);

        // Update database with new picture
        $picture_stmt = $conn->prepare("UPDATE userss SET profile_picture = ? WHERE username = ?");
        $picture_stmt->bind_param("ss", $photo_name, $username);
        $picture_stmt->execute();
        $picture_stmt->close();
    }

    // Update first name and last name
    $update_stmt = $conn->prepare("UPDATE userss SET firstname = ?, lastname = ? WHERE username = ?");
    $update_stmt->bind_param("sss", $new_firstname, $new_lastname, $username);
    if ($update_stmt->execute()) {
        $message = "<div class='alert alert-success'>Profile updated successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error updating profile.</div>";
    }
    $update_stmt->close();

    // Refresh user data
    header("Location: edit_profile.php");
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color:rgb(137, 150, 163);
        }
        .profile-container {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solidrgb(17, 0, 114);
            display: block;
            margin: 0 auto 15px;
        }
        .btn-custom {
            background-color:rgb(103, 112, 247);
            border: none;
            color: white;
            font-weight: bold;
        }
        .btn-custom:hover {
            background-color:rgb(179, 170, 247);
        }
    </style>
</head>
<body>

<div class="container profile-container">
    <h2 class="text-center">Edit Profile</h2>
    <?php echo $message; ?>
    
    <img src="<?php echo $user['profile_picture'] ? 'uploads/' . $user['profile_picture'] : 'default.jpg'; ?>" class="profile-img" alt="Profile Picture">

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">First Name</label>
            <input type="text" class="form-control" name="firstname" value="<?php echo htmlspecialchars($user['firstname']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Last Name</label>
            <input type="text" class="form-control" name="lastname" value="<?php echo htmlspecialchars($user['lastname']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">New Password (Leave blank if not changing)</label>
            <input type="password" class="form-control" name="new_password">
        </div>
        <div class="mb-3">
            <label class="form-label">Update Profile Picture</label>
            <input type="file" class="form-control" name="profile_picture">
        </div>
        <button type="submit" class="btn btn-custom w-100">Save Changes</button>
        <a href="profile.php" class="btn btn-secondary w-100 mt-2">Back to Profile</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

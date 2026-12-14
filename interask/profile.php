<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sadproj";



$conn = new mysqli($servername, $username, $password, $dbname);

$user_role = $_SESSION["user_as"]; // Assuming role is stored in session during login

if ($user_role !== 'Student' && $user_role !== 'Educator' && $user_role !== 'Admin') {
    die("Invalid user role.");
}

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Fetch user details
$stmt = $conn->prepare("SELECT firstname, lastname, dob, email, phone, user_as, profile_picture FROM userss WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color:rgb(95, 104, 113);
        }
        .profile-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgb(173, 177, 246);
        }
        .btn-custom {
            background-color:rgb(53, 55, 175);
            border: none;
            color: white;
            font-weight: bold;
        }
        .btn-custom:hover {
            background-color:rgb(121, 126, 194);
        }
    </style>
</head>
<body>

<div class="container profile-container">
    <h2 class="mb-3">Your Profile</h2>
    <img src="<?php echo $user['profile_picture'] ? 'uploads/' . htmlspecialchars($user['profile_picture']) : 'default.jpg'; ?>" class="profile-img mb-3" alt="Profile Picture">
    <h3><?php echo htmlspecialchars($user['firstname'] . " " . $user['lastname']); ?></h3>
    <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($user['dob']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
    <p><strong>Role:</strong> <?php echo htmlspecialchars($user['user_as']); ?></p>

    <a href="edit_profile.php" class="btn btn-custom w-100 mt-3">Edit Profile</a>
    <a href="homepage.php" class="btn btn-secondary w-100 mt-2">Back to Homepage</a>

    <!-- Show Admin Panel Button Only for Admins -->
    <?php if ($user['user_as'] === 'Admin'): ?>
        
        <a href="admin.php" class="btn btn-warning w-100 mt-2">Admin Panel</a>
    <?php endif; ?>

    <!-- Show Extra Button Only for Educators and Admins -->
    <?php if ($user['user_as'] === 'Admin' || $user['user_as'] === 'Educator'): ?>
        <a href="educator_dashboard.php" class="btn btn-info w-100 mt-2">Educator Dashboard</a>
    <?php endif; ?>
    
    <a href="logout.php" class="btn btn-danger w-100 mt-2">Logout</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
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
            max-width: 800px;
            margin-top: 20px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background: #ffffff;
            margin-bottom: 20px;
            padding: 20px;
            border: 2px solid transparent; /* Transparent border by default */
            transition: box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .card:hover {
            border-color: #a8d5e2; /* Pastel blue border on hover */
            box-shadow: 0 0 15px 5px rgba(168, 213, 226, 0.6); /* Glow effect */
        }
        .profile-pic {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #007bff;
        }
        .btn-primary, .btn-success, .btn-warning, .btn-danger {
            transition: background-color 0.3s ease, transform 0.3s ease;
        }
        .btn-primary:hover, .btn-success:hover, .btn-warning:hover, .btn-danger:hover {
            transform: translateY(-2px);
        }
        .navbar {
            background-color: #6c757d !important;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand {
            font-family: 'Pacifico', cursive;
            font-size: 24px;
            color: #fff !important;
        }
        .nav-link i {
            margin-right: 8px;
        }
        footer {
            background-color: #f8f9fa;
            padding: 20px;
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
            z-index: 1000;
            text-align: center;
        }
        .btn-warning {
            background-color: #ffc107;
            color: #000;
            border: none;
            transition: 0.3s;
        }
        .btn-warning:hover {
            background-color: #e0a800;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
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
                <?php if ($_SESSION["user_as"] == "Student"): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="educator.php">
                            <i class="fas fa-user-graduate"></i>Direct Requests
                        </a>
                    </li>
                <?php elseif ($_SESSION["user_as"] == "Educator"): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="students.php">
                            <i class="fas fa-archive"></i>Students Requests
                        </a>
                    </li>
                <?php endif; ?>
                <?php if ($_SESSION["user_as"] == "Educator"): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="educatorhistory.php">
                            <i class="fas fa-history"></i> History
                        </a>
                    </li>
                <?php endif; ?>
                <?php if ($_SESSION["user_as"] == "Student"): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="educator_list.php">
                            <i class="fas fa-users"></i>Educator Services
                        </a>
                    </li>
                <?php elseif ($_SESSION["user_as"] == "Educator"): ?>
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

<!-- About Content -->
<div class="container mt-5">
    <div class="card">
        <h1 class="text-center mb-4">About Us</h1>
        <p class="text-muted text-center">At InterAsk, we bridge the gap between students and academic Educator, creating a seamless platform for high-quality feedback on academic writing. Our mission is to empower students by providing insightful reviews, constructive critiques, and expert guidance to improve their written works.</p>
        <p class="text-muted text-center">Students can easily upload their academic papers, set deadlines, and track the feedback process. Educator, on the other hand, have the opportunity to assist students by providing detailed feedback, re-uploading improved versions, and receiving ratings based on their work. Meanwhile, administrators ensure smooth system operations by managing user concerns, handling payments, and maintaining platform integrity.</p>
        <p class="text-muted text-center">InterAsk is more than just a feedback platform—it’s a collaborative learning environment that fosters academic growth and excellence. Whether you're a student looking to refine your work or an expert eager to share knowledge and gain extra income, InterAsk is your go-to solution for quality academic feedback.</p>
    </div>
</div>

<!-- Footer -->
<footer class="text-center py-3 mt-4">
    <p>&copy; 2025 InterAsk. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
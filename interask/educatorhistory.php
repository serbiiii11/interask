    <?php
    session_start();
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "sadproj";

    // Connect to the database
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Ensure the user is logged in
    if (!isset($_SESSION["user_id"])) {
        die("You must be logged in to access this page.");
    }

    $user_id = $_SESSION["user_id"];
    $user_role = $_SESSION["user_as"]; // Assuming role is stored in session during login

   // Fetch Ratings
$ratings_sql = "SELECT r.*, u.firstname, u.lastname 
FROM ratings r 
JOIN userss u ON r.user_id = u.id 
JOIN documents d ON r.document_id = d.id 
WHERE d.educator_id = ? 
ORDER BY r.rated_at DESC";
$stmt = $conn->prepare($ratings_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$ratings = $stmt->get_result();
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Educator History</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <style>
            body {
                background-color: #eef2f3;
                font-family: 'Arial', sans-serif;
                padding-top: 70px;
            }
            .container {
                max-width: 800px;
                margin-top: 20px;
            }
            .card {
                border-radius: 10px;
                box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
                background: #ffffff;
                margin-bottom: 20px;
            }
            .profile-pic {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                object-fit: cover;
                background-color: #ddd;
                border: 2px solid #007bff;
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
                        <a class="nav-link" href="educatorhistory.php">
                            <i class="fas fa-history"></i>History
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
    <h2 class="mb-4">Ratings</h2>
    <?php if ($ratings->num_rows > 0): ?>
        <?php while ($rating = $ratings->fetch_assoc()): ?>
            <div class="card p-4">
                <div class="d-flex align-items-center">
                    <img src="uploads/<?php echo htmlspecialchars($rating['profile_picture']); ?>" class="profile-pic" alt="Profile Picture">
                    <div class="ms-3">
                        <strong><?php echo htmlspecialchars($rating['firstname'] . ' ' . $rating['lastname']); ?></strong>
                        <p class="text-muted mb-0">Rated on <?php echo htmlspecialchars($rating['rated_at']); ?></p>
                    </div>
                </div>
                <p class="mt-2">Rating: <?php echo htmlspecialchars($rating['rating']); ?>/5</p>
                <p><?php echo htmlspecialchars($rating['comment']); ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info">No ratings found.</div>
    <?php endif; ?>
</div>  

    <footer class="text-center py-3 mt-4">
        <p>&copy; 2025 InterAsk. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
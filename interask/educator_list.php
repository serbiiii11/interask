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

// Check if user is logged in and is either a Student or an Educator
if (!isset($_SESSION['user_id']) || ($_SESSION['user_as'] !== 'Student' && $_SESSION['user_as'] !== 'Educator')) {
    die("Unauthorized access.");
}


$student_id = $_SESSION['user_id']; // Get logged-in student's ID

// Fetch Educator with average ratings and credentials
$sql = "SELECT u.id, u.firstname, u.lastname, u.education, u.email, u.phone, u.profile_picture, u.is_online,
               u.last_school_graduated, u.occupation, u.field_of_expertise,
               COALESCE(AVG(r.rating), 0) AS avg_rating
        FROM userss u
        LEFT JOIN educator_reviews r ON u.id = r.educator_id
        WHERE u.user_as = 'Educator'
        GROUP BY u.id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of Educators</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"> 
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { background-color: rgb(95, 104, 113); }
        .educator-container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .educator-card {
            display: flex;
            align-items: center;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            width: 100%;
        }
        .profile-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgb(173, 177, 246);
            margin-right: 15px;
        }
        .educator-info {
            flex-grow: 1;
            text-align: left;
        }
        .stars {
            font-size: 20px;
            color: gold;
            cursor: pointer;
        }
        .stars .fa-star {
            transition: color 0.2s;
        }
        .stars .fa-star:hover, .stars .fa-star.active {
            color: orange;
        }
        .online { color: green; font-weight: bold; }
        .offline { color: red; font-weight: bold; }
    </style>
</head>
<body>

<div class="container educator-container">
    <h2 class="mb-4">List of Educators</h2>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <?php
            // Check if this student has hired the educator
            $educator_id = $row['id'];
            $hire_check = $conn->query("SELECT * FROM hired_educator WHERE student_id = $student_id AND educator_id = $educator_id");
            $has_hired = $hire_check->num_rows > 0;
            ?>
            <div class="educator-card">
                <img src="<?php echo $row['profile_picture'] ? 'uploads/' . htmlspecialchars($row['profile_picture']) : 'default.jpg'; ?>" class="profile-img" alt="Educator Image">
                <div class="educator-info">
                    <h5><?php echo htmlspecialchars($row['firstname'] . " " . $row['lastname']); ?></h5>
                    <p><strong>Education:</strong> <?php echo htmlspecialchars($row['education']); ?></p>
                    <p><strong>Last School Graduated:</strong> <?php echo htmlspecialchars($row['last_school_graduated']); ?></p>
                    <p><strong>Occupation:</strong> <?php echo htmlspecialchars($row['occupation']); ?></p>
                    <p><strong>Field of Expertise:</strong> <?php echo htmlspecialchars($row['field_of_expertise']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?></p>
                    <p class="<?php echo $row['is_online'] ? 'online' : 'offline'; ?>">
                        <?php echo $row['is_online'] ? 'Online' : 'Offline'; ?>
                    </p>

                    <!-- Interactive Star Rating -->
                    <div class="stars" data-educator-id="<?php echo $row['id']; ?>">
                        <?php 
                            $rating = round($row['avg_rating']);
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $rating) {
                                    echo '<i class="fas fa-star" data-value="'.$i.'"></i>';
                                } else {
                                    echo '<i class="far fa-star" data-value="'.$i.'"></i>';
                                }
                            }
                        ?>
                    </div>

                    <a href="hire_educator.php?educator_id=<?php echo $row['id']; ?>" class="btn btn-success">Hire Educator</a>

                    <?php if ($has_hired): ?>
                        <a href="../phpmailer/form.php" class="btn btn-warning">Contact Educator</a>
                    <?php else: ?>
                        <button class="btn btn-warning" disabled>Contact Educator</button>
                    <?php endif; ?>

                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No Educators found.</p>
    <?php endif; ?>

    <a href="homepage.php" class="btn btn-secondary w-100 mt-3">Back to Homepage</a>
</div>

<script>
$(document).ready(function(){
    $(".stars i").click(function(){
        var rating = $(this).data("value"); 
        var educator_id = $(this).parent().data("educator-id");

        $.ajax({
            url: "submit_rating.php",
            method: "POST",
            data: {educator_id: educator_id, rating: rating},
            success: function(response) {
                location.reload(); // Refresh to update rating
            }
        });
    });
});
</script>

</body>
</html>
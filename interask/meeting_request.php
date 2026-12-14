<?php
session_start();

// Correct PHPMailer includes for Composer installation
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Database connection
$host = '127.0.0.1';
$db   = 'sadproj';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $conn = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user details
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM userss WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($user['user_as'] !== 'Student') {
    header("Location: unauthorized.php");
    exit();
}

// Get educator ID from URL parameter
if (!isset($_GET['educator_id'])) {
    header("Location: educator_list.php");
    exit();
}

$educator_id = (int)$_GET['educator_id'];

// Get educator details with all available information
$stmt = $conn->prepare("SELECT * FROM userss WHERE id = ? AND user_as = 'Educator'");
$stmt->execute([$educator_id]);
$educator = $stmt->fetch();

if (!$educator) {
    header("Location: educator_list.php");
    exit();
}

// Get the latest pending meeting request for this educator-student pair
$stmt = $conn->prepare("SELECT * FROM meeting_requests 
                       WHERE student_id = ? AND educator_id = ? AND status = 'Pending'
                       ORDER BY id DESC LIMIT 1");
$stmt->execute([$user_id, $educator_id]);
$meeting_request = $stmt->fetch();
$meeting_id = $meeting_request ? $meeting_request['id'] : null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize inputs
    $name = htmlspecialchars(trim($_POST['name']));
    $meet_link = htmlspecialchars(trim($_POST['meet_link']));
    $reason = htmlspecialchars(trim($_POST['reason']));
    $when = htmlspecialchars(trim($_POST['when']));
    
    $educator_email = $educator['email'];

    // Basic validation
    if (empty($name) || empty($meet_link) || empty($reason) || empty($when)) {
        $error = "All fields are required!";
    } elseif (!filter_var($meet_link, FILTER_VALIDATE_URL)) {
        $error = "Please enter a valid meeting link URL";
    } else {
        try {
            $mail = new PHPMailer(true);

            $smtpUsername = getenv('INTERASK_SMTP_USERNAME');
            $smtpPassword = getenv('INTERASK_SMTP_PASSWORD');
            if ($smtpUsername === false || $smtpUsername === '' || $smtpPassword === false || $smtpPassword === '') {
                throw new \PHPMailer\PHPMailer\Exception('SMTP credentials are not configured.');
            }
            
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $smtpUsername;
            $mail->Password   = $smtpPassword;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            
            // Recipients
            $mail->setFrom($smtpUsername, 'InterAsk System');
            $mail->addAddress($educator_email);
            $mail->addReplyTo($user['email'], $name);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Meeting Request from ' . $name;
            $mail->Body    = "
                <h2>Meeting Request</h2>
                <p><strong>Student Name:</strong> {$name}</p>
                <p><strong>Student Email:</strong> {$user['email']}</p>
                <p><strong>Meet Link:</strong> <a href='{$meet_link}'>{$meet_link}</a></p>
                <p><strong>Reason for Meeting:</strong> {$reason}</p>
                <p><strong>Proposed Time:</strong> {$when}</p>
                <p>Please respond to this request at your earliest convenience.</p>
            ";

            if ($mail->send()) {
                $success = 'Your meeting request has been sent successfully to ' . htmlspecialchars($educator['firstname'] . ' ' . $educator['lastname']) . '!';
                
                // Store the request in database
                $stmt = $conn->prepare("INSERT INTO meeting_requests 
                    (student_id, educator_id, student_name, educator_email, meet_link, reason, proposed_time, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')");
                $stmt->execute([
                    $user_id,
                    $educator_id,
                    $name,
                    $educator_email,
                    $meet_link,
                    $reason,
                    $when
                ]);
                
                // Get the newly created meeting ID
                $meeting_id = $conn->lastInsertId();
                
                // Set the fixed payment amount for this meeting
                $meeting_payment = 1200;
                $stmt = $conn->prepare("UPDATE meeting_requests 
                                     SET payment_amount = ?
                                     WHERE id = ?");
                $stmt->execute([$meeting_payment, $meeting_id]);
            }
            
        } catch (Exception $e) {
            $error = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            file_put_contents('error.log', date('Y-m-d H:i:s') . " - Error sending email: " . $e->getMessage() . "\n", FILE_APPEND);
        }
    }
}

// Display success/error messages
if (isset($_SESSION['rating_success'])) {
    $rating_success = $_SESSION['rating_success'];
    unset($_SESSION['rating_success']);
}
if (isset($_SESSION['rating_error'])) {
    $rating_error = $_SESSION['rating_error'];
    unset($_SESSION['rating_error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Meeting with <?php echo htmlspecialchars($educator['firstname'] . ' ' . $educator['lastname']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        
        /* Educator Profile Styles */
        .educator-profile {
            display: flex;
            align-items: flex-start;
            background-color: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 5px solid #4CAF50;
        }
        .educator-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #4CAF50;
            margin-right: 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .educator-details {
            flex: 1;
        }
        .educator-name {
            font-size: 1.6rem;
            margin-bottom: 10px;
            color: #2c3e50;
            font-weight: 600;
        }
        .educator-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
        }
        .meta-item {
            display: flex;
            align-items: center;
            background-color: #e9f7ef;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        .meta-icon {
            margin-right: 7px;
            color: #28a745;
            font-size: 0.9rem;
        }
        .educator-bio {
            margin-top: 15px;
            color: #555;
            line-height: 1.7;
        }
        .educator-bio p {
            margin-bottom: 8px;
        }
        .credentials-section {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px dashed #ddd;
        }
        .credentials-section h4 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
        }
        .credentials-section h4 i {
            margin-right: 10px;
            color: #4CAF50;
        }
        .credential-item {
            margin-bottom: 10px;
            padding-left: 10px;
            border-left: 3px solid #4CAF50;
            display: flex;
            align-items: center;
        }
        .credential-item i {
            margin-right: 10px;
            color: #4CAF50;
            font-size: 1rem;
        }
        .status-badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-left: 10px;
            font-weight: 500;
        }
        .online {
            background-color: #28a745;
            color: white;
        }
        .offline {
            background-color: #6c757d;
            color: white;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #495057;
        }
        input[type="text"],
        input[type="url"],
        input[type="datetime-local"],
        textarea,
        select {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        input[type="text"]:focus,
        input[type="url"]:focus,
        input[type="datetime-local"]:focus,
        textarea:focus,
        select:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
        }
        textarea {
            height: 120px;
            resize: vertical;
        }
        .button-container {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        .btn-submit {
            background-color: #4CAF50;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 500;
            transition: background-color 0.3s;
        }
        .btn-submit:hover {
            background-color: #3e8e41;
        }
        .btn-back {
            background-color: #6c757d;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 500;
            transition: background-color 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .btn-back:hover {
            background-color: #5a6268;
            color: white;
        }
        .btn-back i {
            margin-right: 8px;
        }
        
        /* Alert Styles */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        /* Star Rating */
        .star-rating {
            display: inline-flex;
            align-items: center;
        }
        .star-rating i {
            color: gold;
            margin-right: 3px;
        }
        .rating-value {
            margin-left: 5px;
            font-weight: 600;
            color: #495057;
        }
        </style>
</head>
<body>
    <div class="container">
        <h1>Request a Meeting</h1>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($rating_success)): ?>
            <div class="alert alert-success"><?php echo $rating_success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($rating_error)): ?>
            <div class="alert alert-danger"><?php echo $rating_error; ?></div>
        <?php endif; ?>
        
        <!-- Educator Profile Section -->
        <div class="educator-profile">
            <img src="uploads/<?php echo htmlspecialchars($educator['profile_picture'] ?? 'default_educator.jpg'); ?>" 
                 class="educator-image" alt="<?php echo htmlspecialchars($educator['firstname'] . ' ' . $educator['lastname']); ?>">
            
            <div class="educator-details">
                <h2 class="educator-name">
                    <?php echo htmlspecialchars($educator['firstname'] . ' ' . $educator['lastname']); ?>
                    <span class="status-badge <?php echo $educator['is_online'] ? 'online' : 'offline'; ?>">
                        <?php echo $educator['is_online'] ? 'Online' : 'Offline'; ?>
                    </span>
                </h2>
                
                <!-- Rest of educator profile details -->
            </div>
        </div>
        
        <form action="meeting_request.php?educator_id=<?php echo $educator_id; ?>" method="post">
            <div class="form-group">
                <label for="name">Your Name:</label>
                <input type="text" id="name" name="name" 
                       value="<?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="meet_link">Meeting Link (Google Meet, Zoom, etc.):</label>
                <input type="url" id="meet_link" name="meet_link" placeholder="https://meet.google.com/abc-xyz-123" required>
            </div>
            
            <div class="form-group">
                <label for="reason">Reason for Meeting:</label>
                <textarea id="reason" name="reason" required placeholder="Please describe the purpose of this meeting..."></textarea>
            </div>
            
            <div class="form-group">
                <label for="when">Proposed Date & Time:</label>
                <input type="datetime-local" id="when" name="when" required>
            </div>
            
            <div class="button-container">
                <?php if (!isset($success)): ?>
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <i class="fas fa-paper-plane"></i> Send Meeting Request
                    </button>
                <?php elseif ($meeting_id): ?>
                    <button type="button" class="btn-submit" id="rateBtn" data-bs-toggle="modal" data-bs-target="#ratingModal" data-meeting-id="<?php echo $meeting_id; ?>">
                        <i class="fas fa-star"></i> Rate Meeting
                    </button>
                <?php endif; ?>
                <a href="educator.php" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Back to Educators
                </a>
            </div>
        </form>

        <!-- Rating Modal -->
        <div class="modal fade" id="ratingModal" tabindex="-1" aria-labelledby="ratingModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="ratingModalLabel">Rate Your Meeting</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="rate_meeting.php" method="post">
                        <div class="modal-body">
                            <input type="hidden" name="meeting_id" id="modalMeetingId" value="<?php echo $meeting_id; ?>">
                            <input type="hidden" name="educator_id" value="<?php echo $educator_id; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Rating (1-10):</label>
                                <div class="star-rating mb-2">
                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                        <i class="far fa-star fa-2x" data-rating="<?php echo $i; ?>" style="cursor: pointer; margin-right: 5px;"></i>
                                    <?php endfor; ?>
                                </div>
                                <input type="hidden" name="rating" id="ratingValue" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="meeting_comment" class="form-label">Comments about the meeting:</label>
                                <textarea class="form-control" id="meeting_comment" name="comment" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit Rating</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Star rating functionality
            const stars = document.querySelectorAll('.star-rating i');
            const ratingInput = document.getElementById('ratingValue');
            
            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const rating = parseInt(this.getAttribute('data-rating'));
                    ratingInput.value = rating;
                    
                    stars.forEach((s, index) => {
                        if (index < rating) {
                            s.classList.add('fas');
                            s.classList.remove('far');
                            s.style.color = '#ffc107';
                        } else {
                            s.classList.add('far');
                            s.classList.remove('fas');
                            s.style.color = '#6c757d';
                        }
                    });
                });
                
                // Hover effect
                star.addEventListener('mouseover', function() {
                    const hoverRating = parseInt(this.getAttribute('data-rating'));
                    stars.forEach((s, index) => {
                        if (index < hoverRating) {
                            s.style.color = '#ffc107';
                        }
                    });
                });
                
                star.addEventListener('mouseout', function() {
                    const currentRating = ratingInput.value ? parseInt(ratingInput.value) : 0;
                    stars.forEach((s, index) => {
                        if (index >= currentRating) {
                            s.style.color = '#6c757d';
                        }
                    });
                });
            });

            // Set up meeting ID for rating modal
            var ratingModal = document.getElementById('ratingModal');
            if (ratingModal) {
                ratingModal.addEventListener('show.bs.modal', function (event) {
                    var button = event.relatedTarget;
                    var meetingId = button.getAttribute('data-meeting-id');
                    var modal = this;
                    modal.querySelector('#modalMeetingId').value = meetingId;
                });
            }
        });
    </script>
</body>
</html>
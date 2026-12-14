<?php
session_start();
require 'vendor/autoload.php';

// Define payment constants
define('REVISION_PAYMENT', 750);
define('DIRECT_REVISION_PAYMENT', 150);
define('MEETING_PAYMENT', 1200);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sadproj";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_role = $_SESSION['user_as'];
if ($user_role !== 'Educator') {
    die("Access denied. This page is for educators only.");
}

$educator_id = $_SESSION['user_id'];

// Fetch educator details
$educator_sql = "SELECT firstname, lastname, email FROM userss WHERE id = ?";
$stmt = $conn->prepare($educator_sql);
$stmt->bind_param("i", $educator_id);
$stmt->execute();
$educator_result = $stmt->get_result();
$educator = $educator_result->fetch_assoc();

// Main feedback query
$feedback_sql = "SELECT 
                    r.id, r.rating, r.comment, r.rated_at, r.service_type, 
                    r.notification_sent, r.payment_amount, r.meeting_id,
                    d.file_name, d.file_path,
                    u.firstname, u.lastname, u.profile_picture,
                    m.meet_link, m.reason as meeting_reason, m.proposed_time,
                    (SELECT c.comment FROM comments c 
                     WHERE c.document_id = d.id AND c.user_id = r.educator_id
                     ORDER BY c.created_at DESC LIMIT 1) as revision_comment
                 FROM ratings r
                 LEFT JOIN documents d ON r.document_id = d.id
                 LEFT JOIN meeting_requests m ON r.service_type = 'meeting' AND m.id = r.meeting_id
                 JOIN userss u ON r.user_id = u.id
                 WHERE r.educator_id = ?
                 ORDER BY r.rated_at DESC";

$stmt = $conn->prepare($feedback_sql);
$stmt->bind_param("i", $educator_id);
$stmt->execute();
$feedbacks = $stmt->get_result();

// Calculate earnings
$earnings_sql = "SELECT SUM(
    CASE 
        WHEN r.service_type = 'revision' THEN 750
        WHEN r.service_type = 'direct_revision' THEN 150
        WHEN r.service_type = 'meeting' THEN 1200
        ELSE 0
    END
) as total_earnings
FROM ratings r
WHERE r.educator_id = ? AND DATE(r.rated_at) = CURDATE()";
$stmt = $conn->prepare($earnings_sql);
$stmt->bind_param("i", $educator_id);
$stmt->execute();
$earnings_result = $stmt->get_result();
$today_earnings = $earnings_result->fetch_assoc()['total_earnings'] ?? 0;

// Count new ratings for notification badge
$new_ratings_sql = "SELECT COUNT(*) as count FROM ratings r
                   WHERE r.educator_id = ? AND r.notification_sent = 0";
$stmt = $conn->prepare($new_ratings_sql);
$stmt->bind_param("i", $educator_id);
$stmt->execute();
$new_ratings = $stmt->get_result()->fetch_assoc()['count'];

// Function to send payment notification email
function sendPaymentEmail($educator_email, $educator_name, $student_name, $document_name, $payment, $service_type, $feedback) {
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        $smtpUsername = getenv('INTERASK_SMTP_USERNAME');
        $smtpPassword = getenv('INTERASK_SMTP_PASSWORD');
        if ($smtpUsername === false || $smtpUsername === '' || $smtpPassword === false || $smtpPassword === '') {
            throw new \PHPMailer\PHPMailer\Exception('SMTP credentials are not configured.');
        }

        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $smtpUsername;
        $mail->Password = $smtpPassword;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom($smtpUsername, 'InterAsk System');
        $mail->addAddress($educator_email, $educator_name);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'New Rating Received - Payment Notification';
        
        $service_type_name = $service_type === 'revision' ? 'Standard Document Revision' : 
                           ($service_type === 'direct_revision' ? 'Direct Revision' : 'Meeting');
        
        $mail->Body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #6c757d; color: white; padding: 15px; text-align: center; border-radius: 5px 5px 0 0; }
                .content { padding: 20px; background-color: #f8f9fa; border-radius: 0 0 5px 5px; }
                .rating { color: #ffc107; font-size: 18px; }
                .payment { color: #28a745; font-weight: bold; font-size: 18px; }
                .meeting-details { background-color: #f0e6ff; padding: 10px; border-radius: 5px; margin: 10px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>New Rating Received</h2>
                </div>
                <div class='content'>
                    <p>Hello $educator_name,</p>
                    <p>You have received a new rating from student <strong>$student_name</strong>:</p>
                    
                    <p><strong>Service Type:</strong> $service_type_name</p>
                    
                    " . ($service_type === 'meeting' ? "
                    <div class='meeting-details'>
                        <p><strong>Meeting Reason:</strong> " . htmlspecialchars($feedback['meeting_reason']) . "</p>
                        " . (!empty($feedback['proposed_time']) ? "<p><strong>Meeting Time:</strong> " . date('M j, Y g:i A', strtotime($feedback['proposed_time'])) . "</p>" : "") . "
                    </div>
                    " : "<p><strong>Document:</strong> $document_name</p>") . "
                    
                    <p><strong>Rating:</strong> <span class='rating'>{$feedback['rating']}/10</span></p>
                    
                    " . (!empty($feedback['comment']) ? "<p><strong>Feedback:</strong> " . htmlspecialchars($feedback['comment']) . "</p>" : "") . "
                    
                    <p><strong>Payment Earned:</strong> 
                        <span class='payment'>₱" . number_format($payment, 2) . "</span>
                    </p>
                    
                    <p>This amount has been added to your daily earnings.</p>
                    
                    <p>Thank you for your excellent service!</p>
                </div>
            </div>
        </body>
        </html>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
        return false;
    }
}

// Process notifications for new ratings
if ($feedbacks && $feedbacks->num_rows > 0) {
    while ($feedback = $feedbacks->fetch_assoc()) {
        if (!$feedback['notification_sent']) {
            if ($feedback['service_type'] === 'revision') {
                $payment = REVISION_PAYMENT;
            } elseif ($feedback['service_type'] === 'direct_revision') {
                $payment = DIRECT_REVISION_PAYMENT;
            } elseif ($feedback['service_type'] === 'meeting') {
                $payment = MEETING_PAYMENT;
            }
            
            $document_name = $feedback['file_name'] ?? 
                            ($feedback['service_type'] === 'meeting' ? 'Meeting' : 'Direct Request');
            
            $email_sent = sendPaymentEmail(
                $educator['email'],
                $educator['firstname'] . ' ' . $educator['lastname'],
                $feedback['firstname'] . ' ' . $feedback['lastname'],
                $document_name,
                $payment,
                $feedback['service_type'],
                $feedback
            );
            
            if ($email_sent) {
                $update_sql = "UPDATE ratings SET notification_sent = 1 WHERE id = ?";
                $stmt = $conn->prepare($update_sql);
                $stmt->bind_param("i", $feedback['id']);
                $stmt->execute();
            }
        }
    }
    // Reset pointer for display
    $feedbacks->data_seek(0);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback History | InterAsk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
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
            --meeting-color: #6f42c1;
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
            position: relative;
        }
        
        .nav-link:hover, .nav-link.active {
            color: var(--primary-color) !important;
            background-color: rgba(78, 115, 223, 0.1);
        }
        
        .nav-link.active {
            color: var(--primary-color) !important;
            font-weight: 600;
        }
        
        .nav-link i {
            margin-right: 0.5rem;
        }
        
        .container {
            max-width: 1200px;
            margin-top: 2rem;
        }
        
        .earnings-card {
            background: linear-gradient(135deg, var(--primary-color) 0%, #224abe 100%);
            color: white;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border: none;
            transition: transform 0.3s;
        }
        
        .earnings-card:hover {
            transform: translateY(-3px);
        }
        
        .payment-amount {
            font-size: 2.2rem;
            font-weight: 700;
            line-height: 1;
        }
        
        .feedback-card {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            margin-bottom: 1.5rem;
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
        }
        
        .feedback-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1.5rem 0 rgba(58, 59, 69, 0.2);
        }
        
        .profile-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e3e6f0;
            transition: border-color 0.3s;
        }
        
        .profile-img:hover {
            border-color: var(--primary-color);
        }
        
        .rating-stars {
            color: var(--warning-color);
            font-size: 1.1rem;
            letter-spacing: 0.1rem;
        }
        
        .service-badge {
            display: inline-block;
            padding: 0.25rem 0.6rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05rem;
        }
        
        .badge-revision {
            background-color: var(--info-color);
            color: white;
        }
        
        .badge-direct {
            background-color: var(--success-color);
            color: white;
        }
        
        .badge-meeting {
            background-color: var(--meeting-color);
            color: white;
        }
        
        .new-badge {
            background-color: var(--danger-color);
            color: white;
            font-size: 0.7rem;
            padding: 0.15rem 0.5rem;
            border-radius: 1rem;
            margin-left: 0.5rem;
            font-weight: 600;
        }
        
        .feedback-content {
            padding: 1rem;
            background-color: #f8f9fc;
            border-radius: 0.35rem;
            margin-top: 1rem;
            border-left: 3px solid var(--primary-color);
        }
        
        .meeting-details {
            background-color: rgba(111, 66, 193, 0.1);
            padding: 1rem;
            border-radius: 0.35rem;
            margin-bottom: 1rem;
            border-left: 3px solid var(--meeting-color);
        }
        
        .meeting-details p {
            margin-bottom: 0.5rem;
        }
        
        .meeting-details a {
            color: var(--meeting-color);
            font-weight: 500;
            text-decoration: none;
        }
        
        .meeting-details a:hover {
            text-decoration: underline;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
        }
        
        .empty-state i {
            font-size: 3rem;
            color: #d1d3e2;
            margin-bottom: 1rem;
        }
        
        .notification-badge {
            position: absolute;
            top: -0.5rem;
            right: -0.5rem;
            background-color: var(--danger-color);
            color: white;
            border-radius: 50%;
            width: 1.25rem;
            height: 1.25rem;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        
        .feedback-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 1.5rem;
            border-bottom: 1px solid #e3e6f0;
        }
        
        .feedback-body {
            padding: 1.5rem;
        }
        
        .feedback-footer {
            padding: 1rem 1.5rem;
            background-color: #f8f9fa;
            border-top: 1px solid #e3e6f0;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-meta {
            flex-grow: 1;
        }
        
        .user-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .rating-meta {
            color: #858796;
            font-size: 0.9rem;
        }
        
        .payment-display {
            text-align: right;
        }
        
        .payment-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--success-color);
        }
        
        .document-info {
            margin-bottom: 1rem;
        }
        
        .document-name {
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .revision-notes {
            background-color: #f0f6ff;
            padding: 1rem;
            border-radius: 0.35rem;
            margin-bottom: 1rem;
            border-left: 3px solid var(--info-color);
        }
        
        @media (max-width: 768px) {
            .feedback-header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .payment-display {
                text-align: left;
                width: 100%;
            }
            
            .user-info {
                width: 100%;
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
                        <a class="nav-link" href="homepage.php">
                            <i class="fas fa-home"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="students.php">
                            <i class="fas fa-graduation-cap"></i>Students Requests
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="feedbackhistory.php">
                            <i class="fas fa-star"></i>Feedback History
                            <?php if ($new_ratings > 0): ?>
                                <span class="notification-badge"><?= $new_ratings ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="educator_list.php">
                            <i class="fas fa-users"></i>Colleagues
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">
                            <i class="fas fa-user"></i><?= htmlspecialchars($_SESSION['username']) ?>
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0"><i class="fas fa-star me-2"></i>Feedback History</h2>
        </div>
        
        <!-- Earnings Summary -->
        <div class="earnings-card">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="text-white-50 mb-2">Today's Earnings</h4>
                    <div class="payment-amount text-white">₱<?= number_format($today_earnings, 2) ?></div>
                    <p class="text-white-50 mb-0">Total from all ratings received today</p>
                </div>
                <div class="col-md-4 text-end">
                    <i class="fas fa-coins fa-4x opacity-25"></i>
                </div>
            </div>
        </div>
        
        <!-- Feedback List -->
        <?php if ($feedbacks && $feedbacks->num_rows > 0): ?>
            <?php while ($feedback = $feedbacks->fetch_assoc()): 
                if ($feedback['service_type'] === 'revision') {
                    $payment = REVISION_PAYMENT;
                } elseif ($feedback['service_type'] === 'direct_revision') {
                    $payment = DIRECT_REVISION_PAYMENT;
                } elseif ($feedback['service_type'] === 'meeting') {
                    $payment = MEETING_PAYMENT;
                }
            ?>
                <div class="feedback-card">
                    <div class="feedback-header">
                        <div class="user-info">
                            <img src="<?= $feedback['profile_picture'] ? 'uploads/'.$feedback['profile_picture'] : 'assets/default-profile.jpg' ?>" 
                                 class="profile-img" alt="Student">
                            <div class="user-meta">
                                <div class="user-name">
                                    <?= htmlspecialchars($feedback['firstname'].' '.$feedback['lastname']) ?>
                                    <?php if (!$feedback['notification_sent']): ?>
                                        <span class="new-badge">New</span>
                                    <?php endif; ?>
                                </div>
                                <div class="rating-meta">
                                    <div class="rating-stars mb-1">
                                        <?php 
                                        $full_stars = floor($feedback['rating']);
                                        $half_star = ($feedback['rating'] - $full_stars) >= 0.5;
                                        $empty_stars = 10 - $full_stars - ($half_star ? 1 : 0);
                                        
                                        for ($i = 0; $i < $full_stars; $i++): ?>
                                            <i class="fas fa-star"></i>
                                        <?php endfor; ?>
                                        
                                        <?php if ($half_star): ?>
                                            <i class="fas fa-star-half-alt"></i>
                                        <?php endif; ?>
                                        
                                        <?php for ($i = 0; $i < $empty_stars; $i++): ?>
                                            <i class="far fa-star"></i>
                                        <?php endfor; ?>
                                        
                                        <span class="ms-1"><?= $feedback['rating'] ?>/10</span>
                                    </div>
                                    <div>
                                        <span class="service-badge <?= $feedback['service_type'] === 'revision' ? 'badge-revision' : 
                                                                   ($feedback['service_type'] === 'direct_revision' ? 'badge-direct' : 'badge-meeting') ?>">
                                            <?= $feedback['service_type'] === 'revision' ? 'Standard Revision' : 
                                              ($feedback['service_type'] === 'direct_revision' ? 'Direct Request' : 'Meeting') ?>
                                        </span>
                                        <span class="text-muted ms-2">
                                            <?= date('M j, Y g:i A', strtotime($feedback['rated_at'])) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="payment-display">
                            <div class="payment-value">₱<?= number_format($payment, 2) ?></div>
                        </div>
                    </div>
                    
                    <div class="feedback-body">
                        <?php if ($feedback['service_type'] === 'meeting'): ?>
                            <div class="meeting-details">
                                <h6 class="mb-2"><i class="fas fa-video me-2"></i>Meeting Details</h6>
                                <?php if (!empty($feedback['meet_link'])): ?>
                                    <p><i class="fas fa-link me-2"></i><strong>Meeting Link:</strong> 
                                        <a href="<?= htmlspecialchars($feedback['meet_link']) ?>" target="_blank">
                                            Join Meeting
                                        </a>
                                    </p>
                                <?php endif; ?>
                                <?php if (!empty($feedback['meeting_reason'])): ?>
                                    <p><i class="fas fa-comment me-2"></i><strong>Reason:</strong> 
                                        <?= htmlspecialchars($feedback['meeting_reason']) ?>
                                    </p>
                                <?php endif; ?>
                                <?php if (!empty($feedback['proposed_time'])): ?>
                                    <p><i class="fas fa-clock me-2"></i><strong>Scheduled Time:</strong> 
                                        <?= date('M j, Y g:i A', strtotime($feedback['proposed_time'])) ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php elseif (!empty($feedback['file_name'])): ?>
                            <div class="document-info">
                                <h6 class="mb-2"><i class="fas fa-file-alt me-2"></i>Document</h6>
                                <p class="document-name"><?= htmlspecialchars($feedback['file_name']) ?></p>
                            </div>
                        <?php else: ?>
                            <div class="document-info">
                                <h6 class="mb-2"><i class="fas fa-file-edit me-2"></i>Service</h6>
                                <p class="document-name">Direct Request Revision</p>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($feedback['revision_comment'])): ?>
                            <div class="revision-notes">
                                <h6 class="mb-2"><i class="fas fa-comment-dots me-2"></i>Your Revision Notes</h6>
                                <p class="mb-0"><?= htmlspecialchars($feedback['revision_comment']) ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($feedback['comment'])): ?>
                            <div class="feedback-content">
                                <h6 class="mb-2"><i class="fas fa-comment me-2"></i>Student's Feedback</h6>
                                <p class="mb-0"><?= nl2br(htmlspecialchars($feedback['comment'])) ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (!empty($feedback['file_path'])): ?>
                        <div class="feedback-footer">
                            <a href="<?= $feedback['file_path'] ?>" class="btn btn-outline-primary btn-sm" download>
                                <i class="fas fa-download me-2"></i> Download Document
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="card">
                <div class="empty-state">
                    <i class="far fa-star fa-4x text-muted"></i>
                    <h3 class="mb-3">No Feedback Yet</h3>
                    <p class="text-muted">You haven't received any ratings from students yet.</p>
                    <p class="text-muted">Keep helping students with their documents to receive feedback!</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
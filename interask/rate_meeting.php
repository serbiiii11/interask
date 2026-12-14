<?php
session_start();
require 'vendor/autoload.php';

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $meeting_id = (int)$_POST['meeting_id'];
    $educator_id = (int)$_POST['educator_id'];
    $rating = (int)$_POST['rating'];
    $comment = htmlspecialchars(trim($_POST['comment']));
    
    // Validate rating (1-10 scale)
    if ($rating < 1 || $rating > 10) {
        $_SESSION['rating_error'] = "Please provide a rating between 1 and 10";
        header("Location: meeting_request.php?educator_id=" . $educator_id);
        exit();
    }
    
    // Fixed payment amount for meetings
    $payment = 1200;
    
    try {
        // Verify the meeting exists and belongs to this student-educator pair
        $stmt = $conn->prepare("SELECT * FROM meeting_requests 
                              WHERE id = ? AND student_id = ? AND educator_id = ?");
        $stmt->execute([$meeting_id, $user_id, $educator_id]);
        $meeting = $stmt->fetch();
        
        if (!$meeting) {
            $_SESSION['rating_error'] = "Meeting not found or you don't have permission to rate it";
            header("Location: meeting_request.php?educator_id=" . $educator_id);
            exit();
        }

        // Insert the rating into the database with service_type = 'meeting'
        $stmt = $conn->prepare("INSERT INTO ratings 
            (user_id, educator_id, rating, comment, service_type, payment_amount, document_id, meeting_id) 
            VALUES (?, ?, ?, ?, 'meeting', ?, NULL, ?)");
        $stmt->execute([
            $user_id,          // student who is rating
            $educator_id,      // educator being rated
            $rating,
            $comment,
            $payment,
            $meeting_id
        ]);
        
        // Update the meeting request to mark it as completed
        $stmt = $conn->prepare("UPDATE meeting_requests 
                               SET status = 'Completed', 
                                   payment_amount = ? 
                               WHERE id = ?");
        $stmt->execute([$payment, $meeting_id]);
        
        // Send notification email to educator
        $educator_stmt = $conn->prepare("SELECT * FROM userss WHERE id = ?");
        $educator_stmt->execute([$educator_id]);
        $educator = $educator_stmt->fetch();
        
        if ($educator) {
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            try {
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
                $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;
                
                // Recipients
                $mail->setFrom($smtpUsername, 'InterAsk System');
                $mail->addAddress($educator['email'], $educator['firstname'].' '.$educator['lastname']);
                
                // Content
                $mail->isHTML(true);
                $mail->Subject = 'New Meeting Rating Received';
                $mail->Body    = "
                    <h2>Meeting Rating Notification</h2>
                    <p>You have received a rating of {$rating}/10 for your meeting with {$user['firstname']} {$user['lastname']}.</p>
                    <p><strong>Comment:</strong> {$comment}</p>
                    <p><strong>Meeting Reason:</strong> {$meeting['reason']}</p>
                    <p><strong>Scheduled Time:</strong> {$meeting['proposed_time']}</p>
                    <p><strong>Payment Earned:</strong> ₱{$payment}</p>
                    <p>This amount has been added to your earnings.</p>
                ";
                
                $mail->send();
            } catch (Exception $e) {
                error_log("Failed to send rating notification: " . $mail->ErrorInfo);
            }
        }
        
        // Redirect back with success message
        $_SESSION['rating_success'] = "Thank you for rating the meeting!";
        header("Location: meeting_request.php?educator_id=" . $educator_id);
        exit();
    } catch (PDOException $e) {
        $_SESSION['rating_error'] = "Error saving rating: " . $e->getMessage();
        header("Location: meeting_request.php?educator_id=" . $educator_id);
        exit();
    }
} else {
    header("Location: educator_list.php");
    exit();
}
?>
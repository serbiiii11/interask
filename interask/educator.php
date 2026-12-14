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

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        file_put_contents('debug.log', print_r($_POST, true), FILE_APPEND);
    }
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access. Please log in.");
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_as'];

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_request'])) {
    $request_id = intval($_POST['request_id']);
    
    // Perform the soft delete
    $sql = "UPDATE requests SET status = 'deleted' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $request_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
        exit;
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
        exit;
    }
}

// Handle rating submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_rating'])) {
    header('Content-Type: application/json');
    
    try {
        // Verify database connection
        if ($conn->connect_error) {
            throw new Exception("Database connection failed: " . $conn->connect_error);
        }

        // Get and validate inputs
        $request_id = isset($_POST['request_id']) ? intval($_POST['request_id']) : 0;
        $educator_id = isset($_POST['educator_id']) ? intval($_POST['educator_id']) : 0;
        $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
        $feedback = isset($_POST['feedback']) ? trim($_POST['feedback']) : '';

        if ($request_id <= 0) throw new Exception("Invalid request ID");
        if ($educator_id <= 0) throw new Exception("Invalid educator ID");
        if ($rating < 1 || $rating > 10) throw new Exception("Rating must be between 1-10");

        // Start transaction
        $conn->begin_transaction();

        try {
            // Update request status
            $stmt = $conn->prepare("UPDATE requests SET student_rating=?, student_feedback=?, status='Completed' WHERE id=?");
            if (!$stmt) throw new Exception("Prepare failed: " . $conn->error);
            $stmt->bind_param("isi", $rating, $feedback, $request_id);
            if (!$stmt->execute()) throw new Exception("Execute failed: " . $stmt->error);

            // Record rating for payment
$payment = calculateDirectRevisionPayment($rating);
$stmt = $conn->prepare("INSERT INTO ratings (
    request_id, 
    user_id, 
    educator_id, 
    rating, 
    payment_amount, 
    rated_at, 
    service_type
) VALUES (?, ?, ?, ?, ?, NOW(), 'direct_revision')");

if (!$stmt) throw new Exception("Prepare failed: " . $conn->error);

$stmt->bind_param(
    "iiiid", 
    $request_id, 
    $user_id, 
    $educator_id, 
    $rating, 
    $payment
);

if (!$stmt->execute()) throw new Exception("Execute failed: " . $stmt->error);

// Update the request status to 'Rated' after successful rating
$update_sql = "UPDATE requests SET status = 'Rated' WHERE id = ?";
$update_stmt = $conn->prepare($update_sql);
$update_stmt->bind_param("i", $request_id);
$update_stmt->execute();
            $conn->commit();
            
            $payment = calculatePayment($rating, 150); // 150 is base for direct requests
            echo json_encode(['success' => true, 'payment' => $payment]);
            
        } catch (Exception $e) {
            $conn->rollback();
            throw $e;
        }

    } catch (Exception $e) {
        error_log("Rating submission error: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage(),
            'received_data' => $_POST // For debugging
        ]);
    }
    exit;
}

// Payment calculation function
function calculatePayment($rating, $base) {
    switch($rating) {
        case 1: return $base - (100 * 0.50);  // 100
        case 2: return $base - (100 * 0.40);  // 110
        case 3: return $base - (100 * 0.30);  // 120
        case 4: return $base - (100 * 0.20);  // 130
        case 5: return $base - (100 * 0.10);  // 140
        case 6: return $base + (100 * 0.10);  // 160
        case 7: return $base + (100 * 0.20);  // 170
        case 8: return $base + (100 * 0.40);  // 190
        case 9: return $base + (100 * 0.60);  // 210
        case 10: return $base + (100 * 0.80); // 230
        default: return $base;
    }
}

// Handle form submission for students
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user_role === 'Student') {
    $educator_id = $_POST['educator_id'];
    $student_id = $_POST['student_id'];
    $deadline = $_POST['deadline'];
    $comment = $_POST['comment'];

    // Handle file upload
    if (isset($_FILES['file'])) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_name = uniqid() . '_' . basename($_FILES['file']['name']);
        $file_path = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $file_path)) {
            // File uploaded successfully
        } else {
            die("Failed to upload file.");
        }
    } else {
        die("No file uploaded or an error occurred.");
    }

    // Insert request into the database
    $sql = "INSERT INTO requests (student_id, educator_id, file_path, deadline, comment, status)
            VALUES (?, ?, ?, ?, ?, 'Pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisss", $student_id, $educator_id, $file_path, $deadline, $comment);

    if ($stmt->execute()) {
        echo "<script>alert('Request submitted successfully!'); window.location.href = 'educator.php';</script>";
    } else {
        die("Error submitting request.");
    }
    $stmt->close();
}

// Fetch requests for educator
if ($user_role === 'Educator') {
    $sql = "SELECT r.id, r.student_id, r.file_path, r.deadline, r.comment, r.status, r.decline_reason, 
                   r.revision_file_path, r.revision_comment, r.student_rating, r.student_feedback,
                   u.firstname, u.lastname
            FROM requests r
            JOIN userss u ON r.student_id = u.id
            WHERE r.educator_id = $user_id";
    $requests_result = $conn->query($sql);
}

// Fetch Educator for students
if ($user_role === 'Student') {
    $sql = "SELECT u.id, u.firstname, u.lastname, u.education, u.email, u.phone, u.profile_picture, u.is_online,
                   u.last_school_graduated, u.occupation, u.field_of_expertise,
                   COALESCE(AVG(r.rating), 0) AS avg_rating
            FROM userss u
            LEFT JOIN ratings r ON u.id = r.user_id
            WHERE u.user_as = 'Educator'
            GROUP BY u.id";
    $Educator_result = $conn->query($sql);

    // Fetch pending requests for the logged-in student
    $pending_sql = "SELECT r.id, r.educator_id, r.file_path, r.deadline, r.comment, r.status, r.decline_reason, 
                           r.revision_file_path, r.revision_comment, r.student_rating, r.student_feedback,
                           u.firstname, u.lastname
                    FROM requests r
                    JOIN userss u ON r.educator_id = u.id
                    WHERE r.student_id = $user_id AND LOWER(r.status) != 'deleted'
                    ORDER BY FIELD(r.status, 'Pending', 'Accepted', 'Completed', 'Declined'), r.deadline ASC";
    $pending_result = $conn->query($pending_sql);
}   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $user_role === 'Student' ? 'List of Educator' : 'Request Details'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { background-color: <?php echo $user_role === 'Student' ? 'rgb(95, 104, 113)' : '#f8f9fa'; ?>; }
        .container {
            max-width: 1200px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .educator-card, .request-card, .pending-card {
            display: flex;
            align-items: center;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            width: 100%;
        }
        .pending-card.pending {
            border: 2px solid #ffc107;
        }
        .pending-card.accepted {
            border: 2px solid #28a745;
        }
        .pending-card.completed {
            border: 2px solid #17a2b8;
        }
        .pending-card.declined {
            border: 2px solid #dc3545;
        }
        .profile-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgb(173, 177, 246);
            margin-right: 15px;
        }
        .educator-info, .request-info, .pending-info {
            flex-grow: 1;
            text-align: left;
        }
        .online { color: green; font-weight: bold; }
        .offline { color: red; font-weight: bold; }
        .btn-accept { background-color: green; color: white; }
        .btn-decline { background-color: red; color: white; }
        .btn-download { background-color: blue; color: white; }
        .btn-download:disabled { opacity: 0.5; cursor: not-allowed; }
        .rating-stars {
            color: gold;
            font-size: 1.2em;
        }
        .revision-section {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }
        .main-content-container {
            display: flex;
            justify-content: space-between;
            gap: 20px
        }
        .educators-container-wrapper {
            width: 48%;
        }
        .pending-requests-container-wrapper {
            width: 48%;
        }
        .educators-container,
        .pending-requests-container {
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 10px;
            height: 100%;
        }
        .rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }
        .rating > input { display: none; }
        .rating > label {
            position: relative;
            width: 1.1em;
            font-size: 2rem;
            color: #FFD700;
            cursor: pointer;
        }
        .rating > label:hover,
        .rating > label:hover ~ label,
        .rating > input:checked ~ label {
            color: #FFD700;
        }
    </style>
</head>
<body>
    <div class="container">
    <?php if ($user_role === 'Student'): ?>
        <h3 class="mb-4"><span style="text-decoration: underline;">DIRECT REQUESTS</span></h3>

    <div class="main-content-container">

        <div class="educators-container-wrapper">
        <h3 class="mb-4">List of Educators</h3>
            <div class="educators-container">
                <?php if ($Educator_result->num_rows > 0): ?>
                    <?php while ($row = $Educator_result->fetch_assoc()): ?>
                        <div class="educator-card">
                            <img src="<?php echo $row['profile_picture'] ? 'uploads/' . htmlspecialchars($row['profile_picture']) : 'default.jpg'; ?>" 
                                 class="profile-img" alt="Educator Image">
                            <div class="educator-info">
                                <h5><?php echo htmlspecialchars($row['firstname'] . " " . $row['lastname']); ?></h5>
                                <p><strong>Education:</strong> <?php echo htmlspecialchars($row['education']); ?></p>
                                <p><strong>Field of Expertise:</strong> <?php echo htmlspecialchars($row['field_of_expertise']); ?></p>
    </p>
                                
                                <p class="<?php echo $row['is_online'] ? 'online' : 'offline'; ?>">
                                    <i class="fas fa-circle"></i> <?php echo $row['is_online'] ? 'Online' : 'Offline'; ?>
                                </p>
                                <button class="btn btn-primary" data-bs-toggle="modal" 
                                        data-bs-target="#requestModal<?php echo $row['id']; ?>">
                                    <i class="fas fa-paper-plane"></i> Request Revision
                                </button>
                                <a href="meeting_request.php?educator_id=<?php echo $row['id']; ?>" class="btn btn-success ms-2">
    <i class="fas fa-video me-1"></i> Request Meeting
</a>
                            </div>
                        </div>
                        

                        <div class="modal fade" id="requestModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="requestModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="requestModalLabel">Request Revision</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="educator.php" method="POST" enctype="multipart/form-data">
                                            <input type="hidden" name="educator_id" value="<?php echo $row['id']; ?>">
                                            <input type="hidden" name="student_id" value="<?php echo $user_id; ?>">
                                            
                                            <div class="mb-3">
                                                <label for="file" class="form-label">Upload Your File</label>
                                                <input type="file" class="form-control" id="file" name="file" required>
                                                <small class="text-muted">Max size: 10MB</small>
                                            </div>

                                            <div class="mb-3">
                                                <label for="deadline" class="form-label">Deadline</label>
                                                <input type="datetime-local" class="form-control" id="deadline" name="deadline" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="comment" class="form-label">Instructions</label>
                                                <textarea class="form-control" id="comment" name="comment" rows="3" required placeholder="Please describe what revisions you need..."></textarea>
                                            </div>

                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fas fa-paper-plane"></i> Submit Request
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="alert alert-info">No educators found.</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="pending-requests-container-wrapper">
        <h4>Your Revision Requests</h4>
            <div class="pending-requests-container">
                <?php if ($pending_result->num_rows > 0): ?>
                    <?php while ($pending_row = $pending_result->fetch_assoc()): ?>
                        <div class="pending-card <?php echo strtolower($pending_row['status']); ?>">
                            <div class="pending-info">
                                <h5>
                                    <?php echo htmlspecialchars($pending_row['firstname'] . " " . $pending_row['lastname']); ?>
                                    <span class="badge bg-<?php 
                                        echo $pending_row['status'] === 'Pending' ? 'warning' : 
                                             ($pending_row['status'] === 'Accepted' ? 'success' : 
                                              ($pending_row['status'] === 'Completed' ? 'info' : 'danger')); 
                                    ?>">
                                        <?php echo $pending_row['status']; ?>
                                    </span>
                                </h5>
                                <p><strong>Deadline:</strong> <?php echo htmlspecialchars($pending_row['deadline']); ?></p>
                                <p><strong>Your Instructions:</strong> <?php echo htmlspecialchars($pending_row['comment']); ?></p>
                                <?php if ($pending_row['status'] === 'Pending'): ?>
        <button class="btn btn-danger btn-sm" onclick="deleteRequest(<?php echo $pending_row['id']; ?>)">
                <i class="fas fa-trash"></i> Delete Request
            </button> 
        <?php endif; ?>
                                <?php if ($pending_row['status'] === 'Accepted' || $pending_row['status'] === 'Completed' ): ?>
    <?php if (!empty($pending_row['revision_file_path'])): ?>
        <div class="revision-section">
            <h6><i class="fas fa-check-circle text-success"></i> Revision Received</h6>
            <a href="<?php echo $pending_row['revision_file_path']; ?>" class="btn btn-primary btn-sm" download>
                <i class="fas fa-download"></i> Download Revised File
            </a>
            <p class="mt-2"><strong>Educator's Notes:</strong> <?php echo htmlspecialchars($pending_row['revision_comment']); ?></p>

            <?php if (empty($pending_row['student_rating'])): ?>
                <button class="btn btn-success btn-sm mt-2" data-bs-toggle="modal" 
                        data-bs-target="#ratingModal<?php echo $pending_row['id']; ?>">
                    <i class="fas fa-star"></i> Rate This Revision
                </button>
            <?php else: ?>
                <div class="mt-2">
                    <strong>Your Rating:</strong>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fas fa-star<?php echo $i > $pending_row['student_rating'] ? '-half-alt' : ''; ?> rating-stars"></i>
                    <?php endfor; ?>
                    <p><?php echo htmlspecialchars($pending_row['student_feedback']); ?></p>
                </div>
            <?php endif; ?>

            <button class="btn btn-danger btn-sm" onclick="deleteRequest(<?php echo $pending_row['id']; ?>)">
                <i class="fas fa-trash"></i> Delete Request
            </button> 
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Educator has accepted your request. Waiting for their revision.
        </div>
    <?php endif; ?>
<?php elseif ($pending_row['status'] === 'Declined'): ?>
    <div class="alert alert-danger">
        <p><strong>Reason for Decline:</strong> <?php echo htmlspecialchars($pending_row['decline_reason']); ?></p>
        <button class="btn btn-danger btn-sm" onclick="deleteRequest(<?php echo $pending_row['id']; ?>)">
            <i class="fas fa-trash"></i> Delete Request
        </button>
    </div>
   
<?php endif; ?>
                            </div>
                        </div>
<!-- Rating Modal -->
<!-- Inside the pending-card loop, where the rating modal is defined -->
<div class="modal fade" id="ratingModal<?php echo $pending_row['id']; ?>" tabindex="-1" aria-labelledby="ratingModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ratingModalLabel">Rate This Revision (1-10)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form id="ratingForm<?php echo $pending_row['id']; ?>" onsubmit="event.preventDefault(); submitRating(<?php echo $pending_row['id']; ?>)">
    <input type="hidden" name="request_id" value="<?php echo $pending_row['id']; ?>">
    <input type="hidden" name="educator_id" value="<?php echo $pending_row['educator_id']; ?>">
    <div class="mb-3">
        <label class="form-label">Rating (1-10)</label>
        <select class="form-control" name="rating" required>
            <?php for ($i = 1; $i <= 10; $i++): ?>
                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Feedback</label>
        <textarea class="form-control" name="feedback" rows="3"></textarea>
    </div>
    <button type="submit" class="btn btn-primary w-100">
        <i class="fas fa-check"></i> Submit Rating
    </button>
</form>
            </div>
        </div>
    </div>
</div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="alert alert-info">You haven't made any revision requests yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php elseif ($user_role === 'Educator'): ?>
            <h2 class="mb-4">Revision Requests</h2>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Here are all revision requests assigned to you.
            </div>

            <?php if ($requests_result->num_rows > 0): ?>
                <?php while ($row = $requests_result->fetch_assoc()): ?>
                    <div class="request-card mb-4 p-3 border rounded">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?php echo $row['profile_picture'] ? 'uploads/' . htmlspecialchars($row['profile_picture']) : 'default.jpg'; ?>" 
                                     class="profile-img" alt="Student Image">
                                <div>
                                    <h5><?php echo htmlspecialchars($row['firstname'] . " " . $row['lastname']); ?></h5>
                                </div>
                            </div>
                            <span class="badge bg-<?php 
                                echo $row['status'] === 'Pending' ? 'warning' : 
                                     ($row['status'] === 'Accepted' ? 'success' : 
                                     ($row['status'] === 'Completed' ? 'info' : 'danger')); 
                            ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </div>
                        
                        <p><strong>Deadline:</strong> <?php echo htmlspecialchars($row['deadline']); ?></p>
                        <p><strong>Student's Instructions:</strong> <?php echo htmlspecialchars($row['comment']); ?></p>
                        
                        <?php if (!empty($row['student_rating'])): ?>
                            <div class="alert alert-success p-2">
                                <strong>Student Rating:</strong>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star<?php echo $i > $row['student_rating'] ? '-half-alt' : ''; ?> rating-stars"></i>
                                <?php endfor; ?>
                                <p class="mb-0"><strong>Feedback:</strong> <?php echo htmlspecialchars($row['student_feedback']); ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="btn-group mt-2" role="group">
                            <!-- Download Button -->
                            <a href="<?php echo $row['file_path']; ?>" class="btn btn-download" download>
                                <i class="fas fa-download"></i> Original File
                            </a>

                            <?php if ($row['status'] === 'Pending'): ?>
                                <button class="btn btn-accept me-2" onclick="handleAction(<?php echo $row['id']; ?>, 'Accepted')">
                                    <i class="fas fa-check"></i> Accept
                                </button>
                                <button class="btn btn-decline" data-bs-toggle="modal" 
                                        data-bs-target="#declineModal<?php echo $row['id']; ?>">
                                    <i class="fas fa-times"></i> Decline
                                </button>
                            <?php elseif ($row['status'] === 'Accepted' || $row['status'] === 'Completed'): ?>
                                <button class="btn btn-primary" data-bs-toggle="modal" 
                                        data-bs-target="#revisionModal<?php echo $row['id']; ?>">
                                    <i class="fas fa-upload"></i> Upload Revision
                                </button>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($row['revision_file_path'])): ?>
                            <div class="alert alert-info mt-3">
                                <p class="mb-1"><strong>Your Revision:</strong> 
                                    <a href="<?php echo $row['revision_file_path']; ?>" class="btn btn-primary btn-sm" download>
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </p>
                                <p class="mb-0"><strong>Your Notes:</strong> <?php echo htmlspecialchars($row['revision_comment']); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Decline Reason Modal -->
                    <div class="modal fade" id="declineModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="declineModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="declineModalLabel">Decline Request</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="declineForm<?php echo $row['id']; ?>">
                                        <div class="mb-3">
                                            <label class="form-label">Reason for Decline</label>
                                            <select class="form-control" name="decline_reason" required>
                                                <option value="">Select a reason...</option>
                                                <option value="Not yet Available">Not yet Available</option>
                                                <option value="Too much Pendings">Too much Pendings</option>
                                                <option value="On Restday">On Restday</option>
                                                <option value="Other">Other (please specify)</option>
                                            </select>
                                        </div>
                                        <div class="mb-3" id="otherReasonContainer<?php echo $row['id']; ?>" style="display: none;">
                                            <label class="form-label">Specify Reason</label>
                                            <textarea class="form-control" name="other_reason" rows="3"></textarea>
                                        </div>
                                        <button type="button" class="btn btn-primary w-100" 
                                                onclick="submitDecline(<?php echo $row['id']; ?>)">
                                            <i class="fas fa-paper-plane"></i> Submit Decline
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Revision Upload Modal -->
                    <div class="modal fade" id="revisionModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="revisionModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="revisionModalLabel">Upload Revision</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="revisionForm<?php echo $row['id']; ?>" enctype="multipart/form-data">
                                        <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
                                        <div class="mb-3">
                                            <label class="form-label">Upload Revised File</label>
                                            <input type="file" class="form-control" name="revision_file" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Notes for Student</label>
                                            <textarea class="form-control" name="revision_comment" rows="3" 
                                                      placeholder="Explain what changes you made..." required></textarea>
                                        </div>
                                        <button type="button" class="btn btn-primary w-100" 
                                                onclick="submitRevision(<?php echo $row['id']; ?>)">
                                            <i class="fas fa-upload"></i> Submit Revision
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="alert alert-info">No revision requests found.</div>
            <?php endif; ?>
        <?php endif; ?>

        <a href="homepage.php" class="btn btn-secondary w-100 mt-3">
            <i class="fas fa-arrow-left"></i> Back to Homepage
        </a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Handle accept/decline actions
        function handleAction(requestId, action) {
            let declineReason = '';
            if (action === 'Declined') {
                declineReason = prompt("Please enter the reason for declining this request:");
                if (!declineReason) {
                    alert("Decline reason is required.");
                    return;
                }
            }

            fetch('update_request_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ 
                    request_id: requestId, 
                    status: action, 
                    decline_reason: declineReason 
                }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`Request ${action}!`);
                    location.reload();
                } else {
                    alert('Failed to update request status: ' + (data.error || ''));
                }
            });
        }

        // Submit revision file and notes
        function submitRevision(requestId) {
            const form = document.getElementById(`revisionForm${requestId}`);
            const formData = new FormData(form);

            fetch('submit_revision.php', {
                method: 'POST',
                body: formData,
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Revision submitted successfully!');
                    location.reload();
                } else {
                    alert('Failed to submit revision: ' + (data.error || ''));
                }
            });
        }

        function submitRating(requestId) {
    console.log("Starting rating submission...");
    
    const form = document.getElementById(`ratingForm${requestId}`);
    const formData = new FormData(form);
    
    // Convert FormData to plain object for debugging
    const data = {};
    formData.forEach((value, key) => {
        console.log(`${key}: ${value}`);
        data[key] = value;
    });
    data.submit_rating = true;
    
    console.log("Submitting:", data);
    
    fetch('educator.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams(formData).toString() + '&submit_rating=true'
    })
    .then(response => {
        console.log("Response status:", response.status);
        return response.json();
    })
    .then(data => {
        console.log("Response data:", data);
        if (data.success) {
            alert(`Rating submitted! Educator earned ₱${data.payment}.`);
            location.reload();
        } else {
            alert(`Error: ${data.error || 'Unknown error'}`);
        }
    })
    .catch(error => {
        console.error("Full error:", error);
        alert("Failed to submit. Check console for details.");
    });
}
        
        // Delete request
        function deleteRequest(requestId) {
            if (confirm('Are you sure you want to delete this request? This cannot be undone.')) {
                fetch('educator.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'delete_request=1&request_id=' + requestId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Request moved to Bin!');
                        location.reload();
                    } else {
                        alert('Failed to delete request: ' + (data.error || ''));
                    }
                });
            }
        }

        // Submit decline reason
        function submitDecline(requestId) {
            const form = document.getElementById(`declineForm${requestId}`);
            const formData = new FormData(form);
            const data = {};
            formData.forEach((value, key) => data[key] = value);

            fetch('update_request_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    request_id: requestId,
                    status: 'Declined',
                    decline_reason: data.decline_reason === 'Other' ? data.other_reason : data.decline_reason
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Request declined successfully!');
                    location.reload();
                } else {
                    alert('Failed to decline request: ' + (data.error || ''));
                }
            });
        }

        // Show/hide "Other Reason" textarea based on selection
        document.querySelectorAll('select[name="decline_reason"]').forEach(select => {
            const requestId = select.closest('.modal').id.replace('declineModal', '');
            const otherReasonContainer = document.getElementById(`otherReasonContainer${requestId}`);

            select.addEventListener('change', function() {
                if (this.value === 'Other') {
                    otherReasonContainer.style.display = 'block';
                } else {
                    otherReasonContainer.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
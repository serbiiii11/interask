<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sadproj";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the user is logged in and is an educator
if (!isset($_SESSION['user_id']) || $_SESSION['user_as'] !== 'Educator') {
    die("Unauthorized access. Only educators can view this page.");
}

$educator_id = $_SESSION['user_id']; // Get logged-in educator's ID

// Handle form submission for revision
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['revision'])) {
    $request_id = $_POST['request_id'];
    $revision_comment = $_POST['revision_comment'];

    // Handle file upload
    if (isset($_FILES['revision_file']) && $_FILES['revision_file']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_name = uniqid() . '_' . basename($_FILES['revision_file']['name']);
        $file_path = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['revision_file']['tmp_name'], $file_path)) {
            // Update request with revision details
            $sql = "UPDATE requests SET revision_file_path = ?, revision_comment = ?, status = 'Completed' WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $file_path, $revision_comment, $request_id);

            if ($stmt->execute()) {
                echo "<script>alert('Revision submitted successfully!'); window.location.href = 'students.php';</script>";
            } else {
                die("Error submitting revision.");
            }
            $stmt->close();
        } else {
            die("Failed to upload file.");
        }
    } else {
        die("No file uploaded or an error occurred.");
    }
}

// Fetch requests for this educator
$sql = "SELECT r.id, r.student_id, r.file_path, r.deadline, r.comment, r.status, r.decline_reason, 
               r.revision_file_path, r.revision_comment, r.student_rating, r.student_feedback,
               u.firstname, u.lastname
        FROM requests r
        JOIN userss u ON r.student_id = u.id
        WHERE r.educator_id = $educator_id AND r.status != 'deleted'
        ORDER BY FIELD(r.status, 'Pending', 'Accepted', 'Completed', 'Declined'), r.deadline ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revision Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .request-card {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        .status-badge {
            font-size: 0.9rem;
        }
        .btn-accept { background-color: #28a745; color: white; }
        .btn-decline { background-color: #dc3545; color: white; }
        .btn-download { background-color: #007bff; color: white; }
        .btn-upload { background-color: #17a2b8; color: white; }
        .rating-stars {
            color: gold;
            font-size: 1.2em;
        }
        .alert-custom {
            border-left: 4px solid;
        }
        .revision-section {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4">Revision Requests</h2>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Here are all revision requests assigned to you.
        </div>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="request-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><?php echo htmlspecialchars($row['firstname'] . " " . $row['lastname']); ?></h5>
                        <span class="badge status-badge bg-<?php 
                            echo $row['status'] === 'Pending' ? 'warning' : 
                                 ($row['status'] === 'Accepted' ? 'success' : 
                                 ($row['status'] === 'Completed' ? 'info' : 'danger')); 
                        ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </div>
                    
                    <p><strong>Deadline:</strong> <?php echo htmlspecialchars($row['deadline']); ?></p>
                    <p><strong>Student's Instructions:</strong> <?php echo htmlspecialchars($row['comment']); ?></p>

                    <?php if ($row['status'] === 'Declined'): ?>
                        <div class="alert alert-danger alert-custom mb-3">
                            <strong>Decline Reason:</strong> <?php echo htmlspecialchars($row['decline_reason']); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($row['student_rating'])): ?>
                        <div class="alert alert-success alert-custom mb-3">
                            <strong>Student Rating:</strong>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star<?php echo $i > $row['student_rating'] ? '-half-alt' : ''; ?> rating-stars"></i>
                            <?php endfor; ?>
                            <p class="mb-0"><strong>Feedback:</strong> <?php echo htmlspecialchars($row['student_feedback']); ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="btn-group" role="group">
                        <!-- Download original file -->
                        

                        <?php if ($row['status'] === 'Pending'): ?>
                            <button class="btn btn-accept me-2" onclick="handleAction(<?php echo $row['id']; ?>, 'Accepted')">
                                <i class="fas fa-check"></i> Accept
                            </button>
                            <button class="btn btn-decline" data-bs-toggle="modal" 
                                    data-bs-target="#declineModal<?php echo $row['id']; ?>">
                                <i class="fas fa-times"></i> Decline
                            </button>
                        <?php elseif ($row['status'] === 'Accepted' || $row['status'] === 'Completed'): ?>
                            <button class="btn btn-upload" data-bs-toggle="modal" 
                                    data-bs-target="#revisionModal<?php echo $row['id']; ?>">
                                <i class="fas fa-upload"></i> Upload Revision
                            </button>
                            <a href="<?php echo $row['file_path']; ?>" class="btn btn-download" download>
                            <i class="fas fa-download"></i> Original File
                        </a>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($row['revision_file_path'])): ?>
                        <div class="revision-section mt-3">
                            <p><strong>Your Revision:</strong> 
                                <a href="<?php echo $row['revision_file_path']; ?>" class="btn btn-primary btn-sm" download>
                                    <i class="fas fa-download"></i> Download Revised File
                                </a>
                            </p>
                            <p class="mt-2"><strong>Your Notes:</strong> <?php echo htmlspecialchars($row['revision_comment']); ?></p>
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
                                            <option value="On Restday">Restday</option>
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
                                        <textarea class="form-control" name="revision_comment" rows="3" required
                                                  placeholder="Explain what changes you made..."></textarea>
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

        <a href="homepage.php" class="btn btn-secondary w-100 mt-3">
            <i class="fas fa-arrow-left"></i> Back to Homepage
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Handle accept action
        function handleAction(requestId, action) {
            fetch('update_request_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ 
                    request_id: requestId, 
                    status: action 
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

        // Submit decline with reason
        function submitDecline(requestId) {
            const form = document.getElementById(`declineForm${requestId}`);
            const formData = new FormData(form);
            const declineReason = formData.get('decline_reason');
            const otherReason = formData.get('other_reason');

            const reason = declineReason === 'Other' ? otherReason : declineReason;

            if (!reason) {
                alert('Please provide a decline reason');
                return;
            }

            fetch('update_request_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ 
                    request_id: requestId, 
                    status: 'Declined', 
                    decline_reason: reason 
                }),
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
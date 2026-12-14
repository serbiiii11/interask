<?php
session_start();

// Ensure the user is logged in and is an admin
if (!isset($_SESSION["user_id"]) || $_SESSION["user_as"] != 'Admin') {
    die("You must be an Admin to access this page.");
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sadproj";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch login history
$history_sql = "SELECT lh.id, lh.username, lh.login_time, lh.ip_address 
                FROM login_history lh 
                JOIN userss u ON lh.user_id = u.id 
                ORDER BY lh.login_time DESC";
$history_result = $conn->query($history_sql);

// Fetch all users
$users_sql = "SELECT id, username, user_as FROM userss";
$users_result = $conn->query($users_sql);

// Handle account termination
if (isset($_POST['delete_user'])) {
    $user_id = $_POST['user_id'];
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // First delete related records in other tables
        
        // Tables that reference user_id directly
        $delete_login_history = "DELETE FROM login_history WHERE user_id = ?";
        $stmt = $conn->prepare($delete_login_history);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        
        // Tables that reference user_id as student_id or educator_id
        $delete_requests = "DELETE FROM requests WHERE student_id = ? OR educator_id = ?";
        $stmt = $conn->prepare($delete_requests);
        $stmt->bind_param("ii", $user_id, $user_id);
        $stmt->execute();
        
        $delete_ratings = "DELETE FROM ratings WHERE user_id = ?";
        $stmt = $conn->prepare($delete_ratings);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        
        $delete_feedback = "DELETE FROM feedback WHERE user_id = ? OR educator_id = ?";
        $stmt = $conn->prepare($delete_feedback);
        $stmt->bind_param("ii", $user_id, $user_id);
        $stmt->execute();
        
        $delete_educator_reviews = "DELETE FROM educator_reviews WHERE student_id = ? OR educator_id = ?";
        $stmt = $conn->prepare($delete_educator_reviews);
        $stmt->bind_param("ii", $user_id, $user_id);
        $stmt->execute();
        
        $delete_educator_documents = "DELETE FROM educator_documents WHERE student_id = ? OR educator_id = ?";
        $stmt = $conn->prepare($delete_educator_documents);
        $stmt->bind_param("ii", $user_id, $user_id);
        $stmt->execute();
        
        $delete_documents = "DELETE FROM documents WHERE student_id = ?";
        $stmt = $conn->prepare($delete_documents);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        
        $delete_comments = "DELETE FROM comments WHERE user_id = ?";
        $stmt = $conn->prepare($delete_comments);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        
        $delete_hired_Educator = "DELETE FROM hired_Educator WHERE student_id = ? OR educator_id = ?";
        $stmt = $conn->prepare($delete_hired_Educator);
        $stmt->bind_param("ii", $user_id, $user_id);
        $stmt->execute();
        
        // Delete from Educator table if exists
        $delete_Educator = "DELETE FROM Educator WHERE user_id = ?";
        $stmt = $conn->prepare($delete_Educator);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        
        // Now delete the user
        $delete_sql = "DELETE FROM userss WHERE id = ?";
        $stmt = $conn->prepare($delete_sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        
        $conn->commit();
        header("Location: admin.php");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        die("Error deleting user: " . $e->getMessage());
    }
}

// Handle role update
if (isset($_POST['update_role'])) {
    $user_id = $_POST['user_id'];
    $new_role = $_POST['new_role'];
    $update_sql = "UPDATE userss SET user_as = ? WHERE id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("si", $new_role, $user_id);
    $stmt->execute();
    header("Location: admin.php");
    exit();
}

$conn->close();
?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Panel</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
    <div class="container mt-5">
        <!-- Back to Profile Button -->
        <a href="profile.php" class="btn btn-secondary mb-3">← Back to Profile</a>

        <h2 class="mb-4">Admin Panel</h2>

        <!-- Login History -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h4>Login History</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Login Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $history_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['username']; ?></td>
                                <td><?php echo $row['login_time']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Manage Users -->  
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>Manage Users</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $users_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['username']; ?></td>
                                <td><?php echo $row['user_as']; ?></td>
                                <td>
                                    <!-- Change Role -->
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                                        <select name="new_role" class="form-select d-inline w-auto">
                                            <option value="Admin" <?php echo ($row['user_as'] == 'Admin') ? 'selected' : ''; ?>>Admin</option>
                                            <option value="Student" <?php echo ($row['user_as'] == 'Student') ? 'selected' : ''; ?>>Student</option>
                                            <option value="Educator" <?php echo ($row['user_as'] == 'Educator') ? 'selected' : ''; ?>>Educator</option>
                                        </select>
                                        <button type="submit" name="update_role" class="btn btn-warning btn-sm">Update</button>
                                    </form>

                                    <!-- Terminate Account -->
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="delete_user" class="btn btn-danger btn-sm">Terminate</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>

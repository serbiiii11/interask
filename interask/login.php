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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT * FROM userss WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];  
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_as'] = $row['user_as'];

            // Update Online Status
            $update_stmt = $conn->prepare("UPDATE userss SET is_online = 1 WHERE id = ?");
            $update_stmt->bind_param("i", $row['id']);
            $update_stmt->execute();
            $update_stmt->close();

            // Capture Login History
            $user_id = $row['id']; 
            $username = $row['username'];
            $ip_address = $_SERVER['REMOTE_ADDR'];

            $history_stmt = $conn->prepare("INSERT INTO login_history (user_id, username, login_time, ip_address) VALUES (?, ?, NOW(), ?)");
            $history_stmt->bind_param("iss", $user_id, $username, $ip_address);
            $history_stmt->execute();
            $history_stmt->close();

            // Redirect based on role
            if ($row['user_as'] == 'Admin') {
                header("Location: admin.php");
            } else {
                header("Location: homepage.php");
            }
            exit();
        } else {
            $error = "Invalid credentials";
        }
    } else {
        $error = "Invalid credentials";
    }
    
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - InterAsk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: rgb(28, 47, 220);
            --primary-hover: rgb(59, 62, 246);
            --bg-color: rgb(217, 213, 232);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            height: 100vh;
            overflow: hidden;
        }
        
        .login-container {
            display: flex;
            height: 100vh;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.1);
        }
        
        .login-form {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            background: var(--bg-color);
            position: relative;
            overflow: hidden;
        }
        
        .login-form::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 70%);
            z-index: 0;
        }
        
        .form-container {
            max-width: 400px;
            width: 100%;
            text-align: center;
            position: relative;
            z-index: 1;
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .form-container:hover {
            transform: translateY(-5px);
        }
        
        .login-form h1 {
            font-family: 'Georgia', serif;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: var(--primary-color);
            position: relative;
        }
        
        .login-form h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--primary-color);
            border-radius: 3px;
        }
        
        .login-form h2 {
            margin-bottom: 1.5rem;
            font-weight: 500;
            color: #555;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(28, 47, 220, 0.15);
        }
        
        .btn-custom {
            background-color: var(--primary-color);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px;
            border-radius: 8px;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }
        
        .btn-custom:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(28, 47, 220, 0.3);
        }
        
        .login-image {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #f5f7fa, #e4e8f0);
            position: relative;
            overflow: hidden;
        }
        
        .half-page-logo {
            max-width: 80%;
            max-height: 80%;
            object-fit: contain;
            filter: drop-shadow(0 5px 15px rgba(0, 0, 0, 0.1));
            transition: transform 0.5s ease;
        }
        
        .login-image:hover .half-page-logo {
            transform: scale(1.03);
        }
        
        .text-small {
            font-size: 0.875rem;
            color: #666;
        }
        
        .text-danger {
            font-weight: 500;
        }
        
        a {
            color: var(--primary-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        a:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }
        
        @media (max-width: 992px) {
            .login-image {
                display: none;
            }
            .login-form {
                padding: 1rem;
            }
            .form-container {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-form">
            <div class="form-container">
                <h1>INTERASK</h1>
                <h2>Welcome!</h2>
                <?php if (isset($error)) echo "<p class='text-danger mb-3'>$error</p>"; ?>
                <form method="POST">
                    <div class="mb-3 text-start">
                        <label class="form-label">Email</label>
                        <input type="text" class="form-control" name="email" placeholder="email@example.com" required>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
                    </div>
                    <button type="submit" class="btn btn-custom w-100 mt-3">Login</button>
                </form>
                <div class="mt-3 text-center">
                    <a href="#" class="text-small">Forgot password?</a>
                </div>
                <p class="text-center mt-3 text-small">Don't have an account? <a href="signup.php">Register here</a></p>
            </div>
        </div>
        <div class="login-image">
            <img src="uploads/interask.png" alt="InterAsk Logo" class="half-page-logo">
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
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
    $firstname = htmlspecialchars($_POST['firstname']);
    $lastname = htmlspecialchars($_POST['lastname']);
    $dob = $_POST['dob'];
    $education = $_POST['education'];
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $user_as = $_POST['user_type'];
    $profile_picture = "default.jpg";

    // Additional fields for students
    $school_name = ($user_as === "Student") ? htmlspecialchars($_POST['school_name']) : null;

    // Additional fields for educators
    $last_school_graduated = ($user_as === "Educator") ? htmlspecialchars($_POST['last_school_graduated']) : null;
    $occupation = ($user_as === "Educator") ? htmlspecialchars($_POST['occupation']) : null;
    $field_of_expertise = ($user_as === "Educator") ? htmlspecialchars($_POST['field_of_expertise']) : null;

    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }

    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $photo_name = uniqid() . '_' . basename($_FILES['profile_picture']['name']);
        $photo_tmp = $_FILES['profile_picture']['tmp_name'];
        $photo_path = "uploads/" . $photo_name;
        move_uploaded_file($photo_tmp, $photo_path);
        $profile_picture = $photo_name;
    }

    $stmt = $conn->prepare("INSERT INTO userss (firstname, lastname, dob, education, username, password, email, phone, user_as, profile_picture, school_name, last_school_graduated, occupation, field_of_expertise) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssssssss", $firstname, $lastname, $dob, $education, $username, $hashed_password, $email, $phone, $user_as, $profile_picture, $school_name, $last_school_graduated, $occupation, $field_of_expertise);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        $error = "Error signing up.";
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - InterAsk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: rgb(85, 61, 240);
            --primary-hover: rgb(59, 25, 255);
            --form-bg: rgba(255, 255, 255, 0.9);
            --body-bg: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            --accent-color: #4cc9f0;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--body-bg);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background-attachment: fixed;
        }
        
        .signup-container {
            display: flex;
            min-height: 100vh;
            position: relative;
        }
        
        .signup-form {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            position: relative;
            overflow-y: auto;
            background: transparent;
        }
        
        .form-container {
            max-width: 500px;
        width: 100%;
        background: var(--form-bg);
        padding: 2.5rem;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
        transform: perspective(1000px) rotateX(0deg) rotateY(0deg); 
        }

        .form-container:hover {
        transform: perspective(1000px) rotateX(1deg) rotateY(1deg);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }
        
        .form-container h2 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1.5rem;
            text-align: center;
            position: relative;
        }
        
        .form-container h2::after {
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
        
        .signup-image {
            flex: 1;
        background: url('uploads/interask.png') no-repeat center center;
        background-size: 70%;
        position: relative;
        overflow: hidden;
        transition: all 0.5s ease;
        }
        .signup-image:hover {
        background-size: 75%;
        filter: brightness(1.05);
    }

        
    .signup-image::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(85, 61, 240, 0.1) 0%, rgba(59, 25, 255, 0.05) 100%);
        transition: all 0.5s ease;
    }

    .signup-image:hover::before {
        background: linear-gradient(135deg, rgba(85, 61, 240, 0.15) 0%, rgba(59, 25, 255, 0.1) 100%);
    }
        
        .signup-image::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 70%);
            animation: rotate 20s linear infinite;
            z-index: 1;
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .form-label {
            font-weight: 500;
            color: #555;
        }
        
        .form-label.required::after {
            content: '*';
            color: #dc3545;
            margin-left: 4px;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
            background-color: rgba(255, 255, 255, 0.8);
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(85, 61, 240, 0.15);
            background-color: white;
        }
        
        .btn-custom {
            background-color: var(--primary-color);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px;
            border-radius: 8px;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 1rem;
            position: relative;
            overflow: hidden;
        }
        
        .btn-custom:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(85, 61, 240, 0.3);
        }
        
        .btn-custom::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0) 70%);
            transform: scale(0);
            transition: transform 0.5s ease;
        }
        
        .btn-custom:hover::after {
            transform: scale(1);
        }
        
        .hidden {
            display: none;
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
        
        .form-group {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .error-message {
            color: #dc3545;
            font-size: 0.8rem;
            position: absolute;
            bottom: -20px;
            left: 0;
        }
        
        @media (max-width: 992px) {
            .signup-image {
                display: none;
            }
            .signup-form {
                padding: 1rem;
                background: url('uploads/interask.png') no-repeat center center;
                background-size: contain;
                background-color: var(--form-bg);
            }
            .form-container {
                padding: 2rem;
                backdrop-filter: none;
                background: rgba(255, 255, 255, 0.95);
            }
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <div class="signup-form">
            <div class="form-container">
                <h2>Create Your Account</h2>
                <?php if (isset($error)) echo "<p class='text-danger text-center mb-3'>$error</p>"; ?>
                <form method="POST" enctype="multipart/form-data" id="signupForm">
                    <!-- User Type Dropdown -->
                    <div class="form-group">
                        <label class="form-label required">User Type</label>
                        <select class="form-control" name="user_type" id="user_type" required>
                            <option value="">Select User Type</option>
                            <option value="Student">Student</option>
                            <option value="Educator">Educator</option>
                        </select>
                    </div>

                    <!-- Common Fields -->
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="form-label required">First Name</label>
                            <input type="text" class="form-control" name="firstname" required disabled>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="form-label required">Last Name</label>
                            <input type="text" class="form-control" name="lastname" required disabled>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">Date of Birth</label>
                        <input type="date" class="form-control" name="dob" required disabled>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">Educational Level</label>
                        <select class="form-control" name="education" id="education" required disabled>
                            <option value="">Select Educational Level</option>
                        </select>
                    </div>
                    
                    <!-- School Name Field (Visible only for Students) -->
                    <div class="form-group hidden" id="school_name_field">
                        <label class="form-label required">School Name</label>
                        <input type="text" class="form-control" name="school_name" disabled>
                    </div>
                    
                    <!-- Educator Fields (Visible only for Educators) -->
                    <div class="hidden" id="educator_fields">
                        <div class="form-group">
                            <label class="form-label required">Last School Graduated From</label>
                            <input type="text" class="form-control" name="last_school_graduated" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Occupation</label>
                            <input type="text" class="form-control" name="occupation" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Field of Expertise</label>
                            <input type="text" class="form-control" name="field_of_expertise" disabled>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">Username</label>
                        <input type="text" class="form-control" name="username" required disabled>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">Email</label>
                        <input type="email" class="form-control" name="email" required disabled>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">Password</label>
                        <input type="password" class="form-control" name="password" required disabled>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required">Phone Number</label>
                        <input type="text" class="form-control" name="phone" required disabled>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Profile Picture</label>
                        <input type="file" class="form-control" name="profile_picture" disabled>
                    </div>
                    
                    <button type="submit" class="btn btn-custom" id="submitBtn" disabled>Sign Up</button>
                </form>
                <p class="text-center mt-3 text-small">Already have an account? <a href="login.php">Log in here</a></p>
            </div>
        </div>
        <div class="signup-image"></div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Function to update educational level options based on user type
    function updateEducationOptions() {
        const userType = document.getElementById("user_type").value;
        const educationSelect = document.getElementById("education");
        const schoolNameField = document.getElementById("school_name_field");
        const educatorFields = document.getElementById("educator_fields");

        if (userType === "Student") {
            // Student options
            educationSelect.innerHTML = `
                <option value="">Select Educational Level</option>
                <option>Grade 1</option>
                <option>Grade 2</option>
                <option>Grade 3</option>
                <option>Grade 4</option>
                <option>Grade 5</option>
                <option>Grade 6</option>
                <option>Grade 7</option>
                <option>Grade 8</option>
                <option>Grade 9</option>
                <option>Grade 10</option>
                <option>Grade 11</option>
                <option>Grade 12</option>
                <option>College</option>
            `;
            schoolNameField.classList.remove("hidden");
            educatorFields.classList.add("hidden");
        } else if (userType === "Educator") {
            // Educator options
            educationSelect.innerHTML = `
                <option value="">Select Educational Level</option>
                <option>Graduated</option>
                <option>Master's Degree</option>
                <option>Doctor's Degree</option>
            `;
            schoolNameField.classList.add("hidden");
            educatorFields.classList.remove("hidden");
        }
    }

    // Function to update field validation status
    function updateFieldStatus(field) {
        const label = field.closest('.form-group').querySelector('.form-label');
        const isEmpty = !field.value.trim();
        
        // For specific fields, check additional requirements
        const isInvalid = 
            (field.type === 'password' && field.value.length < 8) || 
            (field.name === 'username' && field.value.length < 3) ||
            (field.name === 'phone' && !/^\d{10,}$/.test(field.value)) ||
            (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value));
        
        if (field.required && (isEmpty || isInvalid)) {
            label.classList.add('required');
        } else {
            label.classList.remove('required');
        }
        
        // Update submit button status
        validateForm();
    }

    // Function to validate entire form
    function validateForm() {
        const form = document.getElementById('signupForm');
        const fields = Array.from(form.elements).filter(el => 
            (el.tagName === 'INPUT' || el.tagName === 'SELECT') && 
            el.name !== 'profile_picture' && 
            el.type !== 'submit'
        );
        
        let allValid = true;
        
        for (const field of fields) {
            if (field.required) {
                const isEmpty = !field.value.trim();
                const isInvalid = 
                    (field.type === 'password' && field.value.length < 8) || 
                    (field.name === 'username' && field.value.length < 3) ||
                    (field.name === 'phone' && !/^\d{10,}$/.test(field.value)) ||
                    (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value));
                
                if (isEmpty || isInvalid) {
                    allValid = false;
                }
            }
        }
        
        document.getElementById('submitBtn').disabled = !allValid;
    }

    // Add event listeners
    document.getElementById("user_type").addEventListener("change", updateEducationOptions);
    
    // Add input event listeners to all form fields
    document.querySelectorAll('#signupForm input, #signupForm select').forEach(field => {
        field.addEventListener('input', function() {
            updateFieldStatus(field);
        });
        field.addEventListener('blur', function() {
            updateFieldStatus(field);
        });
    });

    // Initialize options on page load
    updateEducationOptions();
    
    // Enable all fields initially
    document.querySelectorAll('#signupForm input, #signupForm select').forEach(field => {
        field.disabled = false;
    });
</script>
</body>
</html>
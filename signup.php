<?php
session_start();
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $profile_picture = "default.png";
    if (isset($_FILES["profile_picture"]) && $_FILES["profile_picture"]["error"] == UPLOAD_ERR_OK) {
        $target_dir = "images/profiles/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        $file_ext = pathinfo($_FILES["profile_picture"]["name"], PATHINFO_EXTENSION);
        $profile_picture = uniqid() . '.' . $file_ext;
        $target_file = $target_dir . $profile_picture;
        
        // Validate image file
        $check = getimagesize($_FILES["profile_picture"]["tmp_name"]);
        if ($check !== false) {
            move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file);
        } else {
            $profile_picture = "default.png";
        }
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, profile_picture) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password, $profile_picture]);
        
        $_SESSION["user"] = $pdo->lastInsertId();
        $_SESSION["username"] = $username;
        header("Location: main.php");
        exit;
    } catch (PDOException $e) {
        $error = "Registration failed. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #e50914;
            --primary-dark: #b2070f;
            --dark: #141414;
            --dark-transparent: rgba(20, 20, 20, 0.9);
            --light: #ffffff;
            --gray: #8c8c8c;
            --gray-dark: #454545;
        }
        
        body {
            background: linear-gradient(135deg, var(--dark) 0%, #000000 100%);
            color: var(--light);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
            background-image: url('https://assets.nflxext.com/ffe/siteui/vlv3/9d3533b2-0e2b-40b2-95e0-ecd7979cc88b/2b3a0e3e-0d5a-4e1d-8f62-ea7d2a5b3e3d/US-en-20240311-popsignuptwoweeks-perspective_alpha_website_large.jpg');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: -1;
        }
        
        .signup-container {
            width: 550px;  /* Increased width */
            background-color: var(--dark-transparent);
            padding: 35px 45px;  /* Adjusted padding */
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
        height: auto; padding: 25px 45px; 
        }
        
        .signup-title {
            font-size: 1.6rem;
            font-weight: 600;
            margin-bottom: 25px;
            text-align: center;
            font-family: 'Montserrat', sans-serif;
            color: var(--light);
        }
        
        .form-control {
            background-color: rgba(51, 51, 51, 0.8);
            border: 1px solid var(--gray-dark);
            color: var(--light);
            height: 45px;
            margin-bottom: 15px;
            border-radius: 6px;
            padding: 10px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            background-color: var(--gray-dark);
            color: var(--light);
            box-shadow: 0 0 0 3px rgba(229, 9, 20, 0.3);
            border-color: var(--primary);
        }
        
        .form-label {
            color: var(--gray);
            font-size: 0.85rem;
            margin-bottom: 8px;
            display: block;
            font-weight: 500;
        }
        
        .btn-signup {
            background-color: var(--primary);
            border: none;
            height: 45px;
            font-weight: 600;
            margin-top: 15px;
            border-radius: 6px;
            font-size: 1rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-signup:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        .file-upload-label {
            padding: 10px 15px;
            background-color: rgba(51, 51, 51, 0.8);
            border-radius: 6px;
            color: var(--gray);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .file-upload-label:hover {
            background-color: var(--gray-dark);
            color: var(--light);
        }
        
        .login-link-container {
            margin-top: 20px;
            text-align: center;
            font-size: 0.9rem;
        }
        
        .login-link {
            color: var(--gray);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .login-link:hover {
            color: var(--primary);
            text-decoration: underline;
        }

        ::-webkit-input-placeholder { /* Chrome/Edge */
    color: rgba(255, 255, 255, 0.7) !important;
}
::-moz-placeholder { /* Firefox */
    color: rgba(255, 255, 255, 0.7) !important;
    opacity: 1;
}
:-ms-input-placeholder { /* IE */
    color: rgba(255, 255, 255, 0.7) !important;
}

        @media (max-width: 576px) {
            .signup-container {
                width: 95%;
                padding: 25px;
            }
            
            .signup-title {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h2 class="signup-title">Create Your Account</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter username" required>
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter email" required>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Create password" required>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Profile Picture (optional)</label>
                <div class="file-upload">
                    <label class="file-upload-label">
                        <span id="file-name">Choose file...</span>
                        <i class="fas fa-upload"></i>
                    </label>
                    <input type="file" name="profile_picture" id="profile_picture" accept="image/*" onchange="displayFileName(this)">
                </div>
            </div>
            
            <button type="submit" class="btn btn-signup">
                <i class="fas fa-user-plus me-2"></i> Sign In
            </button>
            
            <div class="login-link-container">
                <span class="text-light">Already have an account? </span>
                <a href="login.php" class="login-link">Login</a>
            </div>
        </form>
    </div>

    <script>
        function displayFileName(input) {
            const fileNameDisplay = document.getElementById('file-name');
            if (input.files.length > 0) {
                fileNameDisplay.textContent = input.files[0].name;
            } else {
                fileNameDisplay.textContent = 'Choose file...';
            }
        }
    </script>
</body>
</html>
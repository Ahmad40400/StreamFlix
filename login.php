<?php
session_start();
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: main.php");
        exit;
    } else {
        $error = "Invalid email or password. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - StreamFlix</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #141414;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .login-container {
            max-width: 450px;
            margin: auto;
            background-color: rgba(0, 0, 0, 0.75);
            padding: 40px;
            border-radius: 8px;
        }
        
        .login-logo {
            text-align: center;
            margin-bottom: 30px;
            color: #e50914;
            font-size: 2.5rem;
            font-weight: 700;
        }
        
        .form-control {
            background-color: #333;
            border: none;
            color: #fff;
            height: 50px;
            margin-bottom: 20px;
        }
        
        .form-control:focus {
            background-color: #454545;
            color: #fff;
            box-shadow: none;
        }
        
        .btn-login {
            background-color: #e50914;
            border: none;
            height: 50px;
            font-weight: 500;
            margin-top: 20px;
        }
        
        .btn-login:hover {
            background-color: #f40612;
        }
        
        .form-text {
            color: #8c8c8c;
        }
        
        .signup-link {
            color: #8c8c8c;
            text-decoration: none;
        }
        
        .signup-link:hover {
            color: #fff;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="login-logo">STREAMFLIX</div>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-login btn-block w-100">Sign In</button>
                <div class="d-flex justify-content-between mt-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">Remember me</label>
                    </div>
                    <a href="#" class="text-muted">Need help?</a>
                </div>
                <div class="mt-4 text-center">
                    <span class="text-muted">New to StreamFlix? </span>
                    <a href="signup.php" class="signup-link">Sign up now</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
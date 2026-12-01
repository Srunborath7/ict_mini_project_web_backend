<?php
require_once __DIR__ . "/../../connection/database.php";

$config = require __DIR__ . "/../../config/config.php";
$auth = new Auth($conn, (int) ($config["app"]["cookie_days"] ?? 30));

// If already logged in, go to dashboard
if ($auth->restoreFromCookie()) {
    Helper::redirect("../dashboard/dashboard.php");
}

if (isset($_POST["register"])) {
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
        Helper::alertAndRedirect("Please fill in all required fields.", "register.php");
    }

    if ($password !== $confirmPassword) {
        Helper::alertAndRedirect("Passwords do not match!", "register.php");
    }

    $result = $auth->register($username, $email, $password);
    $target = $result["success"] ? "login.php" : "register.php";
    Helper::alertAndRedirect($result["message"], $target);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Mini Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow-x: hidden;
            padding: 1.5rem 1rem;
        }

        body::before {
            content: '';
            position: absolute;
            top: -15%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255,255,255,0.06);
            border-radius: 50%;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: absolute;
            bottom: -20%;
            right: -5%;
            width: 600px;
            height: 600px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
            pointer-events: none;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: #fff;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 25px 60px rgba(0,0,0,0.15);
            position: relative;
            z-index: 1;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .auth-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #fff;
            margin: 0 auto 1.25rem;
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.35);
        }

        .auth-title {
            font-weight: 700;
            font-size: 1.5rem;
            color: #1e1e2d;
            margin-bottom: 0.25rem;
        }

        .auth-subtitle {
            font-size: 0.875rem;
            color: #9ca3af;
            margin-bottom: 1.75rem;
        }

        .form-control {
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            padding: 0.7rem 1rem 0.7rem 2.75rem;
            font-size: 0.875rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.15);
        }

        .input-group-icon {
            position: relative;
        }
        .input-group-icon i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1rem;
            z-index: 4;
        }

        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #374151;
        }

        .btn-auth {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 0.75rem;
            font-size: 0.95rem;
            font-weight: 600;
            color: #fff;
            transition: all 0.2s;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.35);
        }
        .btn-auth:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.45);
            color: #fff;
        }

        .login-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .login-link:hover {
            color: #764ba2;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="auth-card">
        <div class="text-center">
            <div class="auth-icon">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <h2 class="auth-title">Create Account</h2>
            <p class="auth-subtitle">Sign up to get started with Mini Project</p>
        </div>

        <form action="" method="POST">
            <!-- Username -->
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <div class="input-group-icon">
                    <i class="bi bi-person"></i>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required>
                </div>
            </div>
            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <div class="input-group-icon">
                    <i class="bi bi-envelope"></i>
                    <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
                </div>
            </div>
            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group-icon">
                    <i class="bi bi-lock"></i>
                    <input type="password" class="form-control" id="password" name="password" placeholder="At least 6 characters" minlength="6" required>
                </div>
            </div>
            <!-- Confirm Password -->
            <div class="mb-4">
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <div class="input-group-icon">
                    <i class="bi bi-shield-lock"></i>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Re-enter your password" minlength="6" required>
                </div>
            </div>
            <!-- Register Button -->
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-auth" name="register">
                    <i class="bi bi-person-check me-1"></i> Create Account
                </button>
            </div>
        </form>

        <div class="text-center">
            <p class="mb-0 small text-muted">
                Already have an account?
                <a href="login.php" class="login-link">Sign in</a>
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

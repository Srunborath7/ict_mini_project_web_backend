<?php
require_once __DIR__ . "/../../connection/database.php";

$config = require __DIR__ . "/../../config/config.php";
$auth = new Auth($conn, (int) ($config["app"]["cookie_days"] ?? 30));

if (($_GET["action"] ?? "") === "logout") {
    $auth->logout();
    Helper::redirect("login.php");
}

if (isset($_POST["login"])) {
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $remember = isset($_POST["remember"]);

    if (empty($email) || empty($password)) {
        Helper::alertAndRedirect("Please fill in all required fields.", "login.php");
    }

    $result = $auth->login($email, $password, $remember);
    $target = $result["success"] ? "../dashboard/dashboard.php" : "login.php";
    Helper::alertAndRedirect($result["message"], $target);
}

// If already logged in, go to dashboard
if ($auth->restoreFromCookie()) {
    Helper::redirect("../dashboard/dashboard.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Mini Project</title>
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
            overflow: hidden;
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
        }

        .login-card {
            width: 100%;
            max-width: 420px;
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

        .login-icon {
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

        .login-title {
            font-weight: 700;
            font-size: 1.5rem;
            color: #1e1e2d;
            margin-bottom: 0.25rem;
        }

        .login-subtitle {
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

        .btn-login {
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
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.45);
            color: #fff;
        }

        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }

        .register-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .register-link:hover {
            color: #764ba2;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="text-center">
            <div class="login-icon">
                <i class="bi bi-grid-fill"></i>
            </div>
            <h2 class="login-title">Welcome Back!</h2>
            <p class="login-subtitle">Sign in to continue to your dashboard</p>
        </div>

        <form action="" method="POST">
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
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                </div>
            </div>
            <!-- Remember Me -->
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label small" for="remember">Remember me</label>
                </div>
            </div>
            <!-- Login Button -->
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-login" name="login">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                </button>
            </div>
        </form>

        <div class="text-center">
            <p class="mb-0 small text-muted">
                Don't have an account?
                <a href="register.php" class="register-link">Create one</a>
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

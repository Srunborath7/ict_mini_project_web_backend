<?php
session_start();
include(__DIR__ . "/../../connection/database.php");

if (isset($_POST["login"])) {

    // Get Form Data
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (empty($email) || empty($password)) {
        echo "
            <script>
                alert('Please fill in all required fields.');
                window.location.href = '../../app/auth/login.php';
            </script>
        ";
        exit();
    }

    // SQL Query with Prepared Statement
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Database query error: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check User
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify Password
        if (password_verify($password, $user["password"]) || $password === $user["password"]) {
            // Save user in session
            $_SESSION["user_id"] = $user["id"] ?? null;
            $_SESSION["user_name"] = $user["name"] ?? $user["username"] ?? "";
            $_SESSION["user_email"] = $user["email"] ?? "";

            // Remember Me with Cookie (30 days)
            if (isset($_POST["remember"])) {
                setcookie("remember_email", $user["email"], time() + (86400 * 30), "/");
            } else {
                setcookie("remember_email", "", time() - 3600, "/");
            }

            echo "
                <script>
                    alert('User Login Successfully!');
                    window.location.href = '../../app/dashboard/dashboard.php';
                </script>
            ";
            exit();
        } else {
            echo "
                <script>
                    alert('Incorrect Password!');
                    window.location.href = '../../app/auth/login.php';
                </script>
            ";
            exit();
        }
    } else {
        echo "
            <script>
                alert('Email Not Found!');
                window.location.href = '../../app/auth/login.php';
            </script>
        ";
        exit();
    }

    $stmt->close();
} else {
    header("Location: ../../app/auth/login.php");
    exit();
}

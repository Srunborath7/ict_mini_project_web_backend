<?php
session_start();

// Check if session exists
if (isset($_SESSION["user_id"]) || isset($_SESSION["user_email"])) {
    header("Location: src/app/dashboard/dashboard.php");
    exit();
}

// Check if "Remember Me" cookie exists
if (isset($_COOKIE["remember_email"]) && !empty($_COOKIE["remember_email"])) {
    include(__DIR__ . "/src/connection/database.php");

    $email = $_COOKIE["remember_email"];
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION["user_id"] = $user["id"] ?? null;
            $_SESSION["user_name"] = $user["name"] ?? $user["username"] ?? "";
            $_SESSION["user_email"] = $user["email"] ?? "";

            $stmt->close();
            header("Location: src/app/dashboard/dashboard.php");
            exit();
        }
        $stmt->close();
    }

    // Clear invalid cookie if user was not found
    setcookie("remember_email", "", time() - 3600, "/");
}

// Not logged in (no session and no valid cookie) -> go to login page
header("Location: src/app/auth/login.php");
exit();

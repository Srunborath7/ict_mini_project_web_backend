<?php
    session_start();
    include_once(__DIR__ . "/../../connection/database.php");

    // Restore session from cookie if session is not set
    if (!isset($_SESSION["user_id"]) && !isset($_SESSION["user_email"])) {
        if (isset($_COOKIE["remember_email"]) && !empty($_COOKIE["remember_email"])) {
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
                }
                $stmt->close();
            }
        }
    }

    // If still not logged in, redirect to login page
    if (!isset($_SESSION["user_id"]) && !isset($_SESSION["user_email"])) {
        header("Location: ../auth/login.php");
        exit();
    }

$userName = !empty($_SESSION["user_name"]) ? $_SESSION["user_name"] : "User";

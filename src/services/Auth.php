<?php

class Auth
{
    private $conn;
    private $cookieDays;

    public function __construct($conn, $cookieDays = 30)
    {
        $this->conn = $conn;
        $this->cookieDays = $cookieDays;

        if (!isset($_SESSION)) {
            session_start();
        }
    }

    public function isLoggedIn()
    {
        return isset($_SESSION["user_id"]) || isset($_SESSION["user_email"]);
    }

    public function setSessionUser($user)
    {
        $_SESSION["user_id"] = $user["id"] ?? null;
        $_SESSION["user_name"] = $user["name"] ?? $user["username"] ?? "";
        $_SESSION["user_email"] = $user["email"] ?? "";
    }

    private function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        if (!$stmt) {
            die("Database query error: " . $this->conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = ($result && $result->num_rows > 0) ? $result->fetch_assoc() : null;
        $stmt->close();

        return $user;
    }

    public function restoreFromCookie()
    {
        if ($this->isLoggedIn()) {
            return true;
        }

        if (!empty($_COOKIE["remember_email"])) {
            $user = $this->findUserByEmail($_COOKIE["remember_email"]);
            if ($user) {
                $this->setSessionUser($user);
                return true;
            }

            setcookie("remember_email", "", time() - 3600, "/");
        }

        return false;
    }

    public function login($email, $password, $remember = false)
    {
        $user = $this->findUserByEmail($email);
        if (!$user) {
            return ["success" => false, "message" => "Email Not Found!"];
        }

        if (!password_verify($password, $user["password"]) && $password !== $user["password"]) {
            return ["success" => false, "message" => "Incorrect Password!"];
        }

        $this->setSessionUser($user);

        if ($remember) {
            setcookie("remember_email", $user["email"], time() + (86400 * $this->cookieDays), "/");
        } else {
            setcookie("remember_email", "", time() - 3600, "/");
        }

        return ["success" => true, "message" => "User Login Successfully!"];
    }

    public function register($username, $email, $password)
    {
        if (empty($username) || empty($email) || empty($password)) {
            return ["success" => false, "message" => "Please fill in all required fields."];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ["success" => false, "message" => "Please enter a valid email address."];
        }

        if (strlen($password) < 6) {
            return ["success" => false, "message" => "Password must be at least 6 characters long."];
        }

        if ($this->findUserByEmail($email)) {
            return ["success" => false, "message" => "Email is already registered!"];
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        if (!$stmt) {
            die("Database query error: " . $this->conn->error);
        }

        $stmt->bind_param("sss", $username, $email, $hashedPassword);
        $success = $stmt->execute();
        $stmt->close();

        if (!$success) {
            return ["success" => false, "message" => "Failed to create account. Please try again."];
        }

        return ["success" => true, "message" => "Account created successfully! Please sign in."];
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        setcookie("remember_email", "", time() - 3600, "/");
    }

    public function requireAuth($redirectTo = "../auth/login.php")
    {
        if (!$this->restoreFromCookie()) {
            Helper::redirect($redirectTo);
        }
    }

    public function getUserName()
    {
        return !empty($_SESSION["user_name"]) ? $_SESSION["user_name"] : "User";
    }
}

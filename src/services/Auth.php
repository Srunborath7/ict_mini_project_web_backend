<?php

class Auth
{
    private mysqli $conn;
    private int $cookieDays;

    public function __construct(mysqli $conn, int $cookieDays = 30)
    {
        $this->conn = $conn;
        $this->cookieDays = $cookieDays;
    }

    public static function ensureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function isLoggedIn(): bool
    {
        self::ensureSession();
        return isset($_SESSION["user_id"]) || isset($_SESSION["user_email"]);
    }

    public function setSessionUser(array $user): void
    {
        self::ensureSession();
        $_SESSION["user_id"] = $user["id"] ?? null;
        $_SESSION["user_name"] = $user["name"] ?? $user["username"] ?? "";
        $_SESSION["user_email"] = $user["email"] ?? "";
    }

    private function findUserByEmail(string $email): ?array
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

    public function restoreFromCookie(): bool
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

    public function login(string $email, string $password, bool $remember = false): array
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

    public function logout(): void
    {
        self::ensureSession();
        session_unset();
        session_destroy();
        setcookie("remember_email", "", time() - 3600, "/");
    }

    public function requireAuth(string $redirectTo = "../auth/login.php"): void
    {
        if (!$this->restoreFromCookie()) {
            Helper::redirect($redirectTo);
        }
    }

    public function getUserName(): string
    {
        self::ensureSession();
        return !empty($_SESSION["user_name"]) ? $_SESSION["user_name"] : "User";
    }
}

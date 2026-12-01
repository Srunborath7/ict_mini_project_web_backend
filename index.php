<?php
require_once __DIR__ . "/src/connection/database.php";

$config = require __DIR__ . "/src/config/config.php";
$auth = new Auth($conn, (int) ($config["app"]["cookie_days"] ?? 30));

if ($auth->restoreFromCookie()) {
    Helper::redirect("src/app/dashboard/dashboard.php");
}

Helper::redirect("src/app/auth/login.php");

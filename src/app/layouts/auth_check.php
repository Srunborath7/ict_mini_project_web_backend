<?php
require_once __DIR__ . "/../../connection/database.php";

$config = require __DIR__ . "/../../config/config.php";
$auth = new Auth($conn, (int) ($config["app"]["cookie_days"] ?? 30));
$auth->requireAuth("../auth/login.php");

$userName = $auth->getUserName();

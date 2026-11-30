<?php
session_start();
session_unset();
session_destroy();

// Clear the Remember Me cookie
setcookie("remember_email", "", time() - 3600, "/");

header("Location: ../../app/auth/login.php");
exit();

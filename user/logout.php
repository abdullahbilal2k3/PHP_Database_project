<?php
session_start();

// Saare session variables ko khali karein
$_SESSION = array();

// Agar session cookie hai toh usay bhi delete karein
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-42000, '/');
}

// Session khatam karein
session_destroy();

// User ko login page par wapas bhej dein
header("Location: login.php");
exit();
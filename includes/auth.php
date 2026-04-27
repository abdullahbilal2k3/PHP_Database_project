<?php
// Session check sirf tab shuru karein agar pehle se shuru na ho
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Ye function check karega ke user logged in hai ya nahi.
 * Agar nahi, toh usay login page par bhej dega.
 */
if (!isset($_SESSION['user_id'])) {
    // Determine the path to redirect to login
    // Ye logic auto-detect karegi ke hum folder ke kitna andar hain
    header("Location: /book_system/user/login.php");
    exit();
}

// Role-based Security (Optional but Recommended)
// Agar koi user koshish kare admin page par jane ki bina permission ke
function checkRole($allowedRole) {
    if ($_SESSION['role'] !== $allowedRole) {
        die("<div style='color:red; text-align:center; margin-top:50px;'>
                <h2>Access Denied!</h2>
                <p>You do not have permission to access this area.</p>
                <a href='/book_system/user/dashboard.php'>Go Back to Dashboard</a>
             </div>");
    }
}
?>
<?php
session_start();
require_once '../config/db.php';

// Security: Check if user is Superadmin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
    die("Unauthorized Access!");
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id']; // ID ko integer mein convert karein (Security)
    $current_superadmin_id = $_SESSION['user_id'];

    // Requirement: Check ke Superadmin khud ko delete na kare
    if ($id === $current_superadmin_id) {
        echo "<script>alert('Error: You cannot delete your own account!'); window.location='dashboard.php';</script>";
        exit();
    }

    try {
        // Delete User
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        
        // Success message ke sath redirect
        header("Location: dashboard.php?msg=deleted");
    } catch (PDOException $e) {
        // Error logging
        error_log("Delete Error: " . $e->getMessage());
        header("Location: dashboard.php?msg=error");
    }
} else {
    header("Location: dashboard.php");
}
exit();
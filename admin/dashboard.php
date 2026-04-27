<?php
session_start();
require_once '../config/db.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

// Fetch all requests using JOIN (Requirement 4.1)
$query = "SELECT book_requests.*, users.username, users.email 
          FROM book_requests 
          JOIN users ON book_requests.user_id = users.id 
          ORDER BY book_requests.created_at DESC";
$stmt = $pdo->query($query);
$requests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | Book Request System</title>
    <style>
        :root {
            --primary: #2c3e50;
            --accent: #3498db;
            --bg: #f4f7f6;
            --text: #333;
        }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--bg); margin: 0; color: var(--text); }
        .navbar { background: var(--primary); color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .container { padding: 2rem; max-width: 1200px; margin: auto; }
        .header-box { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .logout-btn { background: #e74c3c; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 14px; }
        
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        th { background: var(--primary); color: white; padding: 15px; text-align: left; text-transform: uppercase; font-size: 13px; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 14px; }
        tr:hover { background: #f9f9f9; }
        
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: capitalize; }
        .status-completed { background: #d4edda; color: #155724; }
        .status-pending { background: #fff3cd; color: #856404; }
        
        .role-tag { font-size: 11px; background: #eee; padding: 2px 6px; border-radius: 3px; margin-left: 5px; color: #666; }
    </style>
</head>
<body>

<div class="navbar">
    <h2>Admin Dashboard</h2>
    <span>Logged in as: <strong><?php echo $_SESSION['username']; ?></strong> (Admin)</span>
</div>

<div class="container">
    <div class="header-box">
        <h3>Recent Book Requests</h3>
        <a href="../user/logout.php" class="logout-btn">Logout System</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User Details</th>
                <th>Requested Category</th>
                <th>Status</th>
                <th>Request Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($requests) > 0): ?>
                <?php foreach ($requests as $req): ?>
                <tr>
                    <td>#<?php echo $req['id']; ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($req['username']); ?></strong><br>
                        <small style="color: #666;"><?php echo htmlspecialchars($req['email']); ?></small>
                    </td>
                    <td><span style="color: var(--accent); font-weight: 500;"><?php echo $req['category']; ?></span></td>
                    <td>
                        <span class="status-badge <?php echo ($req['status'] == 'completed') ? 'status-completed' : 'status-pending'; ?>">
                            <?php echo $req['status']; ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y - h:i A', strtotime($req['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 40px; color: #999;">No book requests found in the database.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
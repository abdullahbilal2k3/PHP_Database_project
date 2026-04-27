<?php
session_start();
require_once '../config/db.php';

// Security Check: Only Superadmin allowed
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
    header("Location: ../user/login.php");
    exit();
}

// Fetch all users except the logged-in superadmin
$stmt = $pdo->prepare("SELECT id, username, email, role FROM users WHERE id != ?");
$stmt->execute([$_SESSION['user_id']]);
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Superadmin | User Management</title>
    <style>
        :root {
            --primary: #1a252f;
            --secondary: #2c3e50;
            --danger: #e74c3c;
            --success: #27ae60;
            --bg: #f4f7f6;
        }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); margin: 0; color: #333; }
        .navbar { background: var(--primary); color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .container { padding: 2rem; max-width: 1100px; margin: auto; }
        
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h3 { margin-top: 0; color: var(--secondary); border-bottom: 2px solid #eee; padding-bottom: 10px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8f9fa; color: #777; padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; text-transform: uppercase; font-size: 12px; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 14px; }
        tr:hover { background: #fcfcfc; }

        /* Role Badges */
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .badge-admin { background: #d1ecf1; color: #0c5460; }
        .badge-user { background: #e2e3e5; color: #383d41; }
        .badge-super { background: #fff3cd; color: #856404; }

        .del-btn { 
            color: white; 
            background: var(--danger); 
            padding: 6px 12px; 
            text-decoration: none; 
            border-radius: 4px; 
            font-size: 13px;
            transition: 0.3s;
        }
        .del-btn:hover { background: #c0392b; box-shadow: 0 2px 4px rgba(0,0,0,0.2); }
        .logout-link { color: #aaa; text-decoration: none; font-size: 14px; }
        .logout-link:hover { color: white; }
    </style>
</head>
<body>

<div class="navbar">
    <h2>Superadmin Control Panel</h2>
    <div>
        <span style="margin-right:20px;">Welcome, <strong><?php echo $_SESSION['username']; ?></strong></span>
        <a href="../user/logout.php" class="logout-link">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h3>System User Management</h3>
        <p style="color: #666; font-size: 14px;">Total Users Found: <?php echo count($users); ?></p>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User Information</th>
                    <th>Access Level</th>
                    <th style="text-align: right;">Operations</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td>#<?php echo $u['id']; ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($u['username']); ?></strong><br>
                        <small style="color: #888;"><?php echo htmlspecialchars($u['email']); ?></small>
                    </td>
                    <td>
                        <?php 
                            $badgeClass = ($u['role'] == 'admin') ? 'badge-admin' : (($u['role'] == 'superadmin') ? 'badge-super' : 'badge-user');
                        ?>
                        <span class="badge <?php echo $badgeClass; ?>">
                            <?php echo strtoupper($u['role']); ?>
                        </span>
                    </td>
                    <td style="text-align: right;">
                        <a href="delete_user.php?id=<?php echo $u['id']; ?>" 
                           class="del-btn" 
                           onclick="return confirm('Attention: Are you sure you want to permanently delete this user?')">
                           Remove User
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
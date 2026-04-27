<?php
session_start();
// Security: Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Book System</title>
    <style>
        :root {
            --primary: #3498db;
            --dark: #2c3e50;
            --light: #f4f7f6;
            --white: #ffffff;
        }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--light); margin: 0; color: #333; }
        
        /* Navbar Styling */
        .navbar { background: var(--dark); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .navbar h2 { margin: 0; font-size: 20px; letter-spacing: 1px; }
        .logout-link { color: #ecf0f1; text-decoration: none; border: 1px solid #ecf0f1; padding: 5px 15px; border-radius: 20px; transition: 0.3s; font-size: 14px; }
        .logout-link:hover { background: #e74c3c; border-color: #e74c3c; }

        .container { max-width: 800px; margin: 50px auto; padding: 0 20px; }
        
        /* Card Styling */
        .card { background: var(--white); padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); text-align: center; }
        .welcome-msg { margin-bottom: 30px; }
        .welcome-msg h1 { margin: 0; color: var(--dark); font-size: 28px; }
        .role-tag { background: #e8f4fd; color: var(--primary); padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: bold; text-transform: uppercase; }

        hr { border: 0; border-top: 1px solid #eee; margin: 30px 0; }

        /* Form Styling */
        .form-group { text-align: left; max-width: 400px; margin: 0 auto; }
        label { display: block; margin-bottom: 10px; font-weight: 600; color: #555; }
        select { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 16px; outline: none; transition: 0.3s; background: #fff; }
        select:focus { border-color: var(--primary); }
        
        button { width: 100%; margin-top: 25px; background: var(--primary); color: white; border: none; padding: 14px; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3); }
        button:hover { background: #2980b9; transform: translateY(-2px); }
        
        .info-text { margin-top: 20px; font-size: 13px; color: #888; }
    </style>
</head>
<body>

<div class="navbar">
    <h2>📚 BOOK SYSTEM</h2>
    <a href="logout.php" class="logout-link">Logout</a>
</div>

<div class="container">
    <div class="card">
        <div class="welcome-msg">
            <span class="role-tag"><?php echo $_SESSION['role']; ?> Account</span>
            <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            <p>Ready to discover some new books today?</p>
        </div>

        <hr>

        <div class="form-group">
            <h3>Request New Category</h3>
            <form action="process_request.php" method="POST">
                <label for="category">Choose a Book Category:</label>
                <select name="category" id="category" required>
                    <option value="" disabled selected>-- Select a category --</option>
                    <option value="Application Development">Application Development</option>
                    <option value="Mobile Computing">Mobile Computing</option>
                    <option value="Artificial Intelligence">Artificial Intelligence</option>
                </select>
                
                <button type="submit" name="submit_request">Fetch Books via API</button>
            </form>
        </div>

        <p class="info-text">Note: You can make one request every 2 minutes.</p>
    </div>
</div>

</body>
</html>
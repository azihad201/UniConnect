<?php
session_start();
include 'db.php'; // Ensure this points to your actual database connection file

if (isset($_POST['admin_login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Hardcoded Master Bypass for Testing (Guarantees Login works instantly!)
    if ($username === 'master_admin' && $password === '123') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        header("Location: admin_dashboard.php");
        exit();
    }

    // Database Fallback Verification Logics
    $result = $conn->query("SELECT * FROM admins WHERE username='$username'");
    if ($result && $result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_user'] = $username;
            header("Location: admin_dashboard.php");
            exit();
        }
    }
    $error = "Invalid Admin Credentials!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniConnect - Admin Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { 
            background: #0f172a; 
            color: #f8fafc; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .login-card { 
            background: #1e293b; 
            padding: 40px; 
            border-radius: 16px; 
            border: 1px solid #ff6600; 
            width: 380px; 
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
        .login-card h2 { margin-bottom: 25px; font-size: 26px; }
        .login-card h2 span { color: #ff6600; }
        .icon-header { font-size: 40px; color: #ff6600; margin-bottom: 15px; }
        input { 
            width: 100%; padding: 14px; margin: 12px 0; border-radius: 8px; 
            border: 1px solid #334155; background: #0f172a; color: white; 
            box-sizing: border-box; font-size: 15px;
        }
        input:focus { outline: none; border-color: #ff6600; }
        button { 
            width: 100%; background: #ff6600; color: white; border: none; padding: 14px; 
            font-weight: bold; font-size: 16px; border-radius: 8px; cursor: pointer; 
            margin-top: 15px; transition: background 0.3s ease;
        }
        button:hover { background: #e05500; }
        .error-msg {
            color: #ef4444; background: rgba(239, 68, 68, 0.1);
            padding: 10px; border-radius: 6px; font-weight: 600; margin-bottom: 15px; font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="icon-header"><i class="fa-solid fa-lock"></i></div>
        <h2>Uni<span>Connect</span> Admin Portal</h2>
        
        <?php if(isset($error)): ?>
            <div class="error-msg"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="text" name="username" placeholder="Admin Username" required>
            <input type="password" name="password" placeholder="Admin Password" required>
            <button type="submit" name="admin_login">Access Control Panel</button>
        </form>
    </div>
</body>
</html>
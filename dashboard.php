<?php
session_start();
include 'db.php';

// Redirect to login page if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch the latest user info (like Reputation Points) from database
$sql = "SELECT * FROM users WHERE student_id = '$user_id'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniConnect - Dashboard</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #121212; 
            margin: 0; 
            padding: 20px; 
            color: #ffffff;
        }
        .navbar {
            background-color: #1e1e1e;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #ff6600;
            border-radius: 5px;
        }
        .navbar h2 { color: #ff6600; margin: 0; }
        .logout-btn {
            background-color: #ff6600;
            color: #121212;
            padding: 8px 15px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 4px;
        }
        .logout-btn:hover { background-color: #ff8533; }
        
        .dashboard-container {
            max-width: 900px;
            margin: 30px auto;
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 20px;
        }
        .card {
            background-color: #1e1e1e;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #ff6600;
        }
        .profile-card h3 { color: #ff6600; margin-top: 0; }
        .profile-card p { margin: 10px 0; color: #cccccc; }
        .reputation-box {
            background-color: #2a2a2a;
            padding: 15px;
            text-align: center;
            border-radius: 5px;
            margin-top: 15px;
            border: 1px dashed #ff6600;
        }
        .reputation-box h1 { color: #ff6600; margin: 5px 0; }
        
        .main-content h3 { color: #ff8533; margin-top: 0; }
        .menu-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }
        .menu-item {
            background-color: #2a2a2a;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
            color: #ffffff;
            font-weight: bold;
            border: 1px solid #444;
            transition: 0.3s;
        }
        .menu-item:hover {
            border-color: #ff6600;
            background-color: #333;
            color: #ff6600;
        }
    </style>
</head>
<body>

<div class="navbar">
    <h2>🚀 UniConnect</h2>
    <div>
        <span style="margin-right: 15px; color: #ff8533;">Welcome, <?php echo $user['full_name']; ?></span>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<div class="dashboard-container">
    
    <div class="card profile-card">
        <h3>My Profile</h3>
        <p><strong>ID:</strong> <?php echo $user['student_id']; ?></p>
        <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
        <p><strong>Dept:</strong> <?php echo $user['department']; ?></p>
        <p><strong>Trimester:</strong> <?php echo $user['trimester']; ?></p>
        
        <div class="reputation-box">
            <span>🔥 Reputation Points</span>
            <h1><?php echo $user['reputation_points']; ?></h1>
        </div>
    </div>
    
    <div class="card main-content">
        <h3>Dashboard Menu</h3>
        <p style="color: #aaa;">Explore features and connect with your university peers.</p>
        
        <div class="menu-grid">
            <a href="course_connect.php" class="menu-item">📚 Course Connection</a>
            <a href="share_notes.php" class="menu-item">📝 Share Notes</a>
            <a href="messaging.php" class="menu-item">💬 Messaging System</a>
           <a href="campus_feed.php" class="menu-item">📢 Campus Feed / Posts</a>
        </div>
    </div>

</div>

</body>
</html>
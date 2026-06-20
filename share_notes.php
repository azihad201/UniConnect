<?php
session_start();
include 'db.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$message_type = "";

// Handle Note Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['share_note'])) {
    $title = $_POST['title'];
    $course_id = $_POST['course_id'];
    $drive_link = $_POST['drive_link'];

    if (!filter_var($drive_link, FILTER_VALIDATE_URL)) {
        $message = "❌ Please enter a valid Drive URL link!";
        $message_type = "error";
    } else {
        // Insert into notes table
        $sql = "INSERT INTO notes (user_id, course_id, title, file_path) VALUES ('$user_id', '$course_id', '$title', '$drive_link')";
        if ($conn->query($sql) === TRUE) {
            
            // 🔥 UPDATE USER REPUTATION POINTS (+10 Points)
            $update_reputation = "UPDATE users SET reputation_points = reputation_points + 10 WHERE student_id = '$user_id'";
            $conn->query($update_reputation);

            $message = "🎉 Resource shared successfully! You earned +10 Reputation Points!";
            $message_type = "success";
        } else {
            $message = "❌ Error sharing note: " . $conn->error;
            $message_type = "error";
        }
    }
}

// Fetch all courses for dropdown menu
$courses_sql = "SELECT * FROM courses ORDER BY course_name ASC";
$all_courses = $conn->query($courses_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniConnect - Share Notes</title>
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
        .navbar h2 a { color: #ff6600; text-decoration: none; }
        .back-btn {
            background-color: #ff6600;
            color: #121212;
            padding: 8px 15px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 4px;
        }
        .back-btn:hover { background-color: #ff8533; }
        
        .container {
            max-width: 1000px;
            margin: 30px auto;
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 20px;
        }
        .card {
            background-color: #1e1e1e;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #ff6600;
        }
        h3 { color: #ff6600; margin-top: 0; border-bottom: 1px solid #ff6600; padding-bottom: 5px; }
        
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; margin-bottom: 5px; color: #ff8533; font-weight: bold; }
        .input-group input, .input-group select { 
            width: 100%; 
            padding: 10px; 
            background-color: #2a2a2a; 
            border: 1px solid #444; 
            border-radius: 5px; 
            color: #ffffff;
            box-sizing: border-box; 
        }
        .btn { 
            width: 100%; 
            padding: 12px; 
            background-color: #ff6600; 
            color: #121212; 
            border: none; 
            border-radius: 5px; 
            font-size: 16px; 
            cursor: pointer; 
            font-weight: bold; 
        }
        .btn:hover { background-color: #ff8533; }
        
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; text-align: center; font-weight: bold; }
        .success { background-color: #1e4620; color: #81c784; }
        .error { background-color: #4e1c1c; color: #e57373; }

        .note-card {
            background-color: #2a2a2a;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            border-left: 4px solid #ff6600;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .note-info h4 { margin: 0 0 5px 0; color: #ff8533; }
        .note-info p { margin: 0; font-size: 13px; color: #aaa; }
        .download-btn {
            background-color: #ff6600;
            color: #121212;
            padding: 6px 12px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 4px;
            font-size: 13px;
        }
        .download-btn:hover { background-color: #ff8533; }
    </style>
</head>
<body>

<div class="navbar">
    <h2><a href="dashboard.php">🚀 UniConnect</a></h2>
    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

<div class="container">
    
    <div class="card">
        <h3>Share Study Material / Note</h3>
        
        <?php if (!empty($message)): ?>
            <div class="alert <?php echo $message_type; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="share_notes.php" method="POST">
            <div class="input-group">
                <label for="title">Topic / Title Name</label>
                <input type="text" id="title" name="title" placeholder="e.g., Midterm Short Notes" required>
            </div>

            <div class="input-group">
                <label for="course_id">Select Course</label>
                <select id="course_id" name="course_id" required>
                    <option value="">-- Choose Course --</option>
                    <?php while($row = $all_courses->fetch_assoc()): ?>
                        <option value="<?php echo $row['course_id']; ?>">
                            <?php echo $row['course_code'] . " - " . $row['course_name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="input-group">
                <label for="drive_link">Google Drive or Dropbox Link</label>
                <input type="url" id="drive_link" name="drive_link" placeholder="https://drive.google.com/..." required>
            </div>

            <button type="submit" name="share_note" class="btn">Share Material</button>
        </form>
    </div>
    
    <div class="card">
        <h3>Shared Notes Hub</h3>
        
        <?php
        // Fetch ALL notes shared by all users with Course and User Details using JOIN
        $feed_sql = "SELECT n.title, n.file_path, c.course_code, u.full_name 
                     FROM notes n
                     JOIN courses c ON n.course_id = c.course_id
                     JOIN users u ON n.user_id = u.student_id
                     ORDER BY n.note_id DESC";
        $feed_result = $conn->query($feed_sql);

        if ($feed_result && $feed_result->num_rows > 0) {
            while($note = $feed_result->fetch_assoc()) {
                echo "<div class='note-card'>";
                echo "<div class='note-info'>";
                echo "<h4>" . $note['title'] . " (" . $note['course_code'] . ")</h4>";
                echo "<p>Uploaded By: 👤 " . $note['full_name'] . "</p>";
                echo "</div>";
                echo "<a href='" . $note['file_path'] . "' target='_blank' class='download-btn'>🔗 View Note</a>";
                echo "</div>";
            }
        } else {
            echo "<p style='color: #888; text-align:center; margin-top:40px;'>No study materials shared yet. Be the first to share!</p>";
        }
        ?>
    </div>

</div>

</body>
</html>
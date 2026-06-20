<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; 
$message = "";
$message_type = "";

// --- Handle Deleting a Post ---
if (isset($_GET['action']) && $_GET['action'] == 'delete_post' && isset($_GET['post_id'])) {
    $p_id = $_GET['post_id'];
    
    // Check if current user owns the post
    $check_author = "SELECT * FROM posts WHERE post_id = '$p_id' AND user_id = '$user_id'";
    $author_res = $conn->query($check_author);
    
    if ($author_res && $author_res->num_rows > 0) {
        $post_data = $author_res->fetch_assoc();
        
        // Delete physical file from uploads folder if it exists
        if (!empty($post_data['media_path']) && file_exists($post_data['media_path'])) {
            unlink($post_data['media_path']);
        }
        
        // Delete post from DB (Likes & Comments will auto-delete due to foreign key cascade)
        $conn->query("DELETE FROM posts WHERE post_id = '$p_id'");
    }
    header("Location: campus_feed.php");
    exit();
}

// --- Handle Like / Dislike Toggle ---
if (isset($_GET['action']) && $_GET['action'] == 'toggle_like' && isset($_GET['post_id'])) {
    $p_id = $_GET['post_id'];
    $check_like = "SELECT * FROM post_likes WHERE post_id = '$p_id' AND user_id = '$user_id'";
    $like_res = $conn->query($check_like);
    if ($like_res && $like_res->num_rows > 0) {
        $conn->query("DELETE FROM post_likes WHERE post_id = '$p_id' AND user_id = '$user_id'");
    } else {
        $conn->query("INSERT INTO post_likes (post_id, user_id) VALUES ('$p_id', '$user_id')");
    }
    header("Location: campus_feed.php");
    exit();
}

// --- Handle Submitting a New Comment ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_comment'])) {
    $post_id = $_POST['post_id'];
    $comment_text = mysqli_real_escape_string($conn, $_POST['comment_text']);

    if (!empty(trim($comment_text))) {
        $comment_sql = "INSERT INTO post_comments (post_id, user_id, comment_text) VALUES ('$post_id', '$user_id', '$comment_text')";
        $conn->query($comment_sql);
    }
    header("Location: campus_feed.php");
    exit();
}

// --- Handle Creating New Post with Media Upload ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_post'])) {
    $post_content = mysqli_real_escape_string($conn, $_POST['post_content']);
    $media_path = "";

    // File Upload Handler
    if (isset($_FILES['media_file']) && $_FILES['media_file']['error'] == 0) {
        $target_dir = "uploads/";
        
        // Auto-create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $original_name = basename($_FILES["media_file"]["name"]);
        $file_type = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
        
        // Generate a completely unique safe file name
        $unique_file_name = time() . "_" . uniqid() . "." . $file_type;
        $target_file = $target_dir . $unique_file_name;
        
        // Allowed common Image & Video formats
        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'mp4', 'avi', 'mov', 'mkv', 'webp');
        if (in_array($file_type, $allowed)) {
            if (move_uploaded_file($_FILES["media_file"]["tmp_name"], $target_file)) {
                $media_path = $target_file;
            } else {
                $message = "❌ Failed to save uploaded file. Check folder permissions!";
                $message_type = "error";
            }
        } else {
            $message = "❌ Invalid format! Only Images & Videos are allowed.";
            $message_type = "error";
        }
    }

    // Insert to database if file error message isn't already set
    if (empty($message)) {
        if (empty(trim($post_content)) && empty($media_path)) {
            $message = "❌ Post cannot be completely empty!";
            $message_type = "error";
        } else {
            $sql = "INSERT INTO posts (user_id, content, media_path) VALUES ('$user_id', '$post_content', '$media_path')";
            if ($conn->query($sql) === TRUE) {
                $message = "📢 Post published on Campus Feed!";
                $message_type = "success";
            } else {
                $message = "❌ Database Error: " . $conn->error;
                $message_type = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniConnect - Campus Feed</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #121212; margin: 0; padding: 20px; color: #ffffff; }
        .navbar { background-color: #1e1e1e; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #ff6600; border-radius: 5px; }
        .navbar h2 a { color: #ff6600; text-decoration: none; }
        .back-btn { background-color: #ff6600; color: #121212; padding: 8px 15px; text-decoration: none; font-weight: bold; border-radius: 4px; }
        .back-btn:hover { background-color: #ff8533; }
        .container { max-width: 700px; margin: 30px auto; }
        .card { background-color: #1e1e1e; padding: 20px; border-radius: 8px; border: 1px solid #ff6600; margin-bottom: 20px; }
        h3 { color: #ff6600; margin-top: 0; border-bottom: 1px solid #ff6600; padding-bottom: 5px; }
        .input-group { margin-bottom: 15px; }
        .input-group textarea { width: 100%; padding: 12px; background-color: #2a2a2a; border: 1px solid #444; border-radius: 5px; color: #ffffff; box-sizing: border-box; resize: vertical; }
        .file-input { background: #2a2a2a; padding: 10px; border-radius: 5px; width: 100%; box-sizing: border-box; color: #aaa; cursor: pointer; }
        .btn { background-color: #ff6600; color: #121212; border: none; padding: 10px 20px; border-radius: 5px; font-size: 16px; cursor: pointer; font-weight: bold; display: block; margin-left: auto; }
        .btn:hover { background-color: #ff8533; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; text-align: center; font-weight: bold; }
        .success { background-color: #1e4620; color: #81c784; }
        .error { background-color: #4e1c1c; color: #e57373; }
        
        /* Post Block styling */
        .post-card { background-color: #1e1e1e; padding: 20px; border-radius: 8px; border: 1px solid #333; margin-bottom: 25px; border-left: 5px solid #ff6600; }
        .post-header { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 13px; color: #aaa; border-bottom: 1px dashed #444; padding-bottom: 5px; }
        .post-user { color: #ff8533; font-weight: bold; }
        .post-content { font-size: 15px; line-height: 1.5; color: #ffffff; margin-bottom: 15px; white-wrap: pre-wrap; }
        .post-media { margin-top: 12px; border-radius: 5px; overflow: hidden; background: #0a0a0a; display: flex; justify-content: center; }
        .post-media img, .post-media video { width: 100%; max-height: 450px; object-fit: contain; }
        
        /* Interactive Buttons */
        .post-actions { display: flex; gap: 15px; margin-top: 15px; border-top: 1px solid #333; padding-top: 10px; padding-bottom: 10px; }
        .action-btn { text-decoration: none; color: #aaa; font-size: 14px; font-weight: bold; display: flex; align-items: center; gap: 5px; cursor: pointer; }
        .action-btn:hover, .liked { color: #ff6600; }
        .msg-btn { color: #00bfff; } .msg-btn:hover { color: #33ccff; }
        .del-btn { color: #ff4444; margin-left: auto; } .del-btn:hover { color: #ff6666; }
        
        /* Comments Layout */
        .comment-section { background-color: #161616; padding: 15px; border-radius: 6px; margin-top: 10px; border-top: 1px solid #222; }
        .comment-box { display: flex; gap: 10px; margin-bottom: 15px; }
        .comment-box input[type="text"] { flex: 1; padding: 8px 12px; background-color: #2a2a2a; border: 1px solid #444; border-radius: 4px; color: #fff; box-sizing: border-box; }
        .comment-sub-btn { background-color: #ff6600; color: #121212; border: none; padding: 8px 15px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 13px; }
        .comment-sub-btn:hover { background-color: #ff8533; }
        
        .single-comment { background-color: #222; padding: 10px; border-radius: 5px; margin-bottom: 8px; font-size: 13.5px; border-left: 3px solid #ff8533; }
        .comment-author { color: #ff8533; font-weight: bold; margin-bottom: 3px; font-size: 12px; }
        .comment-text { color: #ddd; line-height: 1.4; }
    </style>
</head>
<body>

<div class="navbar">
    <h2><a href="dashboard.php">🚀 UniConnect</a></h2>
    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

<div class="container">
    <div class="card">
        <h3>Create a Campus Post</h3>
        <?php if (!empty($message)): ?>
            <div class="alert <?php echo $message_type; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="campus_feed.php" method="POST" enctype="multipart/form-data">
            <div class="input-group">
                <textarea name="post_content" rows="3" placeholder="What's happening on campus? Share text, photos or videos..." required></textarea>
            </div>
            <div class="input-group">
                <label style="color:#ff8533; font-size:13px; font-weight:bold; display:block; margin-bottom:5px;">Attach Image / Video</label>
                <input type="file" name="media_file" class="file-input" accept="image/*,video/*">
            </div>
            <button type="submit" name="create_post" class="btn">Publish Post 📢</button>
        </form>
    </div>
    
    <h2 style="color: #ff8533; font-size: 20px;">📌 Recent Campus Updates</h2>
    
    <?php
    $feed_sql = "SELECT p.*, u.full_name, u.department 
                 FROM posts p 
                 JOIN users u ON p.user_id = u.student_id 
                 ORDER BY p.post_id DESC";
    $feed_result = $conn->query($feed_sql);

    if ($feed_result && $feed_result->num_rows > 0) {
        while($post = $feed_result->fetch_assoc()) {
            $p_id = $post['post_id'];
            $post_author_id = $post['user_id'];
            
            // Like Count Engine
            $like_count_res = $conn->query("SELECT COUNT(*) AS total_likes FROM post_likes WHERE post_id = '$p_id'");
            $like_count_data = $like_count_res->fetch_assoc();
            $total_likes = $like_count_data['total_likes'];
            
            // Check Like State
            $user_liked_res = $conn->query("SELECT * FROM post_likes WHERE post_id = '$p_id' AND user_id = '$user_id'");
            $is_liked = ($user_liked_res && $user_liked_res->num_rows > 0);

            echo "<div class='post-card'>";
            echo "<div class='post-header'>";
            echo "<span class='post-user'>👤 " . $post['full_name'] . " (" . $post['department'] . ")</span>";
            echo "<span>" . $post['created_at'] . "</span>";
            echo "</div>";
            
            echo "<div class='post-content'>" . nl2br(htmlspecialchars($post['content'])) . "</div>";
            
            // Render Attachment Section Safely
            if (!empty($post['media_path']) && file_exists($post['media_path'])) {
                $ext = strtolower(pathinfo($post['media_path'], PATHINFO_EXTENSION));
                echo "<div class='post-media'>";
                if (in_array($ext, array('mp4', 'avi', 'mov', 'mkv'))) {
                    echo "<video controls><source src='" . $post['media_path'] . "' type='video/$ext'></video>";
                } else {
                    echo "<img src='" . $post['media_path'] . "' alt='Post Media'>";
                }
                echo "</div>";
            }
            
            // Bottom Action buttons
            echo "<div class='post-actions'>";
            $like_class = $is_liked ? "action-btn liked" : "action-btn";
            $like_icon = $is_liked ? "❤️" : "🤍";
            echo "<a href='campus_feed.php?action=toggle_like&post_id=$p_id' class='$like_class'>$like_icon Like ($total_likes)</a>";
            
            if ($post_author_id != $user_id) {
                echo "<a href='messaging.php' class='action-btn msg-btn'>💬 Message Author</a>";
            }
            
            // Self Deletion Button
            if ($post_author_id == $user_id) {
                echo "<a href='campus_feed.php?action=delete_post&post_id=$p_id' class='action-btn del-btn' onclick='return confirm(\"Are you sure you want to delete this post?\")'>🗑️ Delete</a>";
            }
            echo "</div>";
            
            // Comment Sub-system
            echo "<div class='comment-section'>";
            echo "<form action='campus_feed.php' method='POST' class='comment-box'>";
            echo "<input type='hidden' name='post_id' value='$p_id'>";
            echo "<input type='text' name='comment_text' placeholder='Write a comment...' required>";
            echo "<button type='submit' name='submit_comment' class='comment-sub-btn'>Comment</button>";
            echo "</form>";
            
            $comments_sql = "SELECT c.*, u.full_name FROM post_comments c 
                             JOIN users u ON c.user_id = u.student_id 
                             WHERE c.post_id = '$p_id' 
                             ORDER BY c.comment_id ASC";
            $comments_result = $conn->query($comments_sql);
            
            if ($comments_result && $comments_result->num_rows > 0) {
                while($comment = $comments_result->fetch_assoc()) {
                    echo "<div class='single-comment'>";
                    echo "<div class='comment-author'>👤 " . $comment['full_name'] . "</div>";
                    echo "<div class='comment-text'>" . htmlspecialchars($comment['comment_text']) . "</div>";
                    echo "</div>";
                }
            }
            echo "</div>"; // End Comments
            echo "</div>"; // End Post
        }
    } else {
        echo "<p style='color: #888; text-align:center;'>The campus feed is quiet today.</p>";
    }
    ?>
</div>

</body>
</html>
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- HANDLE GROUP CREATION ---
if (isset($_POST['create_group_btn'])) {
    $g_name = mysqli_real_escape_string($conn, trim($_POST['group_name']));
    if (!empty($g_name)) {
        $conn->query("INSERT INTO chat_groups (group_name, created_by, created_at) VALUES ('$g_name', '$user_id', NOW())");
        $new_group_id = $conn->insert_id;
        
        // TABLE NAME FIXED: group_members
        $conn->query("INSERT INTO group_members (group_id, student_id, joined_at) VALUES ('$new_group_id', '$user_id', NOW())");
        
        header("Location: messaging.php?group_id=" . $new_group_id);
        exit();
    }
}

// --- HANDLE GROUP JOINING ---
if (isset($_POST['join_group_btn'])) {
    $g_id = intval($_POST['join_group_id']);
    // TABLE NAME FIXED: group_members
    $check = $conn->query("SELECT * FROM group_members WHERE group_id = '$g_id' AND student_id = '$user_id'");
    if ($check->num_rows == 0) {
        $conn->query("INSERT INTO group_members (group_id, student_id, joined_at) VALUES ('$g_id', '$user_id', NOW())");
    }
    header("Location: messaging.php?group_id=" . $g_id);
    exit();
}

// --- HANDLE PERMANENT GROUP DELETION (creator only, from Discover Channels) ---
if (isset($_POST['permanent_delete_group_btn'])) {
    $g_id = intval($_POST['group_id']);
    $owner_check = $conn->query("SELECT created_by FROM chat_groups WHERE group_id = '$g_id'");
    $owner_row = $owner_check ? $owner_check->fetch_assoc() : null;
    if ($owner_row && $owner_row['created_by'] == $user_id) {
        // Fully remove the group along with its members and messages
        $conn->query("DELETE FROM group_messages WHERE group_id = '$g_id'");
        $conn->query("DELETE FROM group_members WHERE group_id = '$g_id'");
        $conn->query("DELETE FROM chat_groups WHERE group_id = '$g_id'");
    }
    header("Location: messaging.php");
    exit();
}

// --- HANDLE GROUP DELETION (admin only - removes group from admin's side, others keep it) ---
if (isset($_POST['delete_group_btn'])) {
    $g_id = intval($_POST['group_id']);
    $owner_check = $conn->query("SELECT created_by FROM chat_groups WHERE group_id = '$g_id'");
    $owner_row = $owner_check ? $owner_check->fetch_assoc() : null;
    if ($owner_row && $owner_row['created_by'] == $user_id) {
        // Only remove the admin's own membership; the group, its other members,
        // and its messages remain intact for everyone else.
        $conn->query("DELETE FROM group_members WHERE group_id = '$g_id' AND student_id = '$user_id'");
    }
    header("Location: messaging.php");
    exit();
}

// --- HANDLE LEAVE GROUP (any member, including admin) ---
if (isset($_POST['leave_group_btn'])) {
    $g_id = intval($_POST['group_id']);
    $conn->query("DELETE FROM group_members WHERE group_id = '$g_id' AND student_id = '$user_id'");
    header("Location: messaging.php");
    exit();
}

// --- HANDLE ADD MEMBER TO GROUP (creator only) ---
if (isset($_POST['add_member_btn'])) {
    $g_id = intval($_POST['group_id']);
    $new_member_id = mysqli_real_escape_string($conn, trim($_POST['member_id']));

    // Only the group creator may add members
    $owner_check = $conn->query("SELECT created_by FROM chat_groups WHERE group_id = '$g_id'");
    $owner_row = $owner_check ? $owner_check->fetch_assoc() : null;
    if ($owner_row && $owner_row['created_by'] == $user_id) {
        // Make sure the target user actually exists
        $user_check = $conn->query("SELECT student_id FROM users WHERE student_id = '$new_member_id'");
        if ($user_check && $user_check->num_rows > 0) {
            // Avoid duplicate membership
            $member_check = $conn->query("SELECT * FROM group_members WHERE group_id = '$g_id' AND student_id = '$new_member_id'");
            if ($member_check->num_rows == 0) {
                $conn->query("INSERT INTO group_members (group_id, student_id, joined_at) VALUES ('$g_id', '$new_member_id', NOW())");
            }
        }
    }
    header("Location: messaging.php?group_id=" . $g_id);
    exit();
}

// --- HANDLE MEMBER SEARCH (for adding to a group) ---
$member_search_query = ""; $member_search_results = [];
if (isset($_POST['member_search_btn'])) {
    $member_search_query = mysqli_real_escape_string($conn, trim($_POST['member_search_text']));
    if (!empty($member_search_query)) {
        $member_search_results = $conn->query("SELECT student_id, full_name, department FROM users WHERE (full_name LIKE '%$member_search_query%' OR student_id LIKE '%$member_search_query%') AND student_id != '$user_id' LIMIT 5");
    }
}

// --- TARGET ROUTING ---
$target_user = isset($_GET['target_user']) ? mysqli_real_escape_string($conn, $_GET['target_user']) : "";
$target_group = isset($_GET['group_id']) ? intval($_GET['group_id']) : 0;
$receiver_name = "";
$is_group_mode = !empty($target_group);

$is_group_creator = false;
$group_members_list = null;
if ($is_group_mode) {
    $g_res = $conn->query("SELECT group_name, created_by FROM chat_groups WHERE group_id = '$target_group'");
    if ($g_res && $row = $g_res->fetch_assoc()) { 
        $receiver_name = "👥 " . $row['group_name']; 
        $is_group_creator = ($row['created_by'] == $user_id);
    }
    $group_members_list = $conn->query("SELECT u.student_id, u.full_name, u.department FROM group_members gm JOIN users u ON gm.student_id = u.student_id WHERE gm.group_id = '$target_group' ORDER BY u.full_name ASC");
} elseif (!empty($target_user)) {
    $u_res = $conn->query("SELECT full_name FROM users WHERE student_id = '$target_user'");
    if ($u_res && $row = $u_res->fetch_assoc()) { 
        $receiver_name = "👤 " . $row['full_name']; 
    }
}

// --- FILE UPLOAD LOGIC ---
function uploadChatFile() {
    if (isset($_FILES['chat_file']) && $_FILES['chat_file']['error'] == 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
        $filename = time() . "_" . basename($_FILES["chat_file"]["name"]);
        $target_file = $target_dir . $filename;
        $file_extension = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (move_uploaded_file($_FILES["chat_file"]["tmp_name"], $target_file)) {
            return ['path' => $target_file, 'type' => $file_extension];
        }
    }
    return ['path' => null, 'type' => null];
}

// --- SEND MESSAGE ---
if (isset($_POST['send_message'])) {
    $message_text = mysqli_real_escape_string($conn, trim($_POST['message_text']));
    $file_data = uploadChatFile();
    $f_path = $file_data['path'];
    $f_type = $file_data['type'];

    if (!empty($message_text) || !empty($f_path)) {
        if ($is_group_mode) {
            $conn->query("INSERT INTO group_messages (group_id, sender_id, message_text, file_path, file_type, sent_at) 
                          VALUES ('$target_group', '$user_id', '$message_text', '$f_path', '$f_type', NOW())");
            header("Location: messaging.php?group_id=" . $target_group);
        } else {
            $conn->query("INSERT INTO messages (sender_id, receiver_id, message_text, file_path, file_type, sent_at) 
                          VALUES ('$user_id', '$target_user', '$message_text', '$f_path', '$f_type', NOW())");
            header("Location: messaging.php?target_user=" . $target_user);
        }
        exit();
    }
}

// --- SIDEBAR DATA FETCHING ---
$search_query = ""; $search_results = [];
if (isset($_POST['search_btn'])) {
    $search_query = mysqli_real_escape_string($conn, trim($_POST['search_text']));
    if (!empty($search_query)) {
        $search_results = $conn->query("SELECT student_id, full_name, department FROM users WHERE (full_name LIKE '%$search_query%' OR student_id LIKE '%$search_query%') AND student_id != '$user_id' LIMIT 5");
    }
}

// 1. Fetch Recent Direct Messages
$recent_dms = $conn->query("SELECT DISTINCT CASE WHEN sender_id = '$user_id' THEN receiver_id ELSE sender_id END AS partner_id, u.full_name FROM messages m JOIN users u ON u.student_id = (CASE WHEN m.sender_id = '$user_id' THEN m.receiver_id ELSE m.sender_id END) WHERE m.sender_id = '$user_id' OR m.receiver_id = '$user_id' ORDER BY m.id DESC");

// 2. FIXED QUERY: Explicit matching with your group_members table and student_id column
$joined_groups = $conn->query("SELECT cg.* FROM chat_groups cg INNER JOIN group_members gm ON cg.group_id = gm.group_id WHERE gm.student_id = '$user_id'");

// 3. Discover Channels
$all_groups = $conn->query("SELECT * FROM chat_groups ORDER BY group_id DESC LIMIT 10");

// --- CHAT STREAM BUFFERS ---
$chat_history = [];
if ($is_group_mode) {
    $chat_history = $conn->query("SELECT gm.*, u.full_name FROM group_messages gm JOIN users u ON gm.sender_id = u.student_id WHERE gm.group_id = '$target_group' ORDER BY gm.sent_at ASC");
} elseif (!empty($target_user)) {
    $chat_history = $conn->query("SELECT * FROM messages WHERE (sender_id = '$user_id' AND receiver_id = '$target_user') OR (sender_id = '$target_user' AND receiver_id = '$user_id') ORDER BY sent_at ASC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UniConnect - Hub</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #121212; margin: 0; padding: 20px; color: #ffffff; }
        .navbar { background-color: #1e1e1e; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #ff6600; border-radius: 5px; }
        .navbar h2 a { color: #ff6600; text-decoration: none; }
        .back-btn { background-color: #ff6600; color: #121212; padding: 8px 15px; text-decoration: none; font-weight: bold; border-radius: 4px; }
        
        .layout { display: grid; grid-template-columns: 340px 1fr; gap: 20px; max-width: 1300px; margin: 20px auto; height: 650px; background-color: #1e1e1e; border: 1px solid #333; border-radius: 8px; overflow: hidden; }
        .sidebar { background-color: #1a1a1a; border-right: 1px solid #2d2d2d; display: flex; flex-direction: column; padding: 15px; overflow-y: auto; }
        
        .search-form { display: flex; gap: 5px; margin-bottom: 15px; }
        .input-text { flex: 1; padding: 8px; background-color: #121212; border: 1px solid #444; color: #fff; border-radius: 4px; }
        .btn-orange { background-color: #ff6600; color: #121212; border: none; padding: 8px 12px; font-weight: bold; border-radius: 4px; cursor: pointer; }
        
        .section-title { font-size: 11px; font-weight: bold; text-transform: uppercase; color: #ff6600; margin: 15px 0 8px 0; letter-spacing: 1px; display: flex; justify-content: space-between; align-items: center; }
        .item-link { display: block; background-color: #242424; padding: 10px; border-radius: 5px; text-decoration: none; color: #fff; margin-bottom: 6px; font-size: 13px; }
        .item-link:hover, .item-link.active { background-color: #333; border-left: 3px solid #ff6600; }
        
        .chat-area { display: flex; flex-direction: column; background-color: #151515; height: 100%; }
        .chat-header { background-color: #1e1e1e; padding: 15px; border-bottom: 1px solid #2d2d2d; }
        .chat-messages { flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 12px; }
        
        .bubble { max-width: 65%; padding: 10px 14px; border-radius: 12px; font-size: 14px; line-height: 1.4; word-wrap: break-word; }
        .mine { background-color: #ff6600; color: #121212; align-self: flex-end; border-bottom-right-radius: 2px; }
        .theirs { background-color: #2a2a2a; color: #fff; align-self: flex-start; border-bottom-left-radius: 2px; }
        .sender-name { font-size: 11px; color: #ff8533; font-weight: bold; display: block; margin-bottom: 3px; }
        .time { display: block; font-size: 9px; margin-top: 4px; opacity: 0.7; text-align: right; }
        
        .media-container { margin-top: 5px; }
        .media-img { max-width: 100%; max-height: 200px; border-radius: 6px; margin-top: 5px; }
        .media-doc { display: inline-flex; align-items: center; gap: 6px; background-color: rgba(0,0,0,0.2); padding: 8px; border-radius: 4px; color: #00bfff; text-decoration: none; font-size: 12px; }

        .chat-footer { padding: 15px; background-color: #1e1e1e; border-top: 1px solid #2d2d2d; }
        .footer-form { display: flex; gap: 10px; align-items: center; }
        
        .file-label { background-color: #333; padding: 10px; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .file-label:hover { background-color: #444; }
        #chat_file { display: none; }
        
        .join-btn { float: right; background-color: #00bfff; color: #121212; padding: 2px 6px; border: none; font-size: 11px; border-radius: 3px; cursor: pointer; font-weight: bold;}
    </style>
</head>
<body>

<div class="navbar">
    <h2><a href="messaging.php">🚀 UniConnect Messenger</a></h2>
    <a href="course_connect.php" class="back-btn">← Connect Peers</a>
</div>

<div class="layout">
    <div class="sidebar">
        <form action="messaging.php" method="POST" class="search-form">
            <input type="text" name="search_text" class="input-text" placeholder="Search profiles..." value="<?php echo htmlspecialchars($search_query); ?>">
            <button type="submit" name="search_btn" class="btn-orange">🔍</button>
        </form>

        <?php if (!empty($search_results)): ?>
            <div class="section-title">Search Results</div>
            <?php while($r = $search_results->fetch_assoc()): ?>
                <a href="messaging.php?target_user=<?php echo $r['student_id']; ?>" class="item-link">👤 <?php echo htmlspecialchars($r['full_name']); ?></a>
            <?php endwhile; ?>
        <?php endif; ?>

        <div class="section-title">
            <span>Groups System</span>
            <button onclick="document.getElementById('groupModal').style.display='block'" class="btn-orange" style="padding:2px 6px; font-size:11px;">+ New</button>
        </div>
        
        <?php if($joined_groups && $joined_groups->num_rows > 0): ?>
            <?php while($g = $joined_groups->fetch_assoc()): ?>
                <div style="display:flex; align-items:center; gap:5px; margin-bottom:6px;">
                    <a href="messaging.php?group_id=<?php echo $g['group_id']; ?>" class="item-link <?php echo ($target_group == $g['group_id'])?'active':''; ?>" style="margin-bottom:0; flex:1;">👥 <?php echo htmlspecialchars($g['group_name']); ?></a>
                    <?php if ($g['created_by'] == $user_id): ?>
                        <form action="messaging.php" method="POST" style="margin:0;" onsubmit="return confirm('Remove this group from your list? Other members will keep it.');">
                            <input type="hidden" name="group_id" value="<?php echo $g['group_id']; ?>">
                            <button type="submit" name="delete_group_btn" class="join-btn" style="background-color:#cc3333; float:none;">Delete</button>
                        </form>
                    <?php else: ?>
                        <form action="messaging.php" method="POST" style="margin:0;" onsubmit="return confirm('Leave this group?');">
                            <input type="hidden" name="group_id" value="<?php echo $g['group_id']; ?>">
                            <button type="submit" name="leave_group_btn" class="join-btn" style="background-color:#555; float:none;">Leave</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>

        <div class="section-title">Discover Channels</div>
        <?php if($all_groups && $all_groups->num_rows > 0): ?>
            <?php while($ag = $all_groups->fetch_assoc()): ?>
                <div class="item-link" style="display:flex; justify-content:space-between; align-items:center;">
                    <span>📢 <?php echo htmlspecialchars($ag['group_name']); ?></span>
                    <?php if ($ag['created_by'] == $user_id): ?>
                        <form action="messaging.php" method="POST" style="margin:0;" onsubmit="return confirm('Permanently delete this group and all its messages? This cannot be undone.');">
                            <input type="hidden" name="group_id" value="<?php echo $ag['group_id']; ?>">
                            <button type="submit" name="permanent_delete_group_btn" class="join-btn" style="background-color:#cc3333;">Delete</button>
                        </form>
                    <?php else: ?>
                        <form action="messaging.php" method="POST" style="margin:0;">
                            <input type="hidden" name="join_group_id" value="<?php echo $ag['group_id']; ?>">
                            <button type="submit" name="join_group_btn" class="join-btn">Join</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>

        <div class="section-title">Direct Messages</div>
        <?php if($recent_dms && $recent_dms->num_rows > 0): ?>
            <?php while($dm = $recent_dms->fetch_assoc()): ?>
                <a href="messaging.php?target_user=<?php echo $dm['partner_id']; ?>" class="item-link <?php echo ($target_user == $dm['partner_id'])?'active':''; ?>">💬 <?php echo htmlspecialchars($dm['full_name']); ?></a>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

    <div class="chat-area">
        <?php if (!empty($target_user) || !empty($target_group)): ?>
            <div class="chat-header" style="display:flex; justify-content:space-between; align-items:center;">
                <h3 style="margin:0; color:#ff6600;"><?php echo htmlspecialchars($receiver_name); ?></h3>
                <?php if ($is_group_mode): ?>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <button onclick="toggleMembers()" class="btn-orange" style="background:#333; color:#fff; padding:6px 12px; font-size:12px;">👥 Members (<?php echo $group_members_list ? $group_members_list->num_rows : 0; ?>)</button>
                        <?php if ($is_group_creator): ?>
                            <button onclick="document.getElementById('addMemberModal').style.display='block'" class="btn-orange" style="padding:6px 12px; font-size:12px;">+ Add Member</button>
                        <?php endif; ?>
                        <form action="messaging.php" method="POST" style="margin:0;" onsubmit="return confirm('Leave this group?');">
                            <input type="hidden" name="group_id" value="<?php echo $target_group; ?>">
                            <button type="submit" name="leave_group_btn" class="btn-orange" style="background-color:#555; color:#fff; padding:6px 12px; font-size:12px;">🚪 Leave</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($is_group_mode && $group_members_list && $group_members_list->num_rows > 0): ?>
            <div id="membersPanel" style="display:none; background-color:#1e1e1e; border-bottom:1px solid #2d2d2d; padding:12px 15px;">
                <div style="font-size:11px; font-weight:bold; text-transform:uppercase; color:#ff6600; margin-bottom:8px; letter-spacing:1px;">Group Members</div>
                <div style="display:flex; flex-wrap:wrap; gap:8px;">
                    <?php while($mem = $group_members_list->fetch_assoc()): ?>
                        <div style="background-color:#242424; padding:6px 10px; border-radius:4px; font-size:12px;">
                            👤 <?php echo htmlspecialchars($mem['full_name']); ?>
                            <span style="color:#888;">(<?php echo htmlspecialchars($mem['student_id']); ?>)</span>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="chat-messages" id="scroller">
                <?php if ($chat_history && (!is_array($chat_history) && $chat_history->num_rows > 0)): ?>
                    <?php while($m = $chat_history->fetch_assoc()): 
                        $is_me = ($m['sender_id'] == $user_id);
                        $has_file = !empty($m['file_path']);
                        $ext = isset($m['file_type']) ? $m['file_type'] : '';
                    ?>
                        <div class="bubble <?php echo $is_me ? 'mine' : 'theirs'; ?>">
                            <?php if($is_group_mode && !$is_me): ?>
                                <span class="sender-name">@<?php echo htmlspecialchars($m['full_name']); ?></span>
                            <?php endif; ?>
                            
                            <?php echo htmlspecialchars(isset($m['message_text']) ? $m['message_text'] : ''); ?>

                            <?php if ($has_file): ?>
                                <div class="media-container">
                                    <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                        <a href="<?php echo $m['file_path']; ?>" target="_blank">
                                            <img src="<?php echo $m['file_path']; ?>" class="media-img" alt="shared-pic">
                                        </a>
                                    <?php elseif (in_array($ext, ['mp4', 'webm'])): ?>
                                        <video controls class="media-img">
                                            <source src="<?php echo $m['file_path']; ?>" type="video/<?php echo $ext; ?>">
                                        </video>
                                    <?php else: ?>
                                        <a href="<?php echo $m['file_path']; ?>" class="media-doc" download>
                                            📄 Download Attachment (.<?php echo $ext; ?>)
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <span class="time"><?php echo date('h:i A', strtotime($m['sent_at'])); ?></span>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="text-align:center; color:#555; margin-top:200px; font-style:italic;">Ready to connect. Type a message down below!</p>
                <?php endif; ?>
            </div>

            <div class="chat-footer">
                <form action="" method="POST" enctype="multipart/form-data" class="footer-form">
                    <label for="chat_file" class="file-label">📎</label>
                    <input type="file" name="chat_file" id="chat_file" onchange="fileSelectedNotify(this)">
                    
                    <input type="text" name="message_text" class="input-text" id="msg_box" placeholder="Type a message..." autocomplete="off" autofocus>
                    <button type="submit" name="send_message" class="btn-orange">Send 🚀</button>
                </form>
            </div>
        <?php else: ?>
            <div style="margin:auto; text-align:center; color:#444;">
                <span style="font-size:60px;">🚀</span>
                <h2>UniConnect Peer Engine</h2>
                <p>Select any ongoing conversation thread or global channels to broadcast messages.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div id="groupModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:999;">
    <div style="background:#1e1e1e; max-width:400px; margin:150px auto; padding:25px; border-radius:6px; border:1px solid #ff6600;">
        <h3 style="color:#ff6600; margin-top:0;">Create Chat Group</h3>
        <form action="messaging.php" method="POST">
            <input type="text" name="group_name" class="input-text" style="width:100%; box-sizing:border-box; margin-bottom:15px;" placeholder="e.g., CSE Project Group" required>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="document.getElementById('groupModal').style.display='none'" class="btn-orange" style="background:#444; color:#fff;">Cancel</button>
                <button type="submit" name="create_group_btn" class="btn-orange">Create Group</button>
            </div>
        </form>
    </div>
</div>

<?php if ($is_group_mode && $is_group_creator): ?>
<div id="addMemberModal" style="display:<?php echo (isset($_POST['member_search_btn']) ? 'block' : 'none'); ?>; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:999;">
    <div style="background:#1e1e1e; max-width:400px; margin:120px auto; padding:25px; border-radius:6px; border:1px solid #ff6600;">
        <h3 style="color:#ff6600; margin-top:0;">Add Member to Group</h3>
        <form action="messaging.php?group_id=<?php echo $target_group; ?>" method="POST" class="search-form">
            <input type="text" name="member_search_text" class="input-text" placeholder="Search by name or student ID..." value="<?php echo htmlspecialchars($member_search_query); ?>">
            <button type="submit" name="member_search_btn" class="btn-orange">🔍</button>
        </form>

        <?php if (!empty($member_search_results)): ?>
            <?php if ($member_search_results->num_rows > 0): ?>
                <?php while($mr = $member_search_results->fetch_assoc()): ?>
                    <div class="item-link" style="display:flex; justify-content:space-between; align-items:center;">
                        <span>👤 <?php echo htmlspecialchars($mr['full_name']); ?> (<?php echo htmlspecialchars($mr['student_id']); ?>)</span>
                        <form action="messaging.php?group_id=<?php echo $target_group; ?>" method="POST" style="margin:0;">
                            <input type="hidden" name="group_id" value="<?php echo $target_group; ?>">
                            <input type="hidden" name="member_id" value="<?php echo htmlspecialchars($mr['student_id']); ?>">
                            <button type="submit" name="add_member_btn" class="join-btn">Add</button>
                        </form>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="color:#888; font-size:13px; margin-top:10px;">No matching students found.</p>
            <?php endif; ?>
        <?php endif; ?>

        <div style="display:flex; justify-content:flex-end; margin-top:15px;">
            <button type="button" onclick="document.getElementById('addMemberModal').style.display='none'" class="btn-orange" style="background:#444; color:#fff;">Close</button>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
    var s = document.getElementById("scroller");
    if(s) { s.scrollTop = s.scrollHeight; }

    function fileSelectedNotify(input) {
        if(input.files && input.files[0]) {
            document.getElementById("msg_box").placeholder = "📁 Attached: " + input.files[0].name;
        }
    }

    function toggleMembers() {
        var panel = document.getElementById("membersPanel");
        if (panel) {
            panel.style.display = (panel.style.display === "none" || panel.style.display === "") ? "block" : "none";
        }
    }
</script>
</body>
</html>
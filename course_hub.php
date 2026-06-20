<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php'; 

// ১. সিকিউরিটি চেক: ইউজার লগইন না থাকলে লগইন পেজে পাঠিয়ে দেবে
// 🎯 ফিক্স: পুরো সিস্টেম 'user_id' সেশন ভ্যারিয়েবল ব্যবহার করে (login.php দ্রষ্টব্য),
// কিন্তু আগে এখানে ভুলভাবে 'student_id' চেক করা হচ্ছিল, যার কারণে সবসময় login.php এ রিডাইরেক্ট হতো।
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// ইউজারের নাম ও ইমেইল ডাটাবেজ থেকে নিয়ে আসা (users টেবিল)
$student_name = "Student (" . $student_id . ")";
$student_email = '';

$user_info_q = $conn->query("SELECT full_name, email FROM users WHERE student_id = '$student_id' LIMIT 1");
if ($user_info_q && $user_info_q->num_rows > 0) {
    $user_info = $user_info_q->fetch_assoc();
    $student_name = $user_info['full_name'];
    $student_email = $user_info['email'];
}

// ইউআরএল (URL) থেকে প্যারামিটার নেওয়া
$current_course = isset($_GET['code']) ? trim(mysqli_real_escape_string($conn, $_GET['code'])) : '';
$current_semester = isset($_GET['semester']) ? trim(mysqli_real_escape_string($conn, $_GET['semester'])) : '';
$current_section = isset($_GET['section']) ? trim(mysqli_real_escape_string($conn, $_GET['section'])) : '';

$current_section = str_replace('+', '', $current_section);
$current_section = trim($current_section);

if (empty($current_course) || empty($current_semester) || empty($current_section)) {
    header("Location: course_connect.php");
    exit();
}

// 🎯 অটো-ব্যাকফিল: যারা এই হাবে চ্যাট মেসেজ পাঠিয়েছে কিন্তু course_connections-এ
// (Filter & Connect এর মাধ্যমে) এই কোর্স/সেমিস্টার/সেকশনে যুক্ত নয়, তাদের
// স্বয়ংক্রিয়ভাবে মেম্বার লিস্টে যুক্ত করে দেওয়া হচ্ছে।
$backfill_sql = "INSERT INTO course_connections (student_id, semester, course_code, section, connected_at)
                  SELECT DISTINCT hm.student_id, '$current_semester', '$current_course', '$current_section', NOW()
                  FROM hub_messages hm
                  WHERE hm.course_code = '$current_course'
                    AND hm.semester = '$current_semester'
                    AND hm.section = '$current_section'
                    AND hm.student_id NOT IN (
                        SELECT cc.student_id FROM course_connections cc
                        WHERE cc.course_code = '$current_course'
                          AND TRIM(cc.semester) = TRIM('$current_semester')
                          AND UPPER(TRIM(cc.section)) = UPPER('$current_section')
                    )";
$conn->query($backfill_sql);

// বর্তমান ইউজার যেন এই হাবে আসার সাথে সাথেই (এখনো connect না করলেও) মেম্বার লিস্টে আসে
$ensure_self = "SELECT id FROM course_connections 
                 WHERE student_id = '$student_id' 
                   AND course_code = '$current_course' 
                   AND TRIM(semester) = TRIM('$current_semester') 
                   AND UPPER(TRIM(section)) = UPPER('$current_section') 
                 LIMIT 1";
$ensure_result = $conn->query($ensure_self);
if ($ensure_result && $ensure_result->num_rows == 0) {
    $conn->query("INSERT INTO course_connections (student_id, semester, course_code, section, connected_at) 
                   VALUES ('$student_id', '$current_semester', '$current_course', '$current_section', NOW())");
}

// 🎯 ২. চ্যাট মেসেজ পাঠানোর ব্যাকএন্ড হ্যান্ডলার (Send বাটন ফিক্স)
if (isset($_POST['send_message'])) {
    $msg = trim(mysqli_real_escape_string($conn, $_POST['message']));
    if (!empty($msg)) {
        $insert_msg = "INSERT INTO hub_messages (course_code, semester, section, student_id, message) 
                       VALUES ('$current_course', '$current_semester', '$current_section', '$student_id', '$msg')";
        $conn->query($insert_msg);
        
        // পেজ রিফ্রেশ এড়াতে রিডাইরেক্ট
        header("Location: course_hub.php?code=".$current_course."&semester=".$current_semester."&section=".$current_section);
        exit();
    }
}

// 🎯 ৩. গ্রুপ ইমেইল (Broadcast Mail) হ্যান্ডলার - সবাইকে একসাথে মেইল করা
$broadcast_status = '';
$broadcast_type = '';

if (isset($_POST['send_broadcast'])) {
    $subject = trim($_POST['broadcast_subject']);
    $body = trim($_POST['broadcast_body']);

    if (!empty($subject) && !empty($body)) {

        // এই কোর্স/সেমিস্টার/সেকশনের সব মেম্বারের ইমেইল সংগ্রহ করা
        $course_code_esc = mysqli_real_escape_string($conn, $current_course);
        $semester_esc = mysqli_real_escape_string($conn, $current_semester);
        $section_esc = mysqli_real_escape_string($conn, $current_section);

        $email_query = "SELECT DISTINCT u.email, u.full_name 
                         FROM course_connections cc 
                         JOIN users u ON cc.student_id = u.student_id 
                         WHERE cc.course_code = '$course_code_esc' 
                           AND cc.semester = '$semester_esc' 
                           AND cc.section = '$section_esc'
                           AND u.email IS NOT NULL AND u.email != ''";
        $email_result = $conn->query($email_query);

        $recipients = [];
        if ($email_result && $email_result->num_rows > 0) {
            while ($r = $email_result->fetch_assoc()) {
                $recipients[] = $r['email'];
            }
        }

        if (!empty($recipients)) {
            $full_subject = "[UniConnect Hub - $current_course Sec $current_section] $subject";
            $full_body = "Message from: $student_name ($student_id)\n\n" . $body . "\n\n---\nSent via UniConnect Course Hub.";

            // হেডার: From এবং Reply-To পাঠানো ইউজারের ইমেইল দিয়ে সেট করা হলো
            $headers = "From: $student_name <" . ($student_email ?: 'noreply@uniconnect.local') . ">\r\n";
            $headers .= "Reply-To: " . ($student_email ?: 'noreply@uniconnect.local') . "\r\n";
            $headers .= "X-Mailer: PHP/" . phpversion();

            $sent_count = 0;
            foreach ($recipients as $to_email) {
                if (@mail($to_email, $full_subject, $full_body, $headers)) {
                    $sent_count++;
                }
            }

            $broadcast_status = "Email queued/sent to $sent_count out of " . count($recipients) . " section member(s).";
            $broadcast_type = 'success';

            // ⚠️ Note: PHP mail() requires a configured SMTP/Sendmail server (e.g., XAMPP's sendmail.ini)
            // to actually deliver real emails. On localhost this often won't send unless configured.
        } else {
            $broadcast_status = "No member emails found for this section.";
            $broadcast_type = 'error';
        }

    } else {
        $broadcast_status = "Please fill in both Subject and Message.";
        $broadcast_type = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniConnect - <?php echo htmlspecialchars($current_course); ?> Hub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #0f172a; color: #cbd5e1; margin: 0; padding: 40px; }
        .header-bar { display: flex; justify-content: space-between; align-items: center; background: #1e293b; padding: 20px 30px; border-radius: 8px; border-left: 5px solid #ff6600; margin-bottom: 30px; }
        .header-info h2 { margin: 0; color: white; font-size: 24px; }
        .header-info p { margin: 5px 0 0 0; font-size: 14px; color: #94a3b8; display: flex; gap: 15px; }
        .btn-back { background: #ff6600; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 14px; }
        .main-container { display: grid; grid-template-columns: 2fr 1fr; gap: 30px; }
        .card { background: #1e293b; padding: 25px; border-radius: 8px; border: 1px solid #334155; min-height: 440px; display: flex; flex-direction: column; justify-content: space-between; }
        .card h3 { color: #ff6600; margin-top: 0; margin-bottom: 25px; font-size: 18px; display: flex; align-items: center; gap: 10px; }
        
        /* সচল চ্যাট বক্স এরিয়া */
        .chat-box { flex-grow: 1; overflow-y: auto; max-height: 300px; background: #0f172a; padding: 15px; border-radius: 6px; margin-bottom: 15px; border: 1px solid #334155; }
        .chat-placeholder { text-align: center; color: #64748b; margin-top: 100px; font-size: 14px; }
        .msg-item { background: #1e293b; padding: 10px 15px; border-radius: 6px; margin-bottom: 10px; border-left: 3px solid #ff6600; }
        .msg-meta { font-size: 11px; color: #94a3b8; margin-bottom: 4px; font-weight: bold; }
        .msg-text { color: white; font-size: 14px; margin: 0; }

        .chat-input-box { display: flex; gap: 10px; width: 100%; }
        .chat-input { flex-grow: 1; padding: 12px; background: #0f172a; border: 1px solid #334155; color: white; border-radius: 6px; }
        .btn-send { background: #ff6600; color: white; border: none; padding: 0 25px; border-radius: 6px; font-weight: bold; cursor: pointer; display: flex; align-items: center; gap: 8px; }
        
        .member-list { display: flex; flex-direction: column; gap: 12px; max-height: 260px; overflow-y: auto; }
        .member-item { background: #0f172a; padding: 15px; border-radius: 6px; border-left: 3px solid #22c55e; }
        .member-name { color: white; font-weight: bold; font-size: 15px; margin: 0; }
        .member-id { color: #94a3b8; font-size: 12px; display: block; margin-top: 3px; }
        .member-email { color: #38bdf8; font-size: 12px; display: block; margin-top: 3px; word-break: break-all; }

        /* Broadcast email box */
        .broadcast-card { margin-top: 25px; }
        .broadcast-input { width: 100%; padding: 12px; background: #0f172a; border: 1px solid #334155; color: white; border-radius: 6px; box-sizing: border-box; margin-bottom: 12px; font-family: inherit; }
        textarea.broadcast-input { resize: vertical; min-height: 90px; }
        .btn-broadcast { width: 100%; background: #ff6600; color: white; border: none; padding: 12px; border-radius: 6px; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .alert-success { background: rgba(34, 197, 94, 0.1); color: #4ade80; padding: 12px; border-left: 4px solid #22c55e; border-radius: 6px; margin-bottom: 15px; font-weight: bold; font-size: 14px; }
        .alert-error { background: rgba(239, 68, 68, 0.1); color: #f87171; padding: 12px; border-left: 4px solid #ef4444; border-radius: 6px; margin-bottom: 15px; font-weight: bold; font-size: 14px; }
        .broadcast-note { font-size: 12px; color: #64748b; margin-top: 8px; }
    </style>
</head>
<body>

    <div class="header-bar">
        <div class="header-info">
            <h2><i class="fa-solid fa-comments" style="color:#ff6600;"></i> Hub: <?php echo htmlspecialchars($current_course); ?></h2>
            <p>
                <span><i class="fa-solid fa-clock"></i> <?php echo htmlspecialchars($current_semester); ?></span>
                <span style="color:#22c55e; font-weight:bold;"><i class="fa-solid fa-circle-nodes"></i> Section: <?php echo htmlspecialchars($current_section); ?></span>
            </p>
        </div>
        <a href="course_connect.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Hubs</a>
    </div>

    <div class="main-container">
        
        <div class="card">
            <h3><i class="fa-solid fa-users-viewfinder"></i> Hub Group Chat Room</h3>
            
            <div class="chat-box">
                <?php
                // ডাটাবেজ থেকে এই নির্দিষ্ট হবের মেসেজগুলো লোড করা (নাম ও আইডি users টেবিল থেকে জয়েন করে আনা হচ্ছে)
                $msg_query = "SELECT hm.message, hm.created_at, hm.student_id, u.full_name 
                              FROM hub_messages hm
                              LEFT JOIN users u ON hm.student_id = u.student_id
                              WHERE hm.course_code = '$current_course' 
                                AND hm.semester = '$current_semester' 
                                AND hm.section = '$current_section' 
                              ORDER BY hm.created_at ASC";
                $msg_result = $conn->query($msg_query);

                if ($msg_result && $msg_result->num_rows > 0) {
                    while ($msg_row = $msg_result->fetch_assoc()) {
                        $sender_label = !empty($msg_row['full_name']) ? $msg_row['full_name'] : "Student (".$msg_row['student_id'].")";
                        echo '<div class="msg-item">
                                <div class="msg-meta">'.htmlspecialchars($sender_label).' ('.htmlspecialchars($msg_row['student_id']).')</div>
                                <p class="msg-text">'.htmlspecialchars($msg_row['message']).'</p>
                              </div>';
                    }
                } else {
                    echo '<p class="chat-placeholder">Start the first conversation in this section hub!</p>';
                }
                ?>
            </div>

            <form action="" method="POST" class="chat-input-box">
                <input type="text" name="message" class="chat-input" placeholder="Type your message here..." required autocomplete="off">
                <button type="submit" name="send_message" class="btn-send"><i class="fa-solid fa-paper-plane"></i> Send</button>
            </form>

            <!-- 🎯 সবাইকে একসাথে মেইল করার বক্স (Broadcast Email) -->
            <div class="broadcast-card">
                <h3 style="margin-bottom:15px;"><i class="fa-solid fa-paper-plane"></i> Email All Section Members</h3>

                <?php if (!empty($broadcast_status)): ?>
                    <div class="<?php echo $broadcast_type === 'success' ? 'alert-success' : 'alert-error'; ?>">
                        <i class="fa-solid <?php echo $broadcast_type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>
                        <?php echo htmlspecialchars($broadcast_status); ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <input type="text" name="broadcast_subject" class="broadcast-input" placeholder="Subject (e.g., Assignment Reminder)" required>
                    <textarea name="broadcast_body" class="broadcast-input" placeholder="Write your message to all section members here..." required></textarea>
                    <button type="submit" name="send_broadcast" class="btn-broadcast"><i class="fa-solid fa-envelope"></i> Send Email to All Members</button>
                </form>
                <p class="broadcast-note"><i class="fa-solid fa-circle-info"></i> Requires a configured mail server (SMTP/Sendmail) on your hosting/XAMPP setup to actually deliver emails.</p>
            </div>
        </div>

        <div class="card" style="min-height: auto; justify-content: flex-start;">
            <h3><i class="fa-solid fa-user-group"></i> Section Members</h3>
            <div class="member-list">
                <?php
                // 🎯 নিখুঁত কুয়েরি: এই কোর্স/সেমিস্টার/সেকশনে এনরোল করা সব মেম্বারের নাম, আইডি এবং ইমেইল
                $member_query = "SELECT cc.student_id, u.full_name, u.email 
                                 FROM course_connections cc
                                 JOIN users u ON cc.student_id = u.student_id
                                 WHERE cc.course_code = '$current_course' 
                                   AND TRIM(cc.semester) = TRIM('$current_semester') 
                                   AND UPPER(TRIM(cc.section)) = UPPER('$current_section')
                                 GROUP BY cc.student_id
                                 ORDER BY cc.id ASC";
                
                $members = $conn->query($member_query);

                if ($members && $members->num_rows > 0) {
                    while($member = $members->fetch_assoc()) {
                        $m_id = $member['student_id'];
                        $m_name = !empty($member['full_name']) ? $member['full_name'] : "Student (" . $m_id . ")";
                        $m_email = !empty($member['email']) ? $member['email'] : 'N/A';

                        $you_tag = ($m_id == $student_id) ? ' <span style="color:#ff6600;">(You)</span>' : '';
                        
                        echo '<div class="member-item">
                                <p class="member-name">'.htmlspecialchars($m_name).$you_tag.'</p>
                                <span class="member-id"><i class="fa-solid fa-id-card"></i> ID: '.htmlspecialchars($m_id).'</span>
                                <span class="member-email"><i class="fa-solid fa-envelope"></i> '.htmlspecialchars($m_email).'</span>
                              </div>';
                    }
                } else {
                    echo '<p style="color:#64748b; text-align:center; font-size:14px; padding:20px;">No members connected to this section yet.</p>';
                }
                ?>
            </div>
        </div>

    </div>

</body>
</html>
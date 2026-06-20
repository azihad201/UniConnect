<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php'; 

// 🎯 ফিক্স: পুরো সিস্টেম 'user_id' সেশন ভ্যারিয়েবল ব্যবহার করে (login.php দ্রষ্টব্য)।
// আগে এখানে 'student_id' চেক করা হতো যা কখনো সেট হতো না, ফলে সবার এনরোলমেন্ট
// ডেমো আইডি '0112330009' এর নামে সেভ হয়ে যেত।
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// লগইন করা স্টুডেন্টের রিয়েল নাম আনা হচ্ছে (হাবে ওয়েলকাম মেসেজে দেখানোর জন্য)
$student_name = "Student (" . $student_id . ")";
$name_q = $conn->query("SELECT full_name FROM users WHERE student_id = '$student_id' LIMIT 1");
if ($name_q && $name_q->num_rows > 0) {
    $student_name = $name_q->fetch_assoc()['full_name'];
}

$success_msg = false;

// --- ব্যাকএন্ড লজিক ১: নতুন কোর্স চ্যানেলে জয়েন করা ---
if (isset($_POST['connect_course'])) {
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $course_code = mysqli_real_escape_string($conn, $_POST['course_code']);
    $section = mysqli_real_escape_string($conn, $_POST['section']);
    
    if (!empty($semester) && !empty($course_code) && !empty($section)) {
        // অলরেডি কানেক্টেড কিনা চেক করা
        $check = $conn->query("SELECT * FROM course_connections WHERE student_id='$student_id' AND course_code='$course_code' AND semester='$semester'");
        
        if ($check && $check->num_rows == 0) {
            $insert = $conn->query("INSERT INTO course_connections (student_id, semester, course_code, section, connected_at) VALUES ('$student_id', '$semester', '$course_code', '$section', NOW())");
            if ($insert) {

                // 🎯 হাব তৈরি/জয়েন: এই সেকশনে ইতিমধ্যে যারা আছে তাদের সংখ্যা গণনা করা
                $existing_count_q = $conn->query("SELECT COUNT(*) AS cnt FROM course_connections 
                                                     WHERE course_code='$course_code' 
                                                       AND TRIM(semester)=TRIM('$semester') 
                                                       AND UPPER(TRIM(section))=UPPER('$section') 
                                                       AND student_id != '$student_id'");
                $existing_count = $existing_count_q ? $existing_count_q->fetch_assoc()['cnt'] : 0;

                // সেকশন হাবের গ্রুপ চ্যাটে একটি ওয়েলকাম/জয়েন সিস্টেম মেসেজ পোস্ট করা,
                // যাতে আগে থেকে থাকা সবাই নতুন মেম্বার সম্পর্কে জানতে পারে
                if ($existing_count > 0) {
                    $join_msg = "🎉 " . $student_name . " has joined the Section " . $section . " hub! Say hi to your new coursemate (" . ($existing_count + 1) . " members now).";
                } else {
                    $join_msg = "🎉 " . $student_name . " created/joined the Section " . $section . " hub! You're the first member here.";
                }
                $join_msg_esc = mysqli_real_escape_string($conn, $join_msg);
                $conn->query("INSERT INTO hub_messages (course_code, semester, section, student_id, message) 
                              VALUES ('$course_code', '$semester', '$section', '$student_id', '$join_msg_esc')");

                header("Location: course_connect.php?success=1");
                exit();
            }
        }
    }
}

// --- ব্যাকএন্ড লজিক ২: কোর্স চ্যানেল থেকে লিভ (Leave) নেওয়া ---
if (isset($_GET['leave'])) {
    $leave_id = mysqli_real_escape_string($conn, $_GET['leave']);
    $delete = $conn->query("DELETE FROM course_connections WHERE id='$leave_id' AND student_id='$student_id'");
    if ($delete) {
        header("Location: course_connect.php?leave_success=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniConnect - Course Connect & Hub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: #0f172a; 
            color: #cbd5e1; 
            margin: 0; 
            padding: 40px; 
        }
        .header-bar { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            background: #1e293b; 
            padding: 15px 30px; 
            border-radius: 8px; 
            border-bottom: 3px solid #ff6600; 
            margin-bottom: 30px; 
        }
        .logo { 
            color: #ff6600; 
            font-size: 24px; 
            font-weight: bold; 
            text-decoration: none; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
        }
        .logo span { color: white; }
        .btn-dash { 
            background: #ff6600; 
            color: white; 
            padding: 10px 20px; 
            border-radius: 6px; 
            text-decoration: none; 
            font-weight: bold; 
        }
        .main-container { 
            display: grid; 
            grid-template-columns: 1fr 1.5fr; 
            gap: 30px; 
        }
        .card { 
            background: #1e293b; 
            padding: 25px; 
            border-radius: 8px; 
            border: 1px solid #334155; 
        }
        .card h3 { 
            color: #ff6600; 
            margin-top: 0; 
            border-left: 4px solid #ff6600; 
            padding-left: 10px; 
            margin-bottom: 25px;
        }
        .form-group { 
            margin-bottom: 20px; 
        }
        label { 
            display: block; 
            margin-bottom: 8px; 
            color: #94a3b8; 
            font-size: 14px; 
        }
        select { 
            width: 100%; 
            padding: 12px; 
            background: #0f172a; 
            color: white; 
            border: 1px solid #334155; 
            border-radius: 6px; 
            font-size: 15px; 
            box-sizing: border-box;
        }
        select:focus { 
            outline: none; 
            border-color: #ff6600; 
        }
        .btn-submit { 
            width: 100%; 
            background: #ff6600; 
            color: white; 
            padding: 14px; 
            border: none; 
            border-radius: 6px; 
            font-weight: bold; 
            font-size: 16px; 
            cursor: pointer; 
            margin-top: 10px; 
        }
        .btn-submit:hover { background: #e05500; }
        
        .alert-success { 
            background: rgba(34, 197, 94, 0.1); 
            color: #4ade80; 
            padding: 15px; 
            border-left: 4px solid #22c55e;
            border-radius: 6px; 
            margin-bottom: 25px; 
            font-weight: bold; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
        }
        .channel-card { 
            background: #1e293b; 
            padding: 20px; 
            border-radius: 8px; 
            border-left: 5px solid #ff6600; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 15px; 
            border-top: 1px solid #334155;
            border-top: 1px solid #334155;
            border-right: 1px solid #334155;
            border-bottom: 1px solid #334155;
        }
        .btn-view { 
            background: #0ea5e9; 
            color: white; 
            padding: 8px 16px; 
            border-radius: 6px; 
            text-decoration: none; 
            font-size: 14px; 
            font-weight: bold; 
            margin-right: 10px; 
        }
        .btn-leave { 
            background: #ef4444; 
            color: white; 
            padding: 8px 16px; 
            border-radius: 6px; 
            text-decoration: none; 
            font-size: 14px; 
            font-weight: bold; 
        }
    </style>
</head>
<body>

    <div class="header-bar">
        <a href="#" class="logo"><i class="fa-solid fa-rocket"></i> Uni<span>Connect</span></a>
        <a href="dashboard.php" class="btn-dash"><i class="fa-solid fa-arrow-left"></i> Dashboard</a>
    </div>

    <div class="main-container">
        
        <div class="card">
            <h3><i class="fa-solid fa-filter"></i> Filter & Connect Course</h3>
            <form method="POST" action="">
                
                <div class="form-group">
                    <label><i class="fa-solid fa-calendar-days"></i> Select Active Semester</label>
                    <select name="semester" id="semester_select" required>
                        <option value="">-- Choose Active Semester --</option>
                        <?php
                        $get_semesters = $conn->query("SELECT DISTINCT semester FROM course_sections ORDER BY semester DESC");
                        if($get_semesters) {
                            while($s = $get_semesters->fetch_assoc()) {
                                echo "<option value='".htmlspecialchars($s['semester'])."'>".htmlspecialchars($s['semester'])."</option>";
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fa-solid fa-book"></i> Select Course</label>
                    <select name="course_code" id="course_select" required>
                        <option value="">-- Choose Course --</option>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fa-solid fa-layer-group"></i> Select Section</label>
                    <select name="section" id="section_select" required>
                        <option value="">-- Choose Section --</option>
                    </select>
                </div>

                <button type="submit" name="connect_course" class="btn-submit"><i class="fa-solid fa-link"></i> Join Semester Channel</button>
            </form>
        </div>

        <div>
            <h3 style="color: #ff6600; margin-top:0; margin-bottom:25px;"><i class="fa-solid fa-network-wired"></i> Your Connected Semester Channels</h3>
            
            <?php if(isset($_GET['success'])): ?>
                <div class="alert-success"><i class="fa-solid fa-circle-check"></i> You are successfully connected to this course channel!</div>
            <?php endif; ?>
            
            <?php if(isset($_GET['leave_success'])): ?>
                <div class="alert-success" style="border-left-color: #ef4444; color: #f87171;"><i class="fa-solid fa-circle-check"></i> Successfully left the course channel.</div>
            <?php endif; ?>

            <div id="connected_channels">
                <?php
                $connections = $conn->query("SELECT * FROM course_connections WHERE student_id = '$student_id' ORDER BY id DESC");
                if($connections && $connections->num_rows > 0) {
                    while($row = $connections->fetch_assoc()) {
                        echo '<div class="channel-card">
                                <div>
                                    <h4 style="margin:0; color:white; font-size:19px;"><i class="fa-solid fa-book-bookmark" style="color:#ff6600;"></i> '.htmlspecialchars($row['course_code']).'</h4>
                                    <span style="color:#94a3b8; font-size:13px; display:block; margin-top:6px;"><i class="fa-solid fa-clock"></i> Semester: '.htmlspecialchars($row['semester']).'</span>
                                    <span style="color:#22c55e; font-size:14px; font-weight:bold; display:block; margin-top:4px;"><i class="fa-solid fa-circle-nodes"></i> Section: '.htmlspecialchars($row['section']).'</span>
                                </div>
                                <div>
                                    <a href="course_hub.php?code='.urlencode($row['course_code']).'&semester='.urlencode($row['semester']).'&section='.urlencode($row['section']).'" class="btn-view"><i class="fa-solid fa-comments"></i> Enter Hub</a>
                                    <a href="course_connect.php?leave='.urlencode($row['id']).'" class="btn-leave" onclick="return confirm(\'Are you sure you want to exit this course channel?\')"><i class="fa-solid fa-arrow-right-from-bracket"></i> Leave</a>
                                </div>
                              </div>';
                    }
                } else {
                    echo '<p style="color:#94a3b8; text-align:center; padding: 40px; background:#1e293b; border-radius:8px; border: 1px dashed #334155;">You are not connected to any active course channels yet.</p>';
                }
                ?>
            </div>
        </div>
    </div>

    <?php
    $raw_data = [];
    $db_dump = $conn->query("SELECT semester, course_code, section_name FROM course_sections");
    if($db_dump) {
        while($r = $db_dump->fetch_assoc()) {
            $raw_data[] = $r;
        }
    }
    ?>
    <script>
    const databaseMapping = <?php echo json_encode($raw_data); ?>;
    
    const semSelect = document.getElementById('semester_select');
    const courseSelect = document.getElementById('course_select');
    const secSelect = document.getElementById('section_select');

    semSelect.addEventListener('change', function() {
        const selectedSem = this.value;
        
        courseSelect.innerHTML = '<option value="">-- Choose Course --</option>';
        secSelect.innerHTML = '<option value="">-- Choose Section --</option>';
        
        if(!selectedSem) return;

        const uniqueCourses = [...new Set(databaseMapping
            .filter(item => item.semester === selectedSem)
            .map(item => item.course_code))];

        uniqueCourses.forEach(course => {
            courseSelect.innerHTML += `<option value="${course}">${course}</option>`;
        });
    });

    courseSelect.addEventListener('change', function() {
        const selectedSem = semSelect.value;
        const selectedCourse = this.value;
        
        secSelect.innerHTML = '<option value="">-- Choose Section --</option>';
        
        if(!selectedSem || !selectedCourse) return;

        const filteredSections = databaseMapping
            .filter(item => item.semester === selectedSem && item.course_code === selectedCourse)
            .map(item => item.section_name);

        filteredSections.forEach(sec => {
            secSelect.innerHTML += `<option value="${sec}">${sec}</option>`;
        });
    });
    </script>
</body>
</html>
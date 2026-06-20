<?php
session_start();
include 'db.php';

// সেশন ভেরিফিকেশন (লগইন ছাড়া ড্যাশবোর্ডে অ্যাক্সেস ব্লক করার জন্য)
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// অ্যাকশন লজিক ১: নতুন কোর্স তৈরি করা (কোর্স ক্যাটালগ)
if (isset($_POST['add_course'])) {
    $code = mysqli_real_escape_string($conn, $_POST['course_code']);
    $name = mysqli_real_escape_string($conn, $_POST['course_name']);
    
    $insertQuery = "INSERT INTO courses (course_code, course_name) VALUES ('$code', '$name')";
    if ($conn->query($insertQuery)) {
        $msg = "Success: Course [$code] has been injected into the system catalog.";
    } else {
        $error_msg = "Error: Database insertion failed. " . $conn->error;
    }
}

// অ্যাকশন লজিক ২: এক ক্লিকে মাল্টিপল সেকশন যুক্ত করার আপগ্রেডেড লজিক 🚀
if (isset($_POST['add_section'])) {
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $course_code = mysqli_real_escape_string($conn, $_POST['target_course']);
    $sections_input = mysqli_real_escape_string($conn, $_POST['section_name']);
    
    if (!empty($semester) && !empty($course_code) && !empty($sections_input)) {
        // কমা (,) দিয়ে সেকশনগুলোকে আলাদা করে অ্যারেতে নেওয়া হচ্ছে
        $sections_array = explode(',', $sections_input);
        $added_sections = [];
        $skipped_sections = [];

        foreach ($sections_array as $sec) {
            // অতিরিক্ত স্পেস ট্রিম (Trim) করা এবং আপারকেস করা (যেমন: ' a ' হয়ে যাবে 'A')
            $sec_name = strtoupper(trim($sec));
            
            if (!empty($sec_name)) {
                // ডুপ্লিকেট চেক
                $check = $conn->query("SELECT * FROM course_sections WHERE semester='$semester' AND course_code='$course_code' AND section_name='$sec_name'");
                
                if ($check && $check->num_rows == 0) {
                    $conn->query("INSERT INTO course_sections (semester, course_code, section_name) VALUES ('$semester', '$course_code', '$sec_name')");
                    $added_sections[] = $sec_name;
                } else {
                    $skipped_sections[] = $sec_name;
                }
            }
        }

        // সফলতার মেসেজ তৈরি
        if (!empty($added_sections)) {
            $msg = "Success: Allocated Sections [" . implode(', ', $added_sections) . "] to Course [$course_code] for [$semester].";
        }
        if (!empty($skipped_sections)) {
            $error_msg = "Notice: Sections [" . implode(', ', $skipped_sections) . "] already existed and were skipped.";
        }
    } else {
        $error_msg = "Error: Please select/fill all fields correctly.";
    }
}

// অ্যাকশন লজিক ৩: স্টুডেন্ট অ্যাকাউন্ট ডিলিট করা
if (isset($_GET['delete_student'])) {
    $sid = mysqli_real_escape_string($conn, $_GET['delete_student']);
    $deleteQuery = "DELETE FROM users WHERE student_id='$sid'";
    if ($conn->query($deleteQuery)) {
        $msg = "Success: Student ID [$sid] has been removed from the system.";
    }
}

// লাইভ ডায়াগনস্টিক কাউন্টার
$total_students = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_courses = $conn->query("SELECT COUNT(*) as count FROM courses")->fetch_assoc()['count'];
$total_notes = $conn->query("SELECT COUNT(*) as count FROM notes")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniConnect Control Center</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #0f172a; color: #cbd5e1; margin: 0; padding: 25px; }
        .navbar { display: flex; justify-content: space-between; align-items: center; background: #1e293b; padding: 15px 35px; border-radius: 12px; border-bottom: 3px solid #ff6600; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
        .navbar h2 span { color: #ff6600; }
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; margin: 30px 0; }
        .stat-card { background: #1e293b; padding: 25px; border-radius: 12px; text-align: center; border: 1px solid #334155; }
        .stat-card h1 { color: #ff6600; margin: 15px 0 0 0; font-size: 42px; }
        .management-container { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 30px; }
        .main-box { background: #1e293b; padding: 30px; border-radius: 12px; border: 1px solid #334155; box-sizing: border-box; }
        .main-box h3 { margin-top: 0; margin-bottom: 20px; font-size: 20px; color: #f1f5f9; border-left: 5px solid #ff6600; padding-left: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 14px 18px; text-align: left; border-bottom: 1px solid #334155; }
        th { background: #334155; color: #ff6600; }
        tr:hover { background: rgba(255, 102, 0, 0.02); }
        input, select { width: 100%; padding: 12px; background: #0f172a; border: 1px solid #334155; color: white; border-radius: 6px; margin-bottom: 15px; font-size: 14px; box-sizing: border-box; }
        input:focus, select:focus { outline: none; border-color: #ff6600; }
        .btn { width: 100%; background: #ff6600; color: white; border: none; padding: 12px 24px; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 14px; transition: background 0.2s ease; }
        .btn:hover { background: #e05500; }
        .btn-danger { background: #ef4444; color: white; text-decoration: none; padding: 6px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; }
        .alert-bar { background: rgba(34, 197, 94, 0.1); color: #22c55e; padding: 15px; border-left: 6px solid #22c55e; border-radius: 6px; margin-bottom: 25px; font-weight: 600; }
        .error-bar { background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 15px; border-left: 6px solid #ef4444; border-radius: 6px; margin-bottom: 25px; font-weight: 600; }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>🚀 Uni<span>Connect</span> Control Center</h2>
        <div>
            <span>Active Operator: <strong>Admin</strong></span> | 
            <a href="admin_login.php" style="color: #ef4444; text-decoration: none; font-weight: bold; margin-left: 10px;"><i class="fa-solid fa-power-off"></i> Logout</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><h3>Total Registered Users</h3><h1><?php echo $total_students; ?></h1></div>
        <div class="stat-card"><h3>Active System Courses</h3><h1><?php echo $total_courses; ?></h1></div>
        <div class="stat-card"><h3>Shared Academic Resources</h3><h1><?php echo $total_notes; ?></h1></div>
    </div>

    <?php if(isset($msg)): ?>
        <div class="alert-bar"><i class="fa-solid fa-circle-check"></i> <?php echo $msg; ?></div>
    <?php endif; ?>
    <?php if(isset($error_msg)): ?>
        <div class="error-bar"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error_msg; ?></div>
    <?php endif; ?>

    <div class="management-container">
        <div class="main-box">
            <h3><i class="fa-solid fa-folder-plus"></i> Define New System Course</h3>
            <form method="POST">
                <input type="text" name="course_code" placeholder="Course Code (e.g., CSE2213)" required>
                <input type="text" name="course_name" placeholder="Full Academic Course Title" required>
                <button type="submit" name="add_course" class="btn">Inject New Course</button>
            </form>
        </div>

        <div class="main-box">
            <h3><i class="fa-solid fa-layer-group"></i> Allocate Course Sections & Semesters</h3>
            <form method="POST">
                
                <input type="text" name="semester" placeholder="Enter Active Semester Name (e.g., Fall 2025)" required>

                <select name="target_course" required>
                    <option value="">-- Select Active Course Code --</option>
                    <?php
                    $courseList = $conn->query("SELECT course_code, course_name FROM courses ORDER BY course_code ASC");
                    while($cRow = $courseList->fetch_assoc()) {
                        echo "<option value='".htmlspecialchars($cRow['course_code'])."'>".htmlspecialchars($cRow['course_code'])." - ".htmlspecialchars($cRow['course_name'])."</option>";
                    }
                    ?>
                </select>

                <input type="text" name="section_name" placeholder="Target Sections (e.g., A, B, C, PC)" required>
                
                <button type="submit" name="add_section" class="btn">Confirm Section Allocation</button>
            </form>
        </div>
    </div>

    <div class="main-box">
        <h3><i class="fa-solid fa-users-gear"></i> Student Records & Account Moderation</h3>
        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Full Name</th>
                    <th>Department</th>
                    <th>Academic Reputation Score</th>
                    <th>Action Authority</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $students = $conn->query("SELECT * FROM users");
                if ($students && $students->num_rows > 0) {
                    while ($row = $students->fetch_assoc()) {
                        echo "<tr>
                                <td>" . htmlspecialchars($row['student_id']) . "</td>
                                <td>" . htmlspecialchars($row['full_name']) . "</td>
                                <td>" . htmlspecialchars($row['department']) . "</td>
                                <td style='color: #22c55e; font-weight: bold;'><i class='fa-solid fa-star'></i> " . htmlspecialchars($row['reputation_points']) . " pts</td>
                                <td><a href='admin_dashboard.php?delete_student=" . urlencode($row['student_id']) . "' class='btn-danger' onclick='return confirm(\"Security Alert: Are you absolutely certain you want to terminate this student account permanently?\")'><i class='fa-solid fa-user-slash'></i> Terminate Account</a></td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center; color:#94a3b8;'>No student profiles currently registered in the database.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>
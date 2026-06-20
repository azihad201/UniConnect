<?php
session_start();
include 'db.php';

$student_id = isset($_SESSION['student_id']) ? $_SESSION['student_id'] : '0112330009';

// কোর্স জয়েন/কানেক্ট করার ৩-লেভেল লজিক
if (isset($_POST['connect_course'])) {
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $course_code = mysqli_real_escape_string($conn, $_POST['course_code']);
    $section = mysqli_real_escape_string($conn, $_POST['section']);

    if (!empty($semester) && !empty($course_code) && !empty($section)) {
        // ডুপ্লিকেট এন্ট্রি চেক
        $check = $conn->query("SELECT * FROM course_connections WHERE student_id='$student_id' AND course_code='$course_code' AND semester='$semester' AND section='$section'");
        
        if ($check && $check->num_rows == 0) {
            $conn->query("INSERT INTO course_connections (student_id, course_code, semester, section) VALUES ('$student_id', '$course_code', '$semester', '$section')");
        }
        header("Location: course_connect.php?success=1");
        exit();
    }
}

// কোর্স থেকে লিভ (Leave) নেওয়া
if (isset($_GET['leave'])) {
    $connection_id = mysqli_real_escape_string($conn, $_GET['leave']);
    $delete_query = "DELETE FROM course_connections WHERE id='$connection_id' AND student_id='$student_id'";
    
    if ($conn->query($delete_query)) {
        header("Location: course_connect.php?leave_success=1");
        exit();
    }
}
?>
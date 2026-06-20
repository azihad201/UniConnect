<?php
include 'db.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

// ধাপ ১: সেমিস্টার অনুযায়ী কোর্স লিস্ট পাঠানো
if ($action == 'get_courses' && isset($_GET['semester'])) {
    $semester = mysqli_real_escape_string($conn, $_GET['semester']);
    $courses = [];
    
    // course_sections টেবিল থেকে ওই সেমিস্টারের ইউনিক কোর্স কোডগুলো নেওয়া
    $result = $conn->query("SELECT DISTINCT course_code FROM course_sections WHERE semester = '$semester' ORDER BY course_code ASC");
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $courses[] = $row['course_code'];
        }
    }
    
    echo json_encode($courses);
    exit();
}

// ধাপ ২: সেমিস্টার এবং কোর্স অনুযায়ী সেকশন লিস্ট পাঠানো
if ($action == 'get_secs' && isset($_GET['semester']) && isset($_GET['course_code'])) {
    $semester = mysqli_real_escape_string($conn, $_GET['semester']);
    $course_code = mysqli_real_escape_string($conn, $_GET['course_code']);
    $sections = [];
    
    $result = $conn->query("SELECT section_name FROM course_sections WHERE semester = '$semester' AND course_code = '$course_code' ORDER BY section_name ASC");
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $sections[] = $row['section_name'];
        }
    }
    
    echo json_encode($sections);
    exit();
}
?>
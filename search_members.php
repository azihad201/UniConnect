<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit();
}

$current_user = $_SESSION['user_id'];

$sid  = isset($_GET['sid'])  ? trim($_GET['sid'])  : '';
$dept = isset($_GET['dept']) ? trim($_GET['dept']) : '';

// Build WHERE conditions
$conditions = ["student_id != '$current_user'"];

if ($sid !== '') {
    if (!preg_match('/^\d+$/', $sid)) {
        echo json_encode([]);
        exit();
    }
    $sid_esc = mysqli_real_escape_string($conn, $sid);
    $conditions[] = "student_id LIKE '%$sid_esc%'";
}

if ($dept !== '') {
    $dept_esc = mysqli_real_escape_string($conn, $dept);
    $conditions[] = "department = '$dept_esc'";
}

$where = implode(' AND ', $conditions);
$result = $conn->query("SELECT student_id, full_name, department FROM users WHERE $where ORDER BY full_name ASC LIMIT 10");

$rows = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $rows[] = [
            'student_id' => $row['student_id'],
            'full_name'  => $row['full_name'],
            'department' => $row['department'],
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($rows);

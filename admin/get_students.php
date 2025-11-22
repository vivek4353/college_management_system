<?php
include '../config.php';

header('Content-Type: application/json');

$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

if ($course_id) {
    $stmt = $conn->prepare("SELECT id, roll_no, first_name, last_name FROM students WHERE course_id = ? AND status = 'Active' ORDER BY roll_no");
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $students = [];
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    echo json_encode($students);
    $stmt->close();
} else {
    echo json_encode([]);
}

$conn->close();
?>

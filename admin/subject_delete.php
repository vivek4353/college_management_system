<?php
include '../config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: courses.php");
    exit();
}

// Fetch subject to get course_id for redirect
$stmt = $conn->prepare("SELECT course_id FROM subjects WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: courses.php");
    exit();
}
$subject = $result->fetch_assoc();
$course_id = $subject['course_id'];
$stmt->close();

// Delete subject
$stmt = $conn->prepare("DELETE FROM subjects WHERE id = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    header("Location: course_view_updated.php?id=" . $course_id);
    exit();
} else {
    echo "Error deleting subject: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>

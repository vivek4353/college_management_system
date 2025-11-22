<?php
include '../config.php';

header('Content-Type: application/json');

$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;
$semester = isset($_GET['semester']) ? $conn->real_escape_string($_GET['semester']) : '';

if ($course_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid course ID']);
    exit;
}

$sql = "SELECT s.id, s.subject_code, s.subject_name, s.semester, c.course_name,
               f.first_name, f.last_name
        FROM subjects s
        LEFT JOIN courses c ON s.course_id = c.id
        LEFT JOIN faculty f ON s.faculty_id = f.id
        WHERE s.course_id = ? AND s.status = 'Active'";

$params = [$course_id];
$types = 'i';

if (!empty($semester)) {
    $sql .= " AND s.semester = ?";
    $params[] = $semester;
    $types .= 's';
}

$sql .= " ORDER BY s.subject_name";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$subjects = [];
while ($row = $result->fetch_assoc()) {
    $subjects[] = [
        'id' => $row['id'],
        'subject_code' => $row['subject_code'],
        'subject_name' => $row['subject_name'],
        'semester' => $row['semester'],
        'course_name' => $row['course_name'],
        'faculty_name' => $row['first_name'] && $row['last_name'] ? $row['first_name'] . ' ' . $row['last_name'] : ''
    ];
}

echo json_encode(['status' => 'success', 'subjects' => $subjects]);

$stmt->close();
$conn->close();
?>

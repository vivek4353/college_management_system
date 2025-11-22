<?php
include 'config.php';

header('Content-Type: application/json');

if (isset($_GET['course']) && isset($_GET['year']) && isset($_GET['semester'])) {
    $course = $conn->real_escape_string($_GET['course']);
    $year = $conn->real_escape_string($_GET['year']);
    $semester = $conn->real_escape_string($_GET['semester']);

    $sql = "SELECT * FROM fees_structure WHERE course = ? AND year = ? AND semester = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $course, $year, $semester);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $fee_structure = $result->fetch_assoc();
        echo json_encode([
            'success' => true,
            'fee_structure' => $fee_structure
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Fee structure not found for the selected course, year, and semester.'
        ]);
    }

    $stmt->close();
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Missing required parameters.'
    ]);
}

$conn->close();
?>

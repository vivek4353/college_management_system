<?php
$page_title = "Edit Exam";
include 'header.php';
include 'sidebar.php';

// Get exam ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: exam.php");
    exit();
}

// Fetch exam data
$sql = "SELECT * FROM examinations WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: exam.php");
    exit();
}

$exam = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input
    $exam_name = sanitize($_POST['exam_name']);
    $course = sanitize($_POST['course']);
    $semester = sanitize($_POST['semester']);
    $exam_date = sanitize($_POST['exam_date']);
    $status = sanitize($_POST['status']);

    // Update database
    $sql = "UPDATE examinations SET exam_name = ?, course = ?, semester = ?, exam_date = ?, exam_time = ?, duration_minutes = ?, total_marks = ?, passing_marks = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssssi", $exam_name, $course, $semester, $exam_date, $exam_time, $duration_minutes, $total_marks, $passing_marks, $status, $id);

    if ($stmt->execute()) {
        $success = "Exam updated successfully!";
        // Refresh exam data
        $sql = "SELECT * FROM examinations WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $exam = $result->fetch_assoc();
        $stmt->close();
    } else {
        $error = "Error updating exam: " . $conn->error;
    }
    $stmt->close();
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Edit Exam</h2>
        <p>Update information for <?php echo htmlspecialchars($exam['exam_name']); ?></p>
    </div>

    <?php if (isset($error)): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($success)): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="data-table" style="padding: 25px;">
        <div class="form-section">
            <h4>Exam Information</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="examName">Exam Name *</label>
                    <input type="text" class="form-control" id="examName" name="exam_name" value="<?php echo htmlspecialchars($exam['exam_name']); ?>" required placeholder="e.g., Mid-term Exam, Final Exam">
                </div>
                <div class="form-group">
                    <label for="course">Course *</label>
                    <select class="form-control" id="course" name="course" required>
                        <option value="">Select Course</option>
                        <?php
                        $courses = $conn->query("SELECT course_code, course_name FROM courses WHERE status = 'Active'");
                        while ($course_row = $courses->fetch_assoc()) {
                            $selected = ($course_row['course_code'] == $exam['course']) ? 'selected' : '';
                            echo "<option value=\"" . htmlspecialchars($course_row['course_code']) . "\" $selected>" . htmlspecialchars($course_row['course_code'] . ' - ' . $course_row['course_name']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="semester">Semester *</label>
                    <select class="form-control" id="semester" name="semester" required>
                        <option value="">Select Semester</option>
                        <?php for ($i = 1; $i <= 8; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo $exam['semester'] == $i ? 'selected' : ''; ?>>Semester <?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="examDate">Exam Date *</label>
                    <input type="date" class="form-control" id="examDate" name="exam_date" value="<?php echo htmlspecialchars($exam['exam_date']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="Scheduled" <?php echo $exam['status'] == 'Scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                        <option value="Completed" <?php echo $exam['status'] == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="Cancelled" <?php echo $exam['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">Update Exam</button>
            <a href="exam_view.php?id=<?php echo $exam['id']; ?>" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">View Details</a>
            <a href="exam.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">Back to List</a>
        </div>
    </form>
</main>

<style>
    .form-section {
        margin-bottom: 25px;
    }
    .form-section h4 {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 15px;
        color: var(--dark-color);
        padding-bottom: 8px;
        border-bottom: 1px solid #eee;
    }
    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }
    .form-group {
        margin-bottom: 15px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--dark-color);
    }
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
        transition: border-color 0.3s ease;
    }
    .form-control:focus {
        border-color: var(--primary-color);
        outline: none;
    }
    .btn {
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-block;
        text-decoration: none;
        text-align: center;
    }
    .btn-primary {
        background-color: var(--primary-color);
        color: white;
    }
    .btn-primary:hover {
        background-color: #3a5bd9;
    }
    .btn-outline {
        background-color: transparent;
        border: 1px solid var(--primary-color);
        color: var(--primary-color);
    }
    .btn-outline:hover {
        background-color: var(--primary-color);
        color: white;
    }
</style>


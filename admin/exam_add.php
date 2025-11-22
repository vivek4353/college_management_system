<?php
$page_title = "Schedule Exam";
include 'header.php';
include 'sidebar.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input
    $exam_name = sanitize($_POST['exam_name']);
    $course = sanitize($_POST['course']);
    $semester = sanitize($_POST['semester']);
    $exam_date = sanitize($_POST['exam_date']);
    $exam_time = sanitize($_POST['exam_time']);
    $status = sanitize($_POST['status']);

    // Insert into database
    $sql = "INSERT INTO examinations (exam_name, course, semester, exam_date, exam_time, status) VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $exam_name, $course, $semester, $exam_date, $exam_time, $status);


    if ($stmt->execute()) {
        $success = "Exam scheduled successfully!";
        header("Location: exam.php?success=1");
        exit();
    } else {
        $error = "Error scheduling exam: " . $conn->error;
    }
    $stmt->close();
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Schedule New Exam</h2>
        <p>Enter exam details to schedule a new examination.</p>
    </div>

    <?php if (isset($error)): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="data-table" style="padding: 25px;">
        <div class="form-section">
            <h4>Exam Information</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="examName">Exam Name *</label>
                    <select class="form-control" id="examName" name="exam_name" required>
                        <option value="">Select Exam Type</option>
                        <option value="Internal Exam">Internal Exam</option>
                        <option value="External Exam">External Exam</option>
                        <option value="Mid-Term Exam">Mid-Term Exam</option>
                        <option value="Final Exam / End-Semester Exam">Final Exam / End-Semester Exam</option>
                        <option value="Preliminary Exam (Prelim)">Preliminary Exam (Prelim)</option>
                        <option value="Practical Exam">Practical Exam</option>
                        <option value="Re-Exam / Backlog Exam">Re-Exam / Backlog Exam</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="course">Course *</label>
                    <select class="form-control" id="course" name="course" required>
                        <option value="">Select Course</option>
                        <?php
                        $courses = $conn->query("SELECT course_code, course_name FROM courses WHERE status = 'Active'");
                        while ($course = $courses->fetch_assoc()) {
                            echo "<option value=\"" . htmlspecialchars($course['course_code']) . "\">" . htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="semester">Semester *</label>
                    <select class="form-control" id="semester" name="semester" required>
                        <option value="">Select Semester</option>
                        <option value="1">Semester 1</option>
                        <option value="2">Semester 2</option>
                        <option value="3">Semester 3</option>
                        <option value="4">Semester 4</option>
                        <option value="5">Semester 5</option>
                        <option value="6">Semester 6</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="examDate">Exam Date *</label>
                    <input type="date" class="form-control" id="examDate" name="exam_date" required>
                </div>
                <div class="form-group">
                    <label for="examTime">Exam Time *</label>
                    <input type="time" class="form-control" id="examTime" name="exam_time" required>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="Scheduled">Scheduled</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">Schedule Exam</button>
            <a href="exam.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">Cancel</a>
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


<?php
$page_title = "Add Subject";
include 'header.php';
include 'sidebar.php';

$preselected_course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject_code = sanitize($_POST['subject_code'] ?? '');
    $subject_name = sanitize($_POST['subject_name'] ?? '');
    $course_id = (int)($_POST['course_id'] ?? 0);
    $faculty_id = $_POST['faculty_id'] ?? null;
    if ($faculty_id === '') $faculty_id = null;
    $semester = sanitize($_POST['semester'] ?? '');
    $status = sanitize($_POST['status'] ?? 'Active');

    if ($subject_code && $subject_name && $course_id) {
        // Handle nullable faculty_id
        if ($faculty_id === null || $faculty_id === '') {
            $stmt = $conn->prepare("INSERT INTO subjects (subject_code, subject_name, course_id, semester, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiss", $subject_code, $subject_name, $course_id, $semester, $status);
        } else {
            $stmt = $conn->prepare("INSERT INTO subjects (subject_code, subject_name, course_id, faculty_id, semester, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiiss", $subject_code, $subject_name, $course_id, $faculty_id, $semester, $status);
        }
        if ($stmt->execute()) {
            header("Location: courses.php?tab=subjects&course_id=" . $course_id);
            exit();
        } else {
            $error = "Error adding subject: " . $stmt->error . " (SQLSTATE: " . $conn->sqlstate . ")";
        }
        $stmt->close();
    } else {
        $error = "Subject Code, Subject Name and Course are required.";
    }
}

// Fetch courses for dropdown
$courses = [];
$result = $conn->query("SELECT id, course_name FROM courses WHERE status = 'Active' ORDER BY course_name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}

// Fetch faculty for dropdown
$faculty = [];
$result = $conn->query("SELECT id, CONCAT(first_name, ' ', last_name) as name FROM faculty WHERE status = 'Active' ORDER BY first_name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $faculty[] = $row;
    }
}
?>


<main class="main-content">
    <div class="page-header">
        <h2>Add Subject</h2>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" class="form-container">
        <div class="form-group">
            <label for="subject_code">Subject Code <span style="color:red;">*</span></label>
            <input type="text" id="subject_code" name="subject_code" placeholder="Enter Subject Code" required />
        </div>
        <div class="form-group">
            <label for="subject_name">Subject Name <span style="color:red;">*</span></label>
            <input type="text" id="subject_name" name="subject_name" placeholder="Enter Subject Name" required />
        </div>
        <div class="form-group">
            <label for="course_id">Course <span style="color:red;">*</span></label>
            <select id="course_id" name="course_id" required>
                <option value="">Select Course</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?php echo $course['id']; ?>"><?php echo htmlspecialchars($course['course_name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="faculty_id">Assigned Faculty</label>
            <select id="faculty_id" name="faculty_id">
                <option value="">Select Faculty</option>
                <?php foreach ($faculty as $fac): ?>
                    <option value="<?php echo $fac['id']; ?>"><?php echo htmlspecialchars($fac['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="semester">Semester</label>
            <select id="semester" name="semester">
                <option value="">Select Semester</option>
                <option value="1st">1st</option>
                <option value="2nd">2nd</option>
                <option value="3rd">3rd</option>
                <option value="4th">4th</option>
                <option value="5th">5th</option>
                <option value="6th">6th</option>
            </select>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="Active" selected>Active</option>
                <option value="Inactive">Inactive</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Add Subject</button>
        <a href="courses.php" class="btn btn-outline">Cancel</a>
    </form>
</main>

<style>
    .form-container {
        max-width: 600px;
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        margin: 20px auto;
    }
    .form-group {
        margin-bottom: 15px;
        display: flex;
        flex-direction: column;
    }
    label {
        font-weight: 600;
        margin-bottom: 5px;
    }
    input[type="text"], select {
        padding: 10px;
        font-size: 14px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    .btn {
        padding: 10px 20px;
        font-size: 14px;
        border-radius: 4px;
        cursor: pointer;
        margin-right: 10px;
        text-decoration: none;
        display: inline-block;
        border: none;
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
    .alert {
        max-width: 600px;
        margin: 20px auto;
        padding: 10px 15px;
        border-radius: 4px;
        color: #721c24;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
    }
</style>

<script>
    // Pre-select course if course_id is provided in URL
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const courseId = urlParams.get('course_id');
        if (courseId) {
            const courseSelect = document.getElementById('course_id');
            courseSelect.value = courseId;
        }
    });
</script>

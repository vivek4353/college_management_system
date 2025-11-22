<?php
$page_title = "Edit Subject";
include 'header.php';
include 'sidebar.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: courses.php");
    exit();
}

$error = '';
// Fetch subject data
$stmt = $conn->prepare("SELECT * FROM subjects WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: courses.php");
    exit();
}
$subject = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject_code = $_POST['subject_code'] ?? '';
    $subject_name = $_POST['subject_name'] ?? '';
    $course_id = $_POST['course_id'] ?? '';
    $semester = $_POST['semester'] ?? '';
    $status = $_POST['status'] ?? 'Active';

    if ($subject_name && $course_id) {
        $stmt = $conn->prepare("UPDATE subjects SET subject_code = ?, subject_name = ?, course_id = ?, semester = ?, status = ? WHERE id = ?");
        $stmt->bind_param("ssissi", $subject_code, $subject_name, $course_id, $semester, $status, $id);
        if ($stmt->execute()) {
            header("Location: course_view_updated.php?id=" . $course_id);
            exit();
        } else {
            $error = "Error updating subject: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "Subject Name and Course are required.";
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
?>

<main class="main-content">
    <div class="page-header">
        <h2>Edit Subject</h2>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" class="form-container">
        <div class="form-group">
            <label for="subject_code">Subject Code</label>
            <input type="text" id="subject_code" name="subject_code" placeholder="Enter Subject Code" value="<?php echo htmlspecialchars($subject['subject_code']); ?>" />
        </div>
        <div class="form-group">
            <label for="subject_name">Subject Name <span style="color:red;">*</span></label>
            <input type="text" id="subject_name" name="subject_name" placeholder="Enter Subject Name" value="<?php echo htmlspecialchars($subject['subject_name']); ?>" required />
        </div>
        <div class="form-group">
            <label for="course_id">Course <span style="color:red;">*</span></label>
            <select id="course_id" name="course_id" required>
                <option value="">Select Course</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?php echo $course['id']; ?>" <?php echo ($course['id'] == $subject['course_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($course['course_name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="semester">Semester</label>
            <input type="text" id="semester" name="semester" placeholder="Enter Semester" value="<?php echo htmlspecialchars($subject['semester']); ?>" />
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="Active" <?php echo ($subject['status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
                <option value="Inactive" <?php echo ($subject['status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Subject</button>
        <a href="course_view_updated.php?id=<?php echo $subject['course_id']; ?>" class="btn btn-outline">Cancel</a>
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

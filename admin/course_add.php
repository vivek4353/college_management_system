<?php
$page_title = "Add New Course";
include 'header.php';
include 'sidebar.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input
    $course_code = sanitize($_POST['course_code']);
    $course_name = sanitize($_POST['course_name']);
    $department = sanitize($_POST['department']);
    $duration_years = sanitize($_POST['duration_years']);
    $total_semesters = sanitize($_POST['total_semesters']);
    $description = sanitize($_POST['description']);
    $status = sanitize($_POST['status']);

    // Insert into database
    $sql = "INSERT INTO courses (course_code, course_name, department, duration_years, total_semesters, description, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $course_code, $course_name, $department, $duration_years, $total_semesters, $description, $status);

    if ($stmt->execute()) {
        $success = "Course added successfully!";
        // Clear form fields
        $_POST = [];
    } else {
        $error = "Error adding course: " . $conn->error;
    }
    $stmt->close();
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Add New Course</h2>
        <p>Fill in the details to add a new course.</p>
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
            <h4>Course Information</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="courseCode">Course Code *</label>
                    <input type="text" class="form-control" id="courseCode" name="course_code" value="<?php echo htmlspecialchars($_POST['course_code'] ?? ''); ?>" required placeholder="e.g., BSC-CS, MCA">
                </div>
                <div class="form-group">
                    <label for="courseName">Course Name *</label>
                    <input type="text" class="form-control" id="courseName" name="course_name" value="<?php echo htmlspecialchars($_POST['course_name'] ?? ''); ?>" required placeholder="e.g., Bachelor of Science in Computer Science">
                </div>
                <div class="form-group">
                    <label for="department">Department *</label>
                    <select class="form-control" id="department" name="department" required>
                        <option value="">Select Department</option>
                        <option value="Computer Science" <?php echo (($_POST['department'] ?? '') == 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                        <option value="Business Administration" <?php echo (($_POST['department'] ?? '') == 'Business Administration') ? 'selected' : ''; ?>>Business Administration</option>
                        <option value="Commerce" <?php echo (($_POST['department'] ?? '') == 'Commerce') ? 'selected' : ''; ?>>Commerce</option>
                        <option value="Arts" <?php echo (($_POST['department'] ?? '') == 'Arts') ? 'selected' : ''; ?>>Arts</option>
                        <option value="Mathematics" <?php echo (($_POST['department'] ?? '') == 'Mathematics') ? 'selected' : ''; ?>>Mathematics</option>
                        <option value="Science" <?php echo (($_POST['department'] ?? '') == 'Science') ? 'selected' : ''; ?>>Science</option>
                        <option value="Pharmacy" <?php echo (($_POST['department'] ?? '') == 'Pharmacy') ? 'selected' : ''; ?>>Pharmacy</option>
                        <option value="Engineering" <?php echo (($_POST['department'] ?? '') == 'Engineering') ? 'selected' : ''; ?>>Engineering</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="durationYears">Duration (Years) *</label>
                    <select class="form-control" id="durationYears" name="duration_years" required>
                        <option value="">Select Duration</option>
                        <option value="1" <?php echo (($_POST['duration_years'] ?? '') == '1') ? 'selected' : ''; ?>>1 Year</option>
                        <option value="2" <?php echo (($_POST['duration_years'] ?? '') == '2') ? 'selected' : ''; ?>>2 Years</option>
                        <option value="3" <?php echo (($_POST['duration_years'] ?? '') == '3') ? 'selected' : ''; ?>>3 Years</option>
                        <option value="4" <?php echo (($_POST['duration_years'] ?? '') == '4') ? 'selected' : ''; ?>>4 Years</option>
                        <option value="5" <?php echo (($_POST['duration_years'] ?? '') == '5') ? 'selected' : ''; ?>>5 Years</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="totalSemesters">Total Semesters *</label>
                    <select class="form-control" id="totalSemesters" name="total_semesters" required>
                        <option value="">Select Semesters</option>
                        <option value="2" <?php echo (($_POST['total_semesters'] ?? '') == '2') ? 'selected' : ''; ?>>2 Semesters</option>
                        <option value="4" <?php echo (($_POST['total_semesters'] ?? '') == '4') ? 'selected' : ''; ?>>4 Semesters</option>
                        <option value="6" <?php echo (($_POST['total_semesters'] ?? '') == '6') ? 'selected' : ''; ?>>6 Semesters</option>
                        <option value="8" <?php echo (($_POST['total_semesters'] ?? '') == '8') ? 'selected' : ''; ?>>8 Semesters</option>
                        <option value="10" <?php echo (($_POST['total_semesters'] ?? '') == '10') ? 'selected' : ''; ?>>10 Semesters</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="Active" <?php echo (($_POST['status'] ?? '') == 'Active') ? 'selected' : ''; ?>>Active</option>
                        <option value="Inactive" <?php echo (($_POST['status'] ?? '') == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="description">Course Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">Add Course</button>
            <a href="courses.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">Back to List</a>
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

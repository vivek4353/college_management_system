<?php
$page_title = "View Course";
include 'header.php';
include 'sidebar.php';

// Get course ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: courses.php");
    exit();
}

// Fetch course data
$sql = "SELECT * FROM courses WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: courses.php");
    exit();
}

$course = $result->fetch_assoc();
$stmt->close();

// Fetch subjects for this course
$subjects_sql = "SELECT * FROM subjects WHERE course_id = ? AND status = 'Active' ORDER BY semester, subject_code";
$subjects_stmt = $conn->prepare($subjects_sql);
$subjects_stmt->bind_param("i", $id);
$subjects_stmt->execute();
$subjects_result = $subjects_stmt->get_result();
$subjects = [];
while ($row = $subjects_result->fetch_assoc()) {
    $subjects[] = $row;
}
$subjects_stmt->close();
?>

<main class="main-content">
    <div class="page-header">
        <h2>Course Details</h2>
        <p>View complete information for <?php echo htmlspecialchars($course['course_name']); ?></p>
    </div>

    <div class="data-table" style="padding: 25px;">
        <div class="course-details">
            <div class="course-header">
                <div class="course-avatar">
                    <i class="fas fa-graduation-cap" style="font-size: 48px; color: var(--primary-color);"></i>
                </div>
                <div class="course-info">
                    <h3><?php echo htmlspecialchars($course['course_name']); ?></h3>
                    <p><strong>Course Code:</strong> <?php echo htmlspecialchars($course['course_code']); ?></p>
                    <p><strong>Department:</strong> <?php echo htmlspecialchars($course['department']); ?></p>
                    <p><strong>Duration:</strong> <?php echo htmlspecialchars($course['duration_years']); ?> Years (<?php echo htmlspecialchars($course['total_semesters']); ?> Semesters)</p>
                </div>
            </div>

            <div class="course-sections">
                <div class="course-section">
                    <h4>Course Information</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Course Code:</span>
                            <span class="info-value"><?php echo htmlspecialchars($course['course_code']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Course Name:</span>
                            <span class="info-value"><?php echo htmlspecialchars($course['course_name']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Department:</span>
                            <span class="info-value"><?php echo htmlspecialchars($course['department']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Duration:</span>
                            <span class="info-value"><?php echo htmlspecialchars($course['duration_years']); ?> Years</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Total Semesters:</span>
                            <span class="info-value"><?php echo htmlspecialchars($course['total_semesters']); ?> Semesters</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status:</span>
                            <span class="info-value">
                                <span class="status-badge <?php echo strtolower($course['status']); ?>">
                                    <?php echo htmlspecialchars($course['status']); ?>
                                </span>
                            </span>
                        </div>
                        <div class="info-item" style="grid-column: 1 / -1;">
                            <span class="info-label">Description:</span>
                            <span class="info-value"><?php echo htmlspecialchars($course['description'] ?: 'No description available'); ?></span>
                        </div>
                    </div>
                </div>

                <div class="course-section">
                    <div class="section-header">
                        <h4>Subjects</h4>
                        <a href="subject_add.php?course_id=<?php echo $course['id']; ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Add Subject
                        </a>
                    </div>
                    <?php if (count($subjects) === 0): ?>
                        <p>No subjects added yet.</p>
                    <?php else: ?>
                        <div class="subjects-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Subject Code</th>
                                        <th>Subject Name</th>
                                        <th>Semester</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($subjects as $subject): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($subject['subject_code']); ?></td>
                                            <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                                            <td><?php echo htmlspecialchars($subject['semester']); ?></td>
                                            <td>
                                                <span class="status-badge <?php echo strtolower($subject['status']); ?>">
                                                    <?php echo htmlspecialchars($subject['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="subject_edit.php?id=<?php echo $subject['id']; ?>" class="btn btn-sm btn-outline" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="subject_delete.php?id=<?php echo $subject['id']; ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this subject?');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
            <a href="course_edit.php?id=<?php echo $course['id']; ?>" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px; margin-right: 10px;">Edit Course</a>
            <a href="courses.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px;">Back to List</a>
        </div>
    </div>
</main>

<style>
    .course-details {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }
    .course-header {
        display: flex;
        align-items: center;
        gap: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    .course-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid var(--primary-color);
    }
    .course-info h3 {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 10px;
        color: var(--dark-color);
    }
    .course-info p {
        margin-bottom: 5px;
        font-size: 14px;
    }
    .course-sections {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .course-section {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
    }
    .course-section h4 {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 15px;
        color: var(--dark-color);
        padding-bottom: 8px;
        border-bottom: 1px solid #ddd;
    }
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 1px solid #ddd;
    }
    .section-header h4 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: var(--dark-color);
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 15px;
    }
    .info-item {
        display: flex;
        flex-direction: column;
    }
    .info-label {
        font-size: 12px;
        color: var(--secondary-color);
        margin-bottom: 3px;
    }
    .info-value {
        font-size: 14px;
        font-weight: 500;
        color: var(--dark-color);
    }
    .status-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
    }
    .status-badge.active {
        background-color: #d4edda;
        color: #155724;
    }
    .status-badge.inactive {
        background-color: #f8d7da;
        color: #721c24;
    }
    .subjects-table table {
        width: 100%;
        border-collapse: collapse;
    }
    .subjects-table th, .subjects-table td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    .subjects-table th {
        background-color: #f1f1f1;
        font-weight: 600;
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
    .btn-danger {
        background-color: var(--danger-color);
        color: white;
    }
    .btn-danger:hover {
        background-color: #c82333;
    }
    .btn-sm {
        padding: 6px 10px;
        font-size: 12px;
    }
</style>

<?php
$page_title = "View Subject";
include 'header.php';
include 'sidebar.php';

// Get subject ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: courses.php");
    exit();
}

// Fetch subject data
$sql = "SELECT s.*, c.course_name, f.first_name, f.last_name FROM subjects s LEFT JOIN courses c ON s.course_id = c.id LEFT JOIN faculty f ON s.faculty_id = f.id WHERE s.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: courses.php");
    exit();
}

$subject = $result->fetch_assoc();
$stmt->close();
?>

<main class="main-content">
    <div class="page-header">
        <h2>Subject Details</h2>
        <p>View complete information for <?php echo htmlspecialchars($subject['subject_name']); ?></p>
    </div>

    <div class="data-table" style="padding: 25px;">
        <div class="subject-details">
            <div class="subject-header">
                <div class="subject-avatar">
                    <i class="fas fa-book" style="font-size: 48px; color: var(--primary-color);"></i>
                </div>
                <div class="subject-info">
                    <h3><?php echo htmlspecialchars($subject['subject_name']); ?></h3>
                    <p><strong>Subject Code:</strong> <?php echo htmlspecialchars($subject['subject_code'] ?: 'N/A'); ?></p>
                    <p><strong>Course:</strong> <?php echo htmlspecialchars($subject['course_name']); ?></p>
                    <p><strong>Faculty:</strong> <?php echo htmlspecialchars(($subject['first_name'] && $subject['last_name']) ? $subject['first_name'] . ' ' . $subject['last_name'] : 'Not Assigned'); ?></p>
                </div>
            </div>

            <div class="subject-sections">
                <div class="subject-section">
                    <h4>Subject Information</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Subject Code:</span>
                            <span class="info-value"><?php echo htmlspecialchars($subject['subject_code'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Subject Name:</span>
                            <span class="info-value"><?php echo htmlspecialchars($subject['subject_name']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Assigned Course:</span>
                            <span class="info-value"><?php echo htmlspecialchars($subject['course_name']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Assigned Faculty:</span>
                            <span class="info-value"><?php echo htmlspecialchars(($subject['first_name'] && $subject['last_name']) ? $subject['first_name'] . ' ' . $subject['last_name'] : 'Not Assigned'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Semester:</span>
                            <span class="info-value"><?php echo htmlspecialchars($subject['semester'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status:</span>
                            <span class="info-value">
                                <span class="status-badge <?php echo strtolower($subject['status']); ?>">
                                    <?php echo htmlspecialchars($subject['status']); ?>
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
            <a href="subject_edit.php?id=<?php echo $subject['id']; ?>" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px; margin-right: 10px;">Edit Subject</a>
            <a href="courses.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px;">Back to Courses</a>
        </div>
    </div>
</main>

<style>
    .subject-details {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }
    .subject-header {
        display: flex;
        align-items: center;
        gap: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    .subject-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid var(--primary-color);
    }
    .subject-info h3 {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 10px;
        color: var(--dark-color);
    }
    .subject-info p {
        margin-bottom: 5px;
        font-size: 14px;
    }
    .subject-sections {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .subject-section {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
    }
    .subject-section h4 {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 15px;
        color: var(--dark-color);
        padding-bottom: 8px;
        border-bottom: 1px solid #ddd;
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

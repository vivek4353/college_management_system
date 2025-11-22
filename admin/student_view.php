<?php
$page_title = "View Student";
include 'header.php';
include 'sidebar.php';

// Get student ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: student.php");
    exit();
}

// Fetch student data
$sql = "SELECT * FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: student.php");
    exit();
}

$student = $result->fetch_assoc();
$stmt->close();
?>

<main class="main-content">
    <div class="page-header">
        <h2>Student Details</h2>
        <p>View complete information for <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></p>
    </div>

    <div class="data-table" style="padding: 25px;">
        <div class="student-details">
            <div class="student-header">
                <div class="student-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="student-info">
                    <h3><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['middle_name'] . ' ' . $student['last_name']); ?></h3>
                    <p><strong>Roll Number:</strong> <?php echo htmlspecialchars($student['roll_number']); ?></p>
                    <p><strong>Student ID:</strong> <?php echo htmlspecialchars($student['student_id']); ?></p>
                    <p><strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?></p>
                    <p><strong>Year:</strong> <?php echo htmlspecialchars($student['year']); ?></p>
                </div>
            </div>

            <div class="student-sections">
                <div class="student-section">
                    <h4>Personal Information</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Date of Birth:</span>
                            <span class="info-value"><?php echo date('d/m/Y', strtotime($student['dob'])); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Gender:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['gender']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Blood Group:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['blood_group'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Nationality:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['nationality']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Caste/Category:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['caste'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Religion:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['religion'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Aadhar Number:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['aadhar'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Phone:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['phone']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['email']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Emergency Contact:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['emergency_contact'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Guardian Name:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['guardian_name'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Guardian Contact:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['guardian_contact'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item" style="grid-column: 1 / -1;">
                            <span class="info-label">Address:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['address'] ?: 'N/A'); ?></span>
                        </div>
                    </div>
                </div>

                <div class="student-section">
                    <h4>Academic Information</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Admission Date:</span>
                            <span class="info-value"><?php echo date('d/m/Y', strtotime($student['admission_date'])); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Department:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['department']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Semester:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['semester']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Class:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['class'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Batch:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['batch'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Admission Type:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['admission_type']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Admission No:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['admission_no'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Previous School:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['previous_school'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Previous Qualification:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['previous_qualification'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Previous Marks:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['previous_marks'] ?: 'N/A'); ?>%</span>
                        </div>
                    </div>
                </div>

                <div class="student-section">
                    <h4>Other Information</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Hostel Required:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['hostel']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Transport Facility:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['transport'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Library ID:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['library_id'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Sports Participation:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['sports']); ?> <?php echo $student['sports'] === 'Yes' ? '(' . htmlspecialchars($student['sports_details']) . ')' : ''; ?></span>
                        </div>
                        <div class="info-item" style="grid-column: 1 / -1;">
                            <span class="info-label">Extracurricular Activities:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['extracurricular'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item" style="grid-column: 1 / -1;">
                            <span class="info-label">Medical History:</span>
                            <span class="info-value"><?php echo htmlspecialchars($student['medical_history'] ?: 'None'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
            <a href="student_edit.php?id=<?php echo $student['id']; ?>" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px; margin-right: 10px;">Edit Student</a>
            <a href="student.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px;">Back to List</a>
        </div>
    </div>
</main>

<style>
    .student-details {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }
    .student-header {
        display: flex;
        align-items: center;
        gap: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    .student-avatar i {
        font-size: 80px;
        color: var(--primary-color);
        background: #f8f9fa;
        border-radius: 50%;
        width: 100px;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid var(--primary-color);
    }
    .student-info h3 {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 10px;
        color: var(--dark-color);
    }
    .student-info p {
        margin-bottom: 5px;
        font-size: 14px;
    }
    .student-sections {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .student-section {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
    }
    .student-section h4 {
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


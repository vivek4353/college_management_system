<?php
$page_title = "Edit Student";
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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input
    $roll_number = sanitize($_POST['roll_number']);
    $first_name = sanitize($_POST['first_name']);
    $middle_name = sanitize($_POST['middle_name']);
    $last_name = sanitize($_POST['last_name']);
    $gender = sanitize($_POST['gender']);
    $dob = sanitize($_POST['dob']);
    $blood_group = sanitize($_POST['blood_group']);
    $nationality = sanitize($_POST['nationality']);
    $caste = sanitize($_POST['caste']);
    $religion = sanitize($_POST['religion']);
    $aadhar = sanitize($_POST['aadhar']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $address = sanitize($_POST['address']);
    $emergency_contact = sanitize($_POST['emergency_contact']);
    $guardian_name = sanitize($_POST['guardian_name']);
    $guardian_contact = sanitize($_POST['guardian_contact']);
    $admission_date = sanitize($_POST['admission_date']);
    $course = sanitize($_POST['course']);
    $department = sanitize($_POST['department']);
    $year = sanitize($_POST['year']);
    $semester = sanitize($_POST['semester']);
    $class = sanitize($_POST['class']);
    $batch = sanitize($_POST['batch']);
    $admission_type = sanitize($_POST['admission_type']);
    $admission_no = sanitize($_POST['admission_no']);
    $previous_school = sanitize($_POST['previous_school']);
    $previous_qualification = sanitize($_POST['previous_qualification']);
    $previous_marks = sanitize($_POST['previous_marks']);
    $hostel = sanitize($_POST['hostel']);
    $transport = sanitize($_POST['transport']);
    $library_id = sanitize($_POST['library_id']);
    $sports = sanitize($_POST['sports']);
    $sports_details = sanitize($_POST['sports_details']);
    $extracurricular = sanitize($_POST['extracurricular']);
    $medical_history = sanitize($_POST['medical_history']);

    // Update database
    $sql = "UPDATE students SET
        roll_number = ?, first_name = ?, middle_name = ?, last_name = ?, gender = ?, dob = ?, blood_group = ?,
        nationality = ?, caste = ?, religion = ?, aadhar = ?, phone = ?, email = ?, address = ?, emergency_contact = ?,
        guardian_name = ?, guardian_contact = ?, admission_date = ?, course = ?, department = ?, year = ?, semester = ?,
        class = ?, batch = ?, admission_type = ?, admission_no = ?, previous_school = ?, previous_qualification = ?,
        previous_marks = ?, hostel = ?, transport = ?, library_id = ?, sports = ?, sports_details = ?, extracurricular = ?,
        medical_history = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssssssssssssssssssssssssssssssssi",
        $roll_number, $first_name, $middle_name, $last_name, $gender, $dob, $blood_group,
        $nationality, $caste, $religion, $aadhar, $phone, $email, $address, $emergency_contact,
        $guardian_name, $guardian_contact, $admission_date, $course, $department, $year, $semester,
        $class, $batch, $admission_type, $admission_no, $previous_school, $previous_qualification,
        $previous_marks, $hostel, $transport, $library_id, $sports, $sports_details, $extracurricular,
        $medical_history, $id
    );

    if ($stmt->execute()) {
        $success = "Student updated successfully!";
        // Refresh student data
        $sql = "SELECT * FROM students WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $student = $result->fetch_assoc();
        $stmt->close();
    } else {
        $error = "Error updating student: " . $conn->error;
    }
    $stmt->close();
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Edit Student</h2>
        <p>Update information for <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></p>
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
        <!-- Personal Information -->
        <div class="form-section">
            <h4>Personal Information</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="studentId">Student ID</label>
                    <input type="text" class="form-control" id="studentId" value="<?php echo htmlspecialchars($student['student_id']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="rollNumber">Roll Number *</label>
                    <input type="text" class="form-control" id="rollNumber" name="roll_number" value="<?php echo htmlspecialchars($student['roll_number']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="firstName">First Name *</label>
                    <input type="text" class="form-control" id="firstName" name="first_name" value="<?php echo htmlspecialchars($student['first_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="lastName">Last Name *</label>
                    <input type="text" class="form-control" id="lastName" name="last_name" value="<?php echo htmlspecialchars($student['last_name']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="dob">Date of Birth *</label>
                    <input type="date" class="form-control" id="dob" name="dob" value="<?php echo htmlspecialchars($student['dob']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="gender">Gender *</label>
                    <select class="form-control" id="gender" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male" <?php echo $student['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo $student['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo $student['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="bloodGroup">Blood Group</label>
                    <select class="form-control" id="bloodGroup" name="blood_group">
                        <option value="">Select Blood Group</option>
                        <option value="A+" <?php echo $student['blood_group'] == 'A+' ? 'selected' : ''; ?>>A+</option>
                        <option value="A-" <?php echo $student['blood_group'] == 'A-' ? 'selected' : ''; ?>>A-</option>
                        <option value="B+" <?php echo $student['blood_group'] == 'B+' ? 'selected' : ''; ?>>B+</option>
                        <option value="B-" <?php echo $student['blood_group'] == 'B-' ? 'selected' : ''; ?>>B-</option>
                        <option value="AB+" <?php echo $student['blood_group'] == 'AB+' ? 'selected' : ''; ?>>AB+</option>
                        <option value="AB-" <?php echo $student['blood_group'] == 'AB-' ? 'selected' : ''; ?>>AB-</option>
                        <option value="O+" <?php echo $student['blood_group'] == 'O+' ? 'selected' : ''; ?>>O+</option>
                        <option value="O-" <?php echo $student['blood_group'] == 'O-' ? 'selected' : ''; ?>>O-</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="nationality">Nationality</label>
                    <input type="text" class="form-control" id="nationality" name="nationality" value="<?php echo htmlspecialchars($student['nationality']); ?>">
                </div>
                <div class="form-group">
                    <label for="caste">Caste / Category</label>
                    <select class="form-control" id="caste" name="caste">
                        <option value="">Select Category</option>
                        <option value="Open" <?php echo $student['caste'] == 'Open' ? 'selected' : ''; ?>>Open</option>
                        <option value="OBC" <?php echo $student['caste'] == 'OBC' ? 'selected' : ''; ?>>OBC</option>
                        <option value="SC" <?php echo $student['caste'] == 'SC' ? 'selected' : ''; ?>>SC</option>
                        <option value="ST" <?php echo $student['caste'] == 'ST' ? 'selected' : ''; ?>>ST</option>
                        <option value="NT" <?php echo $student['caste'] == 'NT' ? 'selected' : ''; ?>>NT</option>
                        <option value="Other" <?php echo $student['caste'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="religion">Religion</label>
                    <input type="text" class="form-control" id="religion" name="religion" value="<?php echo htmlspecialchars($student['religion']); ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="aadhar">Aadhar Number</label>
                    <input type="text" class="form-control" id="aadhar" name="aadhar" value="<?php echo htmlspecialchars($student['aadhar']); ?>" pattern="[0-9]{12}" maxlength="12">
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($student['phone']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email ID *</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="address">Address</label>
                    <textarea class="form-control" id="address" name="address" rows="2"><?php echo htmlspecialchars($student['address']); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Academic Information -->
        <div class="form-section">
            <h4>Academic Information</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="admissionDate">Admission Date *</label>
                    <input type="date" class="form-control" id="admissionDate" name="admission_date" value="<?php echo htmlspecialchars($student['admission_date']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="course">Course *</label>
                    <select class="form-control" id="course" name="course" required>
                        <option value="">Select Course</option>
                        <option value="Machanical Engineering" <?php echo $student['course'] == 'Machanical Engineering' ? 'selected' : ''; ?>>Machanical Engineering</option>
                        <option value="Bachelor of Science in Biotechnology" <?php echo $student['course'] == 'Bachelor of Science in Biotechnology' ? 'selected' : ''; ?>>Bachelor of Science in Biotechnology</option>
                        <option value="Diploma in Pharmacy" <?php echo $student['course'] == 'Diploma in Pharmacy' ? 'selected' : ''; ?>>Diploma in Pharmacy</option>
                        <option value="Bachelor of Science in Mathematics" <?php echo $student['course'] == 'Bachelor of Science in Mathematics' ? 'selected' : ''; ?>>Bachelor of Science in Mathematics</option>
                        <option value="Bachelor of Arts" <?php echo $student['course'] == 'Bachelor of Arts' ? 'selected' : ''; ?>>Bachelor of Arts</option>
                        <option value="Bachelor of Commerce" <?php echo $student['course'] == 'Bachelor of Commerce' ? 'selected' : ''; ?>>Bachelor of Commerce</option>
                        <option value="Bachelor of Business Administration (CA)" <?php echo $student['course'] == 'Bachelor of Business Administration (CA)' ? 'selected' : ''; ?>>Bachelor of Business Administration (CA)</option>
                        <option value="Bachelor of Computer Science" <?php echo $student['course'] =='Bachelor of Computer Science' ? 'selected' : ''; ?>>Bachelor of Computer Science</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="department">Department *</label>
                    <select class="form-control" id="department" name="department" required>
                        <option value="">Select Department</option>
                        <option value="Science" <?php echo $student['department'] == 'Science' ? 'selected' : ''; ?>>Science</option>
                        <option value="Commerce" <?php echo $student['department'] == 'Commerce' ? 'selected' : ''; ?>>Commerce</option>
                        <option value="Arts" <?php echo $student['department'] == 'Arts' ? 'selected' : ''; ?>>Arts</option>
                        <option value="Engineering" <?php echo $student['department'] == 'Engineering' ? 'selected' : ''; ?>>Engineering</option>
                        <option value="Pharmacy" <?php echo $student['department'] == 'Pharmacy' ? 'selected' : ''; ?>>Pharmacy</option>
                        <option value="Mathematics" <?php echo $student['department'] == 'Mathematics' ? 'selected' : ''; ?>>Mathematics</option>
                        <option value="Business Administration" <?php echo $student['department'] == 'Business Administration' ? 'selected' : ''; ?>>Business Administration</option>
                        <option value="Computer Science" <?php echo $student['department'] == 'Computer Science' ? 'selected' : ''; ?>>Computer Science</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="year">Year *</label>
                    <select class="form-control" id="year" name="year" required>
                        <option value="">Select Year</option>
                        <option value="1st Year" <?php echo $student['year'] == '1st Year' ? 'selected' : ''; ?>>1st Year</option>
                        <option value="2nd Year" <?php echo $student['year'] == '2nd Year' ? 'selected' : ''; ?>>2nd Year</option>
                        <option value="3rd Year" <?php echo $student['year'] == '3rd Year' ? 'selected' : ''; ?>>3rd Year</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="semester">Semester *</label>
                    <select class="form-control" id="semester" name="semester" required>
                        <option value="">Select Semester</option>
                        <option value="I" <?php echo $student['semester'] == '1st' ? 'selected' : ''; ?>>1st</option>
                        <option value="II" <?php echo $student['semester'] == '2nd' ? 'selected' : ''; ?>>2nd</option>
                        <option value="III" <?php echo $student['semester'] == '3rd' ? 'selected' : ''; ?>>3rd</option>
                        <option value="IV" <?php echo $student['semester'] == '4th' ? 'selected' : ''; ?>>4th</option>
                        <option value="V" <?php echo $student['semester'] == '5th' ? 'selected' : ''; ?>>5th</option>
                        <option value="VI" <?php echo $student['semester'] == '6th' ? 'selected' : ''; ?>>6th</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="class">Class / Division</label>
                    <input type="text" class="form-control" id="class" name="class" value="<?php echo htmlspecialchars($student['class']); ?>" placeholder="e.g., FY, SY, TY">
                </div>
            </div>
            <div class="form-row">>
                <div class="form-group">
                    <label for="admissionType">Admission Type</label>
                    <select class="form-control" id="admissionType" name="admission_type">
                        <option value="Regular" <?php echo $student['admission_type'] == 'Regular' ? 'selected' : ''; ?>>Regular</option>
                        <option value="Management Quota" <?php echo $student['admission_type'] == 'Management Quota' ? 'selected' : ''; ?>>Management Quota</option>
                        <option value="Scholarship" <?php echo $student['admission_type'] == 'Scholarship' ? 'selected' : ''; ?>>Scholarship</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="admissionNo">Admission No.</label>
                    <input type="text" class="form-control" id="admissionNo" name="admission_no" value="<?php echo htmlspecialchars($student['admission_no']); ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="previousSchool">Previous School / College</label>
                    <input type="text" class="form-control" id="previousSchool" name="previous_school" value="<?php echo htmlspecialchars($student['previous_school']); ?>">
                </div>
                <div class="form-group">
                    <label for="previousQualification">Previous Qualification</label>
                    <input type="text" class="form-control" id="previousQualification" name="previous_qualification" value="<?php echo htmlspecialchars($student['previous_qualification']); ?>">
                </div>
                <div class="form-group">
                    <label for="previousMarks">Marks in Previous Exam (%)</label>
                    <input type="number" class="form-control" id="previousMarks" name="previous_marks" value="<?php echo htmlspecialchars($student['previous_marks']); ?>" min="0" max="100" step="0.01">
                </div>
            </div>
        </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">Update Student</button>
            <a href="student_view.php?id=<?php echo $student['id']; ?>" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">View Details</a>
            <a href="student.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">Back to List</a>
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


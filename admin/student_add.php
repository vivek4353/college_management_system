<?php
$page_title = "Add Student";
include 'header.php';
include 'sidebar.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Generate unique student_id
    $result = $conn->query("SELECT MAX(CAST(SUBSTRING(student_id, 4) AS UNSIGNED)) AS max_id FROM students");
    $row = $result->fetch_assoc();
    $max_id = $row['max_id'] ?? 0;
    $new_id_num = $max_id + 1;
    $student_id = 'STU' . str_pad($new_id_num, 3, '0', STR_PAD_LEFT);

    // Sanitize and validate input
    $roll_number = sanitize($_POST['roll_number']);
    $first_name = sanitize($_POST['first_name']);
    $middle_name = isset($_POST['middle_name']) ? sanitize($_POST['middle_name']) : '';
    $last_name = sanitize($_POST['last_name']);
    $gender = sanitize($_POST['gender']);
    $dob = sanitize($_POST['dob']);
    $blood_group = isset($_POST['blood_group']) ? sanitize($_POST['blood_group']) : '';
    $nationality = isset($_POST['nationality']) ? sanitize($_POST['nationality']) : 'Indian';
    $caste = isset($_POST['caste']) ? sanitize($_POST['caste']) : '';
    $religion = isset($_POST['religion']) ? sanitize($_POST['religion']) : '';
    $aadhar = isset($_POST['aadhar']) ? sanitize($_POST['aadhar']) : '';
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $address = isset($_POST['address']) ? sanitize($_POST['address']) : '';
    $emergency_contact = isset($_POST['emergency_contact']) ? sanitize($_POST['emergency_contact']) : '';
    $guardian_name = isset($_POST['guardian_name']) ? sanitize($_POST['guardian_name']) : '';
    $guardian_contact = isset($_POST['guardian_contact']) ? sanitize($_POST['guardian_contact']) : '';
    $admission_date = sanitize($_POST['admission_date']);
    $course = sanitize($_POST['course']);
    $department = sanitize($_POST['department']);
    $year = sanitize($_POST['year']);
    $semester = sanitize($_POST['semester']);
    $class = isset($_POST['class']) ? sanitize($_POST['class']) : '';
    $batch = isset($_POST['batch']) ? sanitize($_POST['batch']) : '';
    $admission_type = isset($_POST['admission_type']) ? sanitize($_POST['admission_type']) : 'Regular';
    $admission_no = isset($_POST['admission_no']) ? sanitize($_POST['admission_no']) : '';
    $previous_school = isset($_POST['previous_school']) ? sanitize($_POST['previous_school']) : '';
    $previous_qualification = isset($_POST['previous_qualification']) ? sanitize($_POST['previous_qualification']) : '';
    $previous_marks = isset($_POST['previous_marks']) ? sanitize($_POST['previous_marks']) : '';
    $hostel = isset($_POST['hostel']) ? sanitize($_POST['hostel']) : 'No';
    $transport = isset($_POST['transport']) ? sanitize($_POST['transport']) : '';
    $library_id = isset($_POST['library_id']) ? sanitize($_POST['library_id']) : '';
    $sports = isset($_POST['sports']) ? sanitize($_POST['sports']) : 'No';
    $sports_details = isset($_POST['sports_details']) ? sanitize($_POST['sports_details']) : '';
    $extracurricular = isset($_POST['extracurricular']) ? sanitize($_POST['extracurricular']) : '';
    $medical_history = isset($_POST['medical_history']) ? sanitize($_POST['medical_history']) : '';

    // Insert into database
    $sql = "INSERT INTO students (
        student_id, roll_number, first_name, middle_name, last_name, gender, dob, blood_group,
        nationality, caste, religion, aadhar, phone, email, address, emergency_contact,
        guardian_name, guardian_contact, admission_date, course, department, year, semester,
        class, batch, admission_type, admission_no, previous_school, previous_qualification,
        previous_marks, hostel, transport, library_id, sports, sports_details, extracurricular,
        medical_history
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssssssssssssssssssssssssssssssssss",
        $student_id, $roll_number, $first_name, $middle_name, $last_name, $gender, $dob, $blood_group,
        $nationality, $caste, $religion, $aadhar, $phone, $email, $address, $emergency_contact,
        $guardian_name, $guardian_contact, $admission_date, $course, $department, $year, $semester,
        $class, $batch, $admission_type, $admission_no, $previous_school, $previous_qualification,
        $previous_marks, $hostel, $transport, $library_id, $sports, $sports_details, $extracurricular,
        $medical_history
    );

    if ($stmt->execute()) {
        $success = "Student added successfully!";
        // Redirect to student list
        header("Location: student.php?success=1");
        exit();
    } else {
        $error = "Error adding student: " . $conn->error . " - " . $stmt->error;
    }
    $stmt->close();
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Add New Student</h2>
        <p>Enter student information to add them to the system.</p>
    </div>

    <?php if (isset($error)): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="data-table" style="padding: 25px;">
        <!-- Personal Information -->
        <div class="form-section">
            <h4>Personal Information</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="studentId">Student ID</label>
                    <input type="text" class="form-control" id="studentId" name="student_id" readonly>
                </div>
                <div class="form-group">
                    <label for="rollNumber">Roll Number *</label>
                    <input type="text" class="form-control" id="rollNumber" name="roll_number" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="firstName">First Name *</label>
                    <input type="text" class="form-control" id="firstName" name="first_name" required>
                </div>
                <div class="form-group">
                    <label for="middleName">Middle Name</label>
                    <input type="text" class="form-control" id="middleName" name="middle_name">
                </div>
                <div class="form-group">
                    <label for="lastName">Last Name *</label>
                    <input type="text" class="form-control" id="lastName" name="last_name" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="dob">Date of Birth *</label>
                    <input type="date" class="form-control" id="dob" name="dob" required>
                </div>
                <div class="form-group">
                    <label for="gender">Gender *</label>
                    <select class="form-control" id="gender" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="bloodGroup">Blood Group</label>
                    <select class="form-control" id="bloodGroup" name="blood_group">
                        <option value="">Select Blood Group</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="nationality">Nationality</label>
                    <input type="text" class="form-control" id="nationality" name="nationality" value="Indian">
                </div>
                <div class="form-group">
                    <label for="caste">Caste / Category</label>
                    <select class="form-control" id="caste" name="caste">
                        <option value="">Select Category</option>
                        <option value="Open">Open</option>
                        <option value="OBC">OBC</option>
                        <option value="SC">SC</option>
                        <option value="ST">ST</option>
                        <option value="NT">NT</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="religion">Religion</label>
                    <input type="text" class="form-control" id="religion" name="religion">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="aadhar">Aadhar Number</label>
                    <input type="text" class="form-control" id="aadhar" name="aadhar" pattern="[0-9]{12}" maxlength="12">
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" class="form-control" id="phone" name="phone" required>
                </div>
                <div class="form-group">
                    <label for="email">Email ID *</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="emergencyContact">Emergency Contact Number</label>
                    <input type="tel" class="form-control" id="emergencyContact" name="emergency_contact">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="address">Address</label>
                    <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                </div>
            </div>
        </div>

        <!-- Academic Information -->
        <div class="form-section">
            <h4>Academic Information</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="admissionDate">Admission Date *</label>
                    <input type="date" class="form-control" id="admissionDate" name="admission_date" required>
                </div>
                <div class="form-group">
                    <label for="course">Course *</label>
                    <select class="form-control" id="course" name="course" required>
                        <option value="">Select Course</option>
                        <option value="Mechanical Engineering">Mechanical Engineering</option>
                        <option value="Bachlor of Science in Biotechology">Bachlor of Science in Biotechology</option>
                        <option value= "Bachlor of Science in Physics">Bachlor of Science in Physics</option>
                        <option value="Deploma in Pharmacy">Deploma in Pharmacy</option>
                        <option value="Bachlor of Science in Mathematics">Bachlor of Science in Mathematics</option>
                        <option value="Bachelor of Arts">Bachelor of Arts</option>
                        <option value="Bachelor of Commerce">Bachelor of Commerce</option>
                        <option value="Bachelor of Business Administration (CA)">Bachelor of Business Administration (CA)</option>
                        <option value="Bachelor of Computer Science">Bachelor of Computer Science</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="department">Department *</label>
                    <select class="form-control" id="department" name="department" required>
                        <option value="">Select Department</option>
                        <option value="Science">Engineering</option>
                        <option value="Commerce">Science</option>
                        <option value="Arts">Arts</option>
                        <option value="Commerce">Commerce</option>
                        <option value="Pharmacy">Pharmacy</option>
                        <option value="Mathematics">Mathematics</option>
                        <option value="Business Administration">Business Administration</option>
                        <option value="Computer Science">Computer Science</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="year">Year *</label>
                    <select class="form-control" id="year" name="year" required>
                        <option value="">Select Year</option>
                        <option value="1st Year">1st Year</option>
                        <option value="2nd Year">2nd Year</option>
                        <option value="3rd Year">3rd Year</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="semester">Semester *</label>
                    <select class="form-control" id="semester" name="semester" required>
                        <option value="">Select Semester</option>
                        <option value="1st">1st</option>
                        <option value="2nd">2nd</option>
                        <option value="3rd">3rdr</option>
                        <option value="4th">4thr</option>
                        <option value="5th">5th</option>
                        <option value="6th">6th</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="class">Class / Division</label>
                    <input type="text" class="form-control" id="class" name="class" placeholder="e.g., A, B, C, D">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="admissionType">Admission Type</label>
                    <select class="form-control" id="admissionType" name="admission_type">
                        <option value="Regular">Regular</option>
                        <option value="Management Quota">Management Quota</option>
                        <option value="Scholarship">Scholarship</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="admissionNo">Admission No.</label>
                    <input type="text" class="form-control" id="admissionNo" name="admission_no">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="previousSchool">Previous School / College</label>
                    <input type="text" class="form-control" id="previousSchool" name="previous_school">
                </div>
                <div class="form-group">
                    <label for="previousQualification">Previous Qualification</label>
                    <input type="text" class="form-control" id="previousQualification" name="previous_qualification">
                </div>
                <div class="form-group">
                    <label for="previousMarks">Marks in Previous Exam (%)</label>
                    <input type="number" class="form-control" id="previousMarks" name="previous_marks" min="0" max="100" step="0.01">
                </div>
            </div>
        </div>
        <div style="text-align: center; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">Save Student</button>
            <a href="student.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">Cancel</a>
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


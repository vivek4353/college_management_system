<?php
$page_title = "Add Faculty";
include 'header.php';
include 'sidebar.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input
    $faculty_id = 'FAC' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name = sanitize($_POST['last_name'] ?? '');
    $gender = sanitize($_POST['gender'] ?? '');
    $dob = sanitize($_POST['dob'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $department = sanitize($_POST['department'] ?? '');
    $designation = sanitize($_POST['designation'] ?? '');
    $qualification = sanitize($_POST['qualification'] ?? '');
    $experience_years = sanitize($_POST['experience_years'] ?? '');
    $joining_date = sanitize($_POST['joining_date'] ?? '');
    $salary = sanitize($_POST['salary'] ?? '');
    $status = sanitize($_POST['status'] ?? '');

    // Insert into database
    $sql = "INSERT INTO faculty (
        faculty_id, first_name, middle_name, last_name, gender, dob, phone, email, address,
        department, designation, qualification, experience_years, joining_date, salary, status
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssssssssssss",
        $faculty_id, $first_name, $middle_name, $last_name, $gender, $dob, $phone, $email, $address,
        $department, $designation, $qualification, $experience_years, $joining_date, $salary, $status
    );

    if ($stmt->execute()) {
        $success = "Faculty member added successfully!";
        header("Location: faculty.php?success=1");
        exit();
    } else {
        $error = "Error adding faculty member: " . $conn->error . " - " . $stmt->error;
        error_log("Faculty Add Error: " . $error);
        echo "<pre>" . htmlspecialchars($error) . "</pre>";
    }
    $stmt->close();
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Add New Faculty Member</h2>
        <p>Enter faculty information to add them to the system.</p>
    </div>

    <?php if (isset($error)): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" class="data-table" style="padding: 25px;">
        <div class="form-section">
            <h4>Personal Information</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="facultyId">Faculty ID</label>
                    <input type="text" class="form-control" id="facultyId" value="FAC<?php echo str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="firstName">First Name *</label>
                    <input type="text" class="form-control" id="firstName" name="first_name" required>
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
                    <label for="phone">Phone Number *</label>
                    <input type="tel" class="form-control" id="phone" name="phone" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email ID *</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="address">Address</label>
                    <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h4>Professional Information</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="designation">Designation *</label>
                    <select class="form-control" id="designation" name="designation" required>
                        <option value="">Select Designation</option>
                        <option value="Principal">Principal</option>
                        <option value="Professor">Professor</option>
                        <option value="Associate Professor">Associate Professor</option>
                        <option value="Assistant Professor">Assistant Professor</option>
                        <option value="Lecturer">Lecturer</option>
                        <option value="Lab Assistant">Lab Assistant</option>
                        <option value="Librarian">Librarian</option>
                        <option value="Administrative Staff">Administrative Staff</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="department">Department *</label>
                    <select class="form-control" id="department" name="department" required>
                        <option value="">Select Department</option>
                        <option value="Computer Science">Computer Science</option>
                        <option value="Mathematics">Mathematics</option>
                        <option value="Mechanical Engineering">Mechanical Engineering</option>
                        <option value="Art">Art</option>
                        <option value="Commerce">Commerce</option>
                        <option value="Physics">Physics</option>
                        <option value="Business Administration">Business Administration</option>
                        <option value="Pharmacy">Pharmacy</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="joiningDate">Joining Date *</label>
                    <input type="date" class="form-control" id="joiningDate" name="joining_date" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="qualification">Qualification</label>
                    <input type="text" class="form-control" id="qualification" name="qualification" placeholder="e.g., M.Tech, Ph.D">
                </div>
                <div class="form-group">
                    <label for="experienceYears">Experience (Years)</label>
                    <input type="number" class="form-control" id="experienceYears" name="experience_years" min="0" step="0.5">
                </div>
                <div class="form-group">
                    <label for="salary">Salary (₹)</label>
                    <input type="number" class="form-control" id="salary" name="salary" min="0" step="1000">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                        <option value="On Leave">On Leave</option>
                    </select>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">Save Faculty Member</button>
            <a href="faculty.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">Cancel</a>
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


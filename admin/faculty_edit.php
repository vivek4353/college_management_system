<?php
$page_title = "Edit Faculty";
include 'header.php';
include 'sidebar.php';

// Get faculty ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: faculty.php");
    exit();
}

// Fetch faculty data
$sql = "SELECT * FROM faculty WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: faculty.php");
    exit();
}

$faculty = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $gender = sanitize($_POST['gender']);
    $dob = sanitize($_POST['dob']);
    $designation = sanitize($_POST['designation']);
    $department = sanitize($_POST['department']);
    $qualification = sanitize($_POST['qualification']);
    $experience_years = sanitize($_POST['experience_years']);
    $joining_date = sanitize($_POST['joining_date']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $address = sanitize($_POST['address']);
    $specialization = sanitize($_POST['specialization']);
    $salary = sanitize($_POST['salary']);
    $status = sanitize($_POST['status']);

    // Update database
    $sql = "UPDATE faculty SET
        first_name = ?, last_name = ?, gender = ?, dob = ?, designation = ?, department = ?,
        qualification = ?, experience_years = ?, joining_date = ?, phone = ?, email = ?, address = ?,
        specialization = ?, salary = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssssssssssssi",
        $first_name, $last_name, $gender, $dob, $designation, $department,
        $qualification, $experience_years, $joining_date, $phone, $email, $address,
        $specialization, $salary, $status, $id
    );

    if ($stmt->execute()) {
        $success = "Faculty member updated successfully!";
        // Refresh faculty data
        $sql = "SELECT * FROM faculty WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $faculty = $result->fetch_assoc();
        $stmt->close();
    } else {
        $error = "Error updating faculty member: " . $conn->error;
    }
    $stmt->close();
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Edit Faculty Member</h2>
        <p>Update information for <?php echo htmlspecialchars($faculty['first_name'] . ' ' . $faculty['last_name']); ?></p>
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
            <h4>Personal Information</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="facultyId">Faculty ID</label>
                    <input type="text" class="form-control" id="facultyId" value="<?php echo htmlspecialchars($faculty['faculty_id']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="firstName">First Name *</label>
                    <input type="text" class="form-control" id="firstName" name="first_name" value="<?php echo htmlspecialchars($faculty['first_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="lastName">Last Name *</label>
                    <input type="text" class="form-control" id="lastName" name="last_name" value="<?php echo htmlspecialchars($faculty['last_name']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="dob">Date of Birth *</label>
                    <input type="date" class="form-control" id="dob" name="dob" value="<?php echo htmlspecialchars($faculty['dob']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="gender">Gender *</label>
                    <select class="form-control" id="gender" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male" <?php echo $faculty['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo $faculty['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo $faculty['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($faculty['phone']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email ID *</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($faculty['email']); ?>" required>
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="address">Address</label>
                    <textarea class="form-control" id="address" name="address" rows="2"><?php echo htmlspecialchars($faculty['address']); ?></textarea>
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
                        <option value="Professor" <?php echo $faculty['designation'] == 'Professor' ? 'selected' : ''; ?>>Professor</option>
                        <option value="Associate Professor" <?php echo $faculty['designation'] == 'Associate Professor' ? 'selected' : ''; ?>>Associate Professor</option>
                        <option value="Assistant Professor" <?php echo $faculty['designation'] == 'Assistant Professor' ? 'selected' : ''; ?>>Assistant Professor</option>
                        <option value="Lecturer" <?php echo $faculty['designation'] == 'Lecturer' ? 'selected' : ''; ?>>Lecturer</option>
                        <option value="Lab Assistant" <?php echo $faculty['designation'] == 'Lab Assistant' ? 'selected' : ''; ?>>Lab Assistant</option>
                        <option value="Librarian" <?php echo $faculty['designation'] == 'Librarian' ? 'selected' : ''; ?>>Librarian</option>
                        <option value="Administrative Staff" <?php echo $faculty['designation'] == 'Administrative Staff' ? 'selected' : ''; ?>>Administrative Staff</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="department">Department *</label>
                    <select class="form-control" id="department" name="department" required>
                        <option value="">Select Department</option>
                        <option value="Computer Science" <?php echo $faculty['department'] == 'Computer Science' ? 'selected' : ''; ?>>Computer Science</option>
                        <option value="Electrical Engineering" <?php echo $faculty['department'] == 'Electrical Engineering' ? 'selected' : ''; ?>>Electrical Engineering</option>
                        <option value="Mechanical Engineering" <?php echo $faculty['department'] == 'Mechanical Engineering' ? 'selected' : ''; ?>>Mechanical Engineering</option>
                        <option value="Civil Engineering" <?php echo $faculty['department'] == 'Civil Engineering' ? 'selected' : ''; ?>>Civil Engineering</option>
                        <option value="Mathematics" <?php echo $faculty['department'] == 'Mathematics' ? 'selected' : ''; ?>>Mathematics</option>
                        <option value="Physics" <?php echo $faculty['department'] == 'Physics' ? 'selected' : ''; ?>>Physics</option>
                        <option value="Chemistry" <?php echo $faculty['department'] == 'Chemistry' ? 'selected' : ''; ?>>Chemistry</option>
                        <option value="Commerce" <?php echo $faculty['department'] == 'Commerce' ? 'selected' : ''; ?>>Commerce</option>
                        <option value="Arts" <?php echo $faculty['department'] == 'Arts' ? 'selected' : ''; ?>>Arts</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="joiningDate">Joining Date *</label>
                    <input type="date" class="form-control" id="joiningDate" name="joining_date" value="<?php echo htmlspecialchars($faculty['joining_date']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="qualification">Qualification</label>
                    <input type="text" class="form-control" id="qualification" name="qualification" value="<?php echo htmlspecialchars($faculty['qualification']); ?>" placeholder="e.g., M.Tech, Ph.D">
                </div>
                <div class="form-group">
                    <label for="experienceYears">Experience (Years)</label>
                    <input type="number" class="form-control" id="experienceYears" name="experience_years" value="<?php echo htmlspecialchars($faculty['experience_years']); ?>" min="0" step="0.5">
                </div>
                <div class="form-group">
                    <label for="salary">Salary (₹)</label>
                    <input type="number" class="form-control" id="salary" name="salary" value="<?php echo htmlspecialchars($faculty['salary']); ?>" min="0" step="1000">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="specialization">Specialization</label>
                    <input type="text" class="form-control" id="specialization" name="specialization" value="<?php echo htmlspecialchars($faculty['specialization']); ?>" placeholder="e.g., Data Structures, Thermodynamics">
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="Active" <?php echo $faculty['status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                        <option value="Inactive" <?php echo $faculty['status'] == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                        <option value="On Leave" <?php echo $faculty['status'] == 'On Leave' ? 'selected' : ''; ?>>On Leave</option>
                    </select>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">Update Faculty Member</button>
            <a href="faculty_view.php?id=<?php echo $faculty['id']; ?>" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">View Details</a>
            <a href="faculty.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">Back to List</a>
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


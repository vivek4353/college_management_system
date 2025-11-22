<?php
$page_title = "View Faculty";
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
?>

<main class="main-content">
    <div class="page-header">
        <h2>Faculty Details</h2>
        <p>View complete information for <?php echo htmlspecialchars($faculty['first_name'] . ' ' . $faculty['last_name']); ?></p>
    </div>

    <div class="data-table" style="padding: 25px;">
        <div class="faculty-details">
            <div class="faculty-header">
                <div class="faculty-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="faculty-info">
                    <h3><?php echo htmlspecialchars($faculty['first_name'] . ' ' . $faculty['last_name']); ?></h3>
                    <p><strong>Faculty ID:</strong> <?php echo htmlspecialchars($faculty['faculty_id']); ?></p>
                    <p><strong>Designation:</strong> <?php echo htmlspecialchars($faculty['designation']); ?></p>
                    <p><strong>Department:</strong> <?php echo htmlspecialchars($faculty['department']); ?></p>
                </div>
            </div>

            <div class="faculty-sections">
                <div class="faculty-section">
                    <h4>Personal Information</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Date of Birth:</span>
                            <span class="info-value"><?php echo date('d/m/Y', strtotime($faculty['dob'])); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Gender:</span>
                            <span class="info-value"><?php echo htmlspecialchars($faculty['gender']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Phone:</span>
                            <span class="info-value"><?php echo htmlspecialchars($faculty['phone']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email:</span>
                            <span class="info-value"><?php echo htmlspecialchars($faculty['email']); ?></span>
                        </div>
                        <div class="info-item" style="grid-column: 1 / -1;">
                            <span class="info-label">Address:</span>
                            <span class="info-value"><?php echo htmlspecialchars($faculty['address'] ?: 'N/A'); ?></span>
                        </div>
                    </div>
                </div>

                <div class="faculty-section">
                    <h4>Professional Information</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Joining Date:</span>
                            <span class="info-value"><?php echo date('d/m/Y', strtotime($faculty['joining_date'])); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Qualification:</span>
                            <span class="info-value"><?php echo htmlspecialchars($faculty['qualification'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Experience:</span>
                            <span class="info-value"><?php echo htmlspecialchars($faculty['experience_years'] ?: '0'); ?> years</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Salary:</span>
                            <span class="info-value">₹<?php echo number_format($faculty['salary'] ?: 0, 2); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status:</span>
                            <span class="info-value">
                                <span class="status-badge <?php echo strtolower(str_replace(' ', '-', $faculty['status'])); ?>">
                                    <?php echo htmlspecialchars($faculty['status']); ?>
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
            <a href="faculty_edit.php?id=<?php echo $faculty['id']; ?>" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px; margin-right: 10px;">Edit Faculty</a>
            <a href="faculty.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px;">Back to List</a>
        </div>
    </div>
</main>

<style>
    .faculty-details {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }
    .faculty-header {
        display: flex;
        align-items: center;
        gap: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    .faculty-avatar img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--primary-color);
    }
    .faculty-info h3 {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 10px;
        color: var(--dark-color);
    }
    .faculty-info p {
        margin-bottom: 5px;
        font-size: 14px;
    }
    .faculty-sections {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .faculty-section {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
    }
    .faculty-section h4 {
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
    .status-badge.on-leave {
        background-color: #fff3cd;
        color: #856404;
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
    .faculty-avatar i {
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
</style>


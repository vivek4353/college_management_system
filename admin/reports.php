<?php
$page_title = "Reports";
include '../config.php';
include 'models/ReportsModel.php';
include 'header.php';
include 'sidebar.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'admin') {
    redirect('../login.php');
}

// Initialize Reports Model
$reportsModel = new ReportsModel($conn);

// Get dashboard statistics
$stats = $reportsModel->getSummaryStats();

// Get fee statistics for chart
$fee_stats = $reportsModel->getFeeStats();

// Get monthly student enrollment data
$monthly_students = $reportsModel->getMonthlyStudents();

// Get department-wise course distribution
$department_courses = $reportsModel->getDepartmentCourses();

// Get recent activities
$recent_activities = $reportsModel->getRecentActivities();

// Get upcoming exams
$upcoming_exams = $reportsModel->getUpcomingExams();
?>

<main class="main-content">
    <div class="page-header">
        <div class="header-content">
            <div>
                <h2>College Management System Report</h2>
                <p>Generated on <?php echo date('F d, Y \a\t H:i'); ?> by <?php echo htmlspecialchars($_SESSION['username']); ?></p>
            </div>
            <div class="header-actions">
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Report
                </button>
                <button class="btn btn-outline" onclick="exportToPDF()">
                    <i class="fas fa-download"></i> Export PDF
                </button>
            </div>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="report-section">
        <h3>Summary Statistics</h3>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number"><?php echo $stats['students']; ?></div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo $stats['faculty']; ?></div>
                <div class="stat-label">Faculty Members</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo $stats['courses']; ?></div>
                <div class="stat-label">Active Courses</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">₹<?php echo number_format($stats['fees'], 2); ?></div>
                <div class="stat-label">Total Fee Collected</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo $stats['exams']; ?></div>
                <div class="stat-label">Scheduled Exams</div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo $stats['library']; ?></div>
                <div class="stat-label">Library Books Available</div>
            </div>
        </div>
    </div>

    <!-- Fee Collection Status -->
    <div class="report-section">
        <h3>Fee Collection Status</h3>
        <div class="fee-status">
            <div class="fee-item">
                <span class="fee-label">Paid Amount:</span>
                <span class="fee-value">₹<?php echo number_format($fee_stats['paid_amount'] ?? 0, 2); ?></span>
            </div>
            <div class="fee-item">
                <span class="fee-label">Pending Amount:</span>
                <span class="fee-value">₹<?php echo number_format($fee_stats['pending_amount'] ?? 0, 2); ?></span>
            </div>
        </div>
    </div>

    <!-- Monthly Student Enrollment -->
    <div class="report-section">
        <h3>Student Enrollment Trend (Last 6 Months)</h3>
        <table class="report-table">
            <thead>
                <tr>
                    <th>Month</th>
                    <th>New Students</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $monthly_students->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('F Y', strtotime($row['month'] . '-01')); ?></td>
                        <td><?php echo $row['count']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Department-wise Courses -->
    <div class="report-section">
        <h3>Courses by Department</h3>
        <table class="report-table">
            <thead>
                <tr>
                    <th>Department</th>
                    <th>Number of Courses</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $department_courses->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['department']); ?></td>
                        <td><?php echo $row['count']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Recent Activities -->
    <div class="report-section">
        <h3>Recent Activities</h3>
        <table class="report-table">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Name</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($activity = $recent_activities->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo ucfirst($activity['type']); ?></td>
                        <td><?php echo htmlspecialchars($activity['name']); ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($activity['date'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Upcoming Exams -->
    <div class="report-section">
        <h3>Upcoming Exams (Next 7 Days)</h3>
        <?php if ($upcoming_exams->num_rows > 0): ?>
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Exam Name</th>
                        <th>Course</th>
                        <th>Date</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($exam = $upcoming_exams->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($exam['exam_name']); ?></td>
                            <td><?php echo htmlspecialchars($exam['course']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($exam['exam_date'])); ?></td>
                            <td><?php echo date('H:i', strtotime($exam['exam_time'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No upcoming exams in the next 7 days.</p>
        <?php endif; ?>
    </div>
</main>

<script>
function exportToPDF() {
    // For now, just print. In a real implementation, you might use a library like jsPDF
    window.print();
}
</script>

<style>
.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.report-section {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    margin-bottom: 25px;
    page-break-inside: avoid;
}

.report-section h3 {
    margin: 0 0 20px 0;
    color: #2c3e50;
    font-size: 18px;
    border-bottom: 2px solid #4a6bdf;
    padding-bottom: 10px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.stat-item {
    text-align: center;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.stat-number {
    font-size: 28px;
    font-weight: 700;
    color: #4a6bdf;
    margin-bottom: 5px;
}

.stat-label {
    color: #6c757d;
    font-weight: 500;
}

.fee-status {
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
}

.fee-item {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.fee-label {
    font-weight: 500;
    color: #2c3e50;
}

.fee-value {
    font-size: 24px;
    font-weight: 700;
    color: #28a745;
}

.report-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.report-table th,
.report-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #e9ecef;
}

.report-table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #2c3e50;
}

.report-table tr:nth-child(even) {
    background: #f8f9fa;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-primary {
    background: #4a6bdf;
    color: white;
}

.btn-primary:hover {
    background: #3a5bd9;
    transform: translateY(-1px);
}

.btn-outline {
    background: transparent;
    border: 1px solid #4a6bdf;
    color: #4a6bdf;
}

.btn-outline:hover {
    background: #4a6bdf;
    color: white;
}

@media print {
    .header-actions {
        display: none;
    }

    .report-section {
        box-shadow: none;
        border: 1px solid #ddd;
        margin-bottom: 20px;
    }

    .page-header {
        border-bottom: 2px solid #4a6bdf;
        margin-bottom: 30px;
    }
}
</style>

<?php include 'footer.php'; ?>

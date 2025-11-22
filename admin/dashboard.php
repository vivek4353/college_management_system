<?php
$page_title = "Dashboard";
include '../config.php';
include 'header.php';
include 'sidebar.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'admin') {
    redirect('../login.php');
}

// Get dashboard statistics
$stats = [
    'students' => $conn->query("SELECT COUNT(*) AS total FROM students")->fetch_assoc()['total'],
    'faculty' => $conn->query("SELECT COUNT(*) AS total FROM faculty")->fetch_assoc()['total'],
    'courses' => $conn->query("SELECT COUNT(*) AS total FROM courses")->fetch_assoc()['total'],
    'subjects' => $conn->query("SELECT COUNT(*) AS total FROM subjects")->fetch_assoc()['total'],
    'exams' => $conn->query("SELECT COUNT(*) AS total FROM examinations")->fetch_assoc()['total'],
    'fees' => $conn->query("SELECT SUM(amount_paid) AS total FROM fees")->fetch_assoc()['total'] ?? 0,
    'library' => $conn->query("SELECT COUNT(*) AS total FROM library_books WHERE status = 'Available'")->fetch_assoc()['total'] ?? 0,
];

// Get recent activities (last 10)
$recent_activities = $conn->query("
    (SELECT 'student' as type, CONCAT(first_name, ' ', last_name) as name, created_at as date FROM students ORDER BY created_at DESC LIMIT 3)
    UNION ALL
    (SELECT 'faculty' as type, CONCAT(first_name, ' ', last_name) as name, created_at as date FROM faculty ORDER BY created_at DESC LIMIT 3)
    UNION ALL
    (SELECT 'exam' as type, exam_name as name, created_at as date FROM examinations ORDER BY created_at DESC LIMIT 4)
    ORDER BY date DESC LIMIT 10
");

// Get upcoming exams (next 7 days)
$upcoming_exams = $conn->query("
    SELECT exam_name, exam_date, exam_time, course
    FROM examinations
    WHERE exam_date >= CURDATE() AND exam_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    ORDER BY exam_date, exam_time
    LIMIT 5
");

// Get fee statistics for chart
$fee_stats = $conn->query("
    SELECT
        SUM(CASE WHEN status = 'Paid' THEN amount_paid ELSE 0 END) as paid_amount,
        SUM(CASE WHEN status IN ('Pending', 'Partial') THEN balance_due ELSE 0 END) as pending_amount
    FROM fees
")->fetch_assoc();

// Get daily student enrollment data for chart (last 12 months)
$monthly_students = $conn->query("
    SELECT
        DATE_FORMAT(created_at, '%Y-%m-%d') as day,
        COUNT(*) as count
    FROM students
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d')
    ORDER BY day
");

// Get department-wise course distribution
$department_courses = $conn->query("
    SELECT department, COUNT(*) as count
    FROM courses
    GROUP BY department
    ORDER BY count DESC
");
?>

<main class="main-content">
    <div class="page-header">
        <div class="header-content">
            <div>
                <h2>Admin Dashboard</h2>
                <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! Here's your college management overview.</p>
            </div>
            <div class="header-actions">
                <button class="btn btn-primary" onclick="window.location.href='reports.php'">
                    <i class="fas fa-chart-bar"></i> Generate Report
                </button>
                <button class="btn btn-outline" onclick="window.location.href='notifications.php'">
                    <i class="fas fa-bell"></i> Notifications
                </button>
            </div>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="dashboard-cards">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $stats['students']; ?></h3>
                <p>Total Students</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $stats['faculty']; ?></h3>
                <p>Faculty Members</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $stats['courses']; ?></h3>
                <p>Active Courses</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-content">
                <h3>₹<?php echo number_format($stats['fees'], 2); ?></h3>
                <p>Total Fee Collected</p>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="dashboard-charts">
        <div class="chart-container">
            <div class="chart-header">
                <h3>Student Enrollment Trend</h3>
                <select id="chartPeriod">
                    <option value="6">Last 6 Months</option>
                    <option value="12">Last 12 Months</option>
                </select>
            </div>
            <canvas id="enrollmentChart"></canvas>
        </div>
        <div class="chart-container">
            <div class="chart-header">
                <h3>Fee Collection Status</h3>
            </div>
            <canvas id="feeChart"></canvas>
        </div>
        <div class="chart-container">
            <div class="chart-header">
                <h3>Courses by Department</h3>
            </div>
            <canvas id="departmentChart"></canvas>
        </div>
    </div>

    <!-- Bottom Section: Activities and Calendar -->
    <div class="dashboard-bottom">
        <div class="activity-section">
            <div class="section-header">
                <h3>Recent Activities</h3>
                <a href="activity_log.php" class="view-all">View All</a>
            </div>
            <div class="activity-list">
                <?php while ($activity = $recent_activities->fetch_assoc()): ?>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <?php
                            $icon = 'fas fa-user';
                            if ($activity['type'] == 'faculty') $icon = 'fas fa-chalkboard-teacher';
                            if ($activity['type'] == 'exam') $icon = 'fas fa-file-alt';
                            ?>
                            <i class="<?php echo $icon; ?>"></i>
                        </div>
                        <div class="activity-content">
                            <p><strong><?php echo ucfirst($activity['type']); ?>:</strong> <?php echo htmlspecialchars($activity['name']); ?></p>
                            <span class="activity-time"><?php echo date('M d, H:i', strtotime($activity['date'])); ?></span>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="calendar-section">
            <div class="section-header">
                <h3>Upcoming Exams</h3>
                <a href="exam.php" class="view-all">View All</a>
            </div>
            <div class="exam-calendar">
                <?php if ($upcoming_exams->num_rows > 0): ?>
                    <?php while ($exam = $upcoming_exams->fetch_assoc()): ?>
                        <div class="exam-item">
                            <div class="exam-date">
                                <span class="day"><?php echo date('d', strtotime($exam['exam_date'])); ?></span>
                                <span class="month"><?php echo date('M', strtotime($exam['exam_date'])); ?></span>
                            </div>
                            <div class="exam-details">
                                <h4><?php echo htmlspecialchars($exam['exam_name']); ?></h4>
                                <p><?php echo htmlspecialchars($exam['course']); ?></p>
                                <span class="exam-time"><?php echo date('H:i', strtotime($exam['exam_time'])); ?></span>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-exams">
                        <i class="fas fa-calendar-times"></i>
                        <p>No upcoming exams in the next 7 days</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <h3>Quick Actions</h3>
        <div class="action-buttons">
            <button class="action-btn" onclick="window.location.href='student_add.php'">
                <i class="fas fa-user-plus"></i>
                <span>Add Student</span>
            </button>
            <button class="action-btn" onclick="window.location.href='faculty_add.php'">
                <i class="fas fa-user-tie"></i>
                <span>Add Faculty</span>
            </button>
            <button class="action-btn" onclick="window.location.href='course_add.php'">
                <i class="fas fa-plus-circle"></i>
                <span>Add Course</span>
            </button>
            <button class="action-btn" onclick="window.location.href='exam_add.php'">
                <i class="fas fa-calendar-plus"></i>
                <span>Schedule Exam</span>
            </button>
            <button class="action-btn" onclick="window.location.href='fees_add.php'">
                <i class="fas fa-money-bill-wave"></i>
                <span>Add Fee Record</span>
            </button>
            <button class="action-btn" onclick="window.location.href='library_add.php'">
                <i class="fas fa-book-medical"></i>
                <span>Add Book</span>
            </button>
            <button class="action-btn" onclick="window.location.href='reports.php'">
                <i class="fas fa-chart-line"></i>
                <span>Generate Report</span>
            </button>
        </div>
    </div>
</main>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Enrollment Chart
const enrollmentCtx = document.getElementById('enrollmentChart').getContext('2d');
const enrollmentChart = new Chart(enrollmentCtx, {
    type: 'line',
    data: {
        labels: <?php
            $labels = [];
            $data = [];
            $monthly_students->data_seek(0);
            while ($row = $monthly_students->fetch_assoc()) {
                $labels[] = date('M d, Y', strtotime($row['day']));
                $data[] = $row['count'];
            }
            echo json_encode($labels);
        ?>,
        datasets: [{
            label: 'New Students',
            data: <?php echo json_encode($data); ?>,
            borderColor: '#4a6bdf',
            backgroundColor: 'rgba(74, 107, 223, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Fee Chart
const feeCtx = document.getElementById('feeChart').getContext('2d');
const feeChart = new Chart(feeCtx, {
    type: 'doughnut',
    data: {
        labels: ['Paid', 'Pending'],
        datasets: [{
            data: [
                <?php echo $fee_stats['paid_amount'] ?? 0; ?>,
                <?php echo $fee_stats['pending_amount'] ?? 0; ?>
            ],
            backgroundColor: [
                '#28a745',
                '#ffc107'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Department Chart
const departmentCtx = document.getElementById('departmentChart').getContext('2d');
const departmentChart = new Chart(departmentCtx, {
    type: 'bar',
    data: {
        labels: <?php
            $dept_labels = [];
            $dept_data = [];
            $department_courses->data_seek(0);
            while ($row = $department_courses->fetch_assoc()) {
                $dept_labels[] = $row['department'];
                $dept_data[] = $row['count'];
            }
            echo json_encode($dept_labels);
        ?>,
        datasets: [{
            label: 'Courses',
            data: <?php echo json_encode($dept_data); ?>,
            backgroundColor: '#4a6bdf',
            borderColor: '#3a5bd9',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

function updateChart() {
    const period = document.getElementById('chartPeriod').value;
    // This would typically make an AJAX call to get new data
    // For now, we'll just reload the page with different parameters
    window.location.href = 'dashboard.php?period=' + period;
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

.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    gap: 20px;
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    background: linear-gradient(135deg, #4a6bdf, #6c8ce6);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
}

.stat-content h3 {
    font-size: 28px;
    font-weight: 700;
    color: #2c3e50;
    margin: 0 0 5px 0;
}

.stat-content p {
    color: #7f8c8d;
    margin: 0 0 8px 0;
    font-weight: 500;
}

.stat-change {
    font-size: 12px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 12px;
}

.stat-change.positive {
    background-color: #d4edda;
    color: #155724;
}

.stat-change.negative {
    background-color: #f8d7da;
    color: #721c24;
}

.stat-change.neutral {
    background-color: #e2e3e5;
    color: #383d41;
}

.dashboard-charts {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
}

.chart-container {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.chart-header h3 {
    margin: 0;
    color: #2c3e50;
}

.chart-header select {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    background: white;
}

.dashboard-bottom {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 25px;
    margin-bottom: 30px;
}

.activity-section,
.calendar-section {
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    overflow: hidden;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 25px;
    border-bottom: 1px solid #f1f2f6;
}

.section-header h3 {
    margin: 0;
    color: #2c3e50;
}

.view-all {
    color: #4a6bdf;
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
}

.view-all:hover {
    text-decoration: underline;
}

.activity-list {
    max-height: 400px;
    overflow-y: auto;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px 25px;
    border-bottom: 1px solid #f1f2f6;
    transition: background-color 0.3s ease;
}

.activity-item:hover {
    background-color: #f8f9fa;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #4a6bdf;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.activity-content p {
    margin: 0 0 5px 0;
    color: #2c3e50;
}

.activity-time {
    font-size: 12px;
    color: #7f8c8d;
}

.exam-calendar {
    padding: 0;
}

.exam-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px 25px;
    border-bottom: 1px solid #f1f2f6;
}

.exam-item:last-child {
    border-bottom: none;
}

.exam-date {
    display: flex;
    flex-direction: column;
    align-items: center;
    min-width: 50px;
}

.exam-date .day {
    font-size: 20px;
    font-weight: 700;
    color: #4a6bdf;
}

.exam-date .month {
    font-size: 12px;
    color: #7f8c8d;
    text-transform: uppercase;
}

.exam-details h4 {
    margin: 0 0 5px 0;
    color: #2c3e50;
    font-size: 14px;
}

.exam-details p {
    margin: 0 0 5px 0;
    color: #7f8c8d;
    font-size: 13px;
}

.exam-time {
    font-size: 12px;
    color: #4a6bdf;
    font-weight: 500;
}

.no-exams {
    text-align: center;
    padding: 40px 25px;
    color: #7f8c8d;
}

.no-exams i {
    font-size: 48px;
    margin-bottom: 15px;
    opacity: 0.5;
}

.quick-actions {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.quick-actions h3 {
    margin: 0 0 20px 0;
    color: #2c3e50;
}

.action-buttons {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
}

.action-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    padding: 20px 15px;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    color: #495057;
}

.action-btn:hover {
    background: #4a6bdf;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(74, 107, 223, 0.3);
}

.action-btn i {
    font-size: 24px;
}

.action-btn span {
    font-size: 12px;
    font-weight: 500;
    text-align: center;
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

@media (max-width: 768px) {
    .header-content {
        flex-direction: column;
        align-items: flex-start;
    }

    .dashboard-cards {
        grid-template-columns: 1fr;
    }

    .dashboard-charts {
        grid-template-columns: 1fr;
    }

    .dashboard-bottom {
        grid-template-columns: 1fr;
    }

    .action-buttons {
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    }
}
</style>


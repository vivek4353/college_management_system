<?php
$page_title = "Library Reports";
include 'header.php';
include 'sidebar.php';

// Get report data
$report_type = isset($_GET['type']) ? $_GET['type'] : 'overview';

// Overview statistics
$overview_stats = [];
if ($report_type === 'overview' || $report_type === 'all') {
    // Total books
    $result = $conn->query("SELECT COUNT(*) as total_books FROM library_books");
    $overview_stats['total_books'] = $result->fetch_assoc()['total_books'];

    // Total issued books
    $result = $conn->query("SELECT COUNT(*) as issued_books FROM issued_books WHERE status = 'Issued'");
    $overview_stats['issued_books'] = $result->fetch_assoc()['issued_books'];

    // Overdue books
    $result = $conn->query("SELECT COUNT(*) as overdue_books FROM issued_books WHERE status = 'Issued' AND due_date < CURDATE()");
    $overview_stats['overdue_books'] = $result->fetch_assoc()['overdue_books'];

    // Returned books this month
    $result = $conn->query("SELECT COUNT(*) as returned_this_month FROM issued_books WHERE status = 'Returned' AND MONTH(return_date) = MONTH(CURRENT_DATE()) AND YEAR(return_date) = YEAR(CURRENT_DATE())");
    $overview_stats['returned_this_month'] = $result->fetch_assoc()['returned_this_month'];

    // Available books
    $overview_stats['available_books'] = $overview_stats['total_books'] - $overview_stats['issued_books'];
}

// Most issued books
$most_issued_books = [];
if ($report_type === 'most_issued' || $report_type === 'all') {
    $result = $conn->query("
        SELECT lb.book_title, lb.author, COUNT(ib.id) as issue_count
        FROM library_books lb
        LEFT JOIN issued_books ib ON lb.id = ib.book_id
        GROUP BY lb.id
        ORDER BY issue_count DESC
        LIMIT 10
    ");
    while ($row = $result->fetch_assoc()) {
        $most_issued_books[] = $row;
    }
}

// Overdue books report
$overdue_books = [];
if ($report_type === 'overdue' || $report_type === 'all') {
    $result = $conn->query("
        SELECT ib.*, lb.book_title, lb.author, s.first_name, s.last_name, s.student_id,
               DATEDIFF(CURDATE(), ib.due_date) as overdue_days,
               DATEDIFF(CURDATE(), ib.due_date) * 1 as fine_amount
        FROM issued_books ib
        JOIN library_books lb ON ib.book_id = lb.id
        LEFT JOIN students s ON ib.student_id = s.id
        WHERE ib.status = 'Issued' AND ib.due_date < CURDATE()
        ORDER BY overdue_days DESC
    ");
    while ($row = $result->fetch_assoc()) {
        $overdue_books[] = $row;
    }
}

// Monthly issuance report
$monthly_issuance = [];
if ($report_type === 'monthly' || $report_type === 'all') {
    $result = $conn->query("
        SELECT DATE_FORMAT(issue_date, '%Y-%m') as month,
               COUNT(*) as books_issued,
               COUNT(CASE WHEN status = 'Returned' THEN 1 END) as books_returned
        FROM issued_books
        WHERE issue_date >= DATE_SUB(CURRENT_DATE(), INTERVAL 12 MONTH)
        GROUP BY DATE_FORMAT(issue_date, '%Y-%m')
        ORDER BY month DESC
    ");
    while ($row = $result->fetch_assoc()) {
        $monthly_issuance[] = $row;
    }
}

// Student borrowing report
$student_borrowing = [];
if ($report_type === 'students' || $report_type === 'all') {
    $result = $conn->query("
        SELECT s.first_name, s.last_name, s.student_id, COUNT(ib.id) as books_borrowed,
               COUNT(CASE WHEN ib.status = 'Issued' THEN 1 END) as currently_borrowed,
               COUNT(CASE WHEN ib.due_date < CURDATE() AND ib.status = 'Issued' THEN 1 END) as overdue_count
        FROM students s
        LEFT JOIN issued_books ib ON s.id = ib.student_id
        GROUP BY s.id
        HAVING books_borrowed > 0
        ORDER BY books_borrowed DESC
        LIMIT 20
    ");
    while ($row = $result->fetch_assoc()) {
        $student_borrowing[] = $row;
    }
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Library Reports</h2>
        <p>Comprehensive reports on library books, issuance, and borrowing patterns.</p>
    </div>

    <div class="report-filters">
        <div class="filter-buttons">
            <a href="?type=overview" class="btn <?php echo $report_type === 'overview' ? 'btn-primary' : 'btn-outline'; ?>">Overview</a>
            <a href="?type=most_issued" class="btn <?php echo $report_type === 'most_issued' ? 'btn-primary' : 'btn-outline'; ?>">Most Issued Books</a>
            <a href="?type=overdue" class="btn <?php echo $report_type === 'overdue' ? 'btn-primary' : 'btn-outline'; ?>">Overdue Books</a>
            <a href="?type=monthly" class="btn <?php echo $report_type === 'monthly' ? 'btn-primary' : 'btn-outline'; ?>">Monthly Trends</a>
            <a href="?type=students" class="btn <?php echo $report_type === 'students' ? 'btn-primary' : 'btn-outline'; ?>">Student Borrowing</a>
            <a href="?type=all" class="btn <?php echo $report_type === 'all' ? 'btn-primary' : 'btn-outline'; ?>">All Reports</a>
        </div>
    </div>

    <?php if ($report_type === 'overview' || $report_type === 'all'): ?>
    <div class="report-section">
        <h3>Library Overview</h3>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $overview_stats['total_books']; ?></div>
                <div class="stat-label">Total Books</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $overview_stats['available_books']; ?></div>
                <div class="stat-label">Available Books</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $overview_stats['issued_books']; ?></div>
                <div class="stat-label">Currently Issued</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $overview_stats['overdue_books']; ?></div>
                <div class="stat-label">Overdue Books</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $overview_stats['returned_this_month']; ?></div>
                <div class="stat-label">Returned This Month</div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($report_type === 'most_issued' || $report_type === 'all'): ?>
    <div class="report-section">
        <h3>Most Issued Books</h3>
        <div class="data-table">
            <table>
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Times Issued</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($most_issued_books as $book): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($book['book_title']); ?></td>
                        <td><?php echo htmlspecialchars($book['author']); ?></td>
                        <td><?php echo $book['issue_count']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($report_type === 'overdue' || $report_type === 'all'): ?>
    <div class="report-section">
        <h3>Overdue Books</h3>
        <div class="data-table">
            <table>
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Student</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Overdue Days</th>
                        <th>Fine Amount (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($overdue_books as $book): ?>
                    <tr class="overdue">
                        <td><?php echo htmlspecialchars($book['book_title']); ?></td>
                        <td><?php echo htmlspecialchars($book['first_name'] . ' ' . $book['last_name'] . ' (' . $book['student_id'] . ')'); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($book['issue_date'])); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($book['due_date'])); ?></td>
                        <td><?php echo $book['overdue_days']; ?></td>
                        <td>₹<?php echo number_format($book['fine_amount'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($report_type === 'monthly' || $report_type === 'all'): ?>
    <div class="report-section">
        <h3>Monthly Issuance Trends</h3>
        <div class="data-table">
            <table>
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Books Issued</th>
                        <th>Books Returned</th>
                        <th>Net Circulation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($monthly_issuance as $month): ?>
                    <tr>
                        <td><?php echo date('M Y', strtotime($month['month'] . '-01')); ?></td>
                        <td><?php echo $month['books_issued']; ?></td>
                        <td><?php echo $month['books_returned']; ?></td>
                        <td><?php echo $month['books_issued'] - $month['books_returned']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($report_type === 'students' || $report_type === 'all'): ?>
    <div class="report-section">
        <h3>Student Borrowing Report</h3>
        <div class="data-table">
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Student ID</th>
                        <th>Total Books Borrowed</th>
                        <th>Currently Borrowed</th>
                        <th>Overdue Books</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($student_borrowing as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                        <td><?php echo $student['books_borrowed']; ?></td>
                        <td><?php echo $student['currently_borrowed']; ?></td>
                        <td><?php echo $student['overdue_count']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</main>

<style>
    .report-filters {
        margin-bottom: 30px;
    }
    .filter-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .report-section {
        margin-bottom: 40px;
        background-color: white;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .report-section h3 {
        margin-bottom: 20px;
        color: var(--dark-color);
        border-bottom: 2px solid var(--primary-color);
        padding-bottom: 10px;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }
    .stat-card {
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
        border-left: 4px solid var(--primary-color);
    }
    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        color: var(--primary-color);
        margin-bottom: 5px;
    }
    .stat-label {
        color: var(--dark-color);
        font-size: 0.9rem;
    }
    .data-table {
        overflow-x: auto;
    }
    .data-table table {
        width: 100%;
        border-collapse: collapse;
    }
    .data-table th,
    .data-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }
    .data-table th {
        background-color: #f8f9fa;
        font-weight: 600;
    }
    .data-table tr:hover {
        background-color: #f8f9fa;
    }
    .overdue {
        background-color: #fff3cd !important;
    }
    .btn {
        padding: 8px 16px;
        border: 1px solid var(--primary-color);
        border-radius: 4px;
        text-decoration: none;
        color: var(--primary-color);
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .btn-primary {
        background-color: var(--primary-color);
        color: white;
    }
    .btn-outline:hover {
        background-color: var(--primary-color);
        color: white;
    }
</style>

<?php
$page_title = "Issued Books";
include 'header.php';
include 'sidebar.php';

// Handle search and filters
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$status = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : 'Issued';
$overdue = isset($_GET['overdue']) ? $conn->real_escape_string($_GET['overdue']) : '';

// Build query with filters
$sql = "SELECT ib.*, lb.book_title, lb.author, lb.isbn, s.first_name, s.last_name, s.student_id, s.roll_number, f.first_name as f_first, f.last_name as f_last, f.faculty_id
        FROM issued_books ib
        JOIN library_books lb ON ib.book_id = lb.id
        LEFT JOIN students s ON ib.student_id = s.id
        LEFT JOIN faculty f ON ib.student_id = f.id
        WHERE 1=1";

if ($search) {
    $search_escaped = $conn->real_escape_string($search);
    $sql .= " AND (lb.book_title LIKE '%$search_escaped%' OR lb.author LIKE '%$search_escaped%' OR s.first_name LIKE '%$search_escaped%' OR s.last_name LIKE '%$search_escaped%' OR s.student_id LIKE '%$search_escaped%')";
}
if ($status) {
    $sql .= " AND ib.status = '$status'";
}
if ($overdue === 'yes') {
    $sql .= " AND ib.due_date < CURDATE() AND ib.status = 'Issued'";
}

$sql .= " ORDER BY ib.issue_date DESC";

$result = $conn->query($sql);
$issued_books = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Calculate overdue days and fine
        if ($row['status'] === 'Issued') {
            $due_date = strtotime($row['due_date']);
            $today = strtotime(date('Y-m-d'));
            $overdue_days = max(0, ($today - $due_date) / (60*60*24));
            $row['overdue_days'] = floor($overdue_days);
            $row['fine'] = $row['overdue_days'] * 1; // 1 rupee per day
        } else {
            $row['overdue_days'] = 0;
            $row['fine'] = $row['fine'] ?? 0;
        }
        $issued_books[] = $row;
    }
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Issued Books</h2>
        <p>View and manage all issued books, returns, and overdue items.</p>
    </div>

    <div class="action-bar">
        <div class="action-buttons">
            <a href="issue_book.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Issue Book
            </a>
            <a href="return_book.php" class="btn btn-warning">
                <i class="fas fa-undo"></i> Return Book
            </a>
            <a href="library_reports.php" class="btn btn-info">
                <i class="fas fa-chart-bar"></i> Reports
            </a>
        </div>

        <form method="GET" class="search-filter" style="gap: 15px; align-items: center;">
            <input type="text" name="search" placeholder="Search by book, author, student..." value="<?php echo htmlspecialchars($search); ?>" class="search-box" style="padding: 10px 15px; border-radius: 5px; border: 1px solid #ddd; width: 300px;">
            <select name="status" class="filter-dropdown" style="padding: 10px 15px; border-radius: 5px; border: 1px solid #ddd;">
                <option value="">All Status</option>
                <option value="Issued" <?php echo $status == 'Issued' ? 'selected' : ''; ?>>Issued</option>
                <option value="Returned" <?php echo $status == 'Returned' ? 'selected' : ''; ?>>Returned</option>
            </select>
            <select name="overdue" class="filter-dropdown" style="padding: 10px 15px; border-radius: 5px; border: 1px solid #ddd;">
                <option value="">All Books</option>
                <option value="yes" <?php echo $overdue == 'yes' ? 'selected' : ''; ?>>Overdue Only</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>
    </div>

    <div class="data-table">
        <div class="table-wrapper">
            <table id="issuedBooksTable">
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Student/Faculty</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Fine (₹)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($issued_books) === 0): ?>
                        <tr><td colspan="10" style="text-align:center;">No issued books found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($issued_books as $issued): ?>
                            <tr class="<?php echo $issued['overdue_days'] > 0 && $issued['status'] === 'Issued' ? 'overdue' : ''; ?>">
                                <td><?php echo htmlspecialchars($issued['book_title']); ?></td>
                                <td><?php echo htmlspecialchars($issued['author']); ?></td>
                                <td>
                                    <?php
                                    if ($issued['student_id']) {
                                        echo htmlspecialchars($issued['first_name'] . ' ' . $issued['last_name'] . ' (' . $issued['student_id'] . ')');
                                    } elseif ($issued['f_first']) {
                                        echo htmlspecialchars($issued['f_first'] . ' ' . $issued['f_last'] . ' (' . $issued['faculty_id'] . ')');
                                    } else {
                                        echo 'N/A';
                                    }
                                    ?>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($issued['issue_date'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($issued['due_date'])); ?></td>
                                <td>
                                    <span class="status-badge <?php echo strtolower($issued['status']); ?>">
                                        <?php echo htmlspecialchars($issued['status']); ?>
                                    </span>
                                </td>
                                <td>₹<?php echo number_format($issued['fine'], 2); ?></td>
                                <td>
                                    <?php if ($issued['status'] === 'Issued'): ?>
                                        <a href="return_book.php" class="btn btn-sm btn-warning" title="Return Book">
                                            <i class="fas fa-undo"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="issued_book_view.php?id=<?php echo $issued['id']; ?>" class="btn btn-sm btn-outline" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a> 
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<style>
    .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }
    .action-buttons {
        display: flex;
        gap: 10px;
    }
    .btn {
        padding: 8px 12px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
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
    .btn-warning {
        background-color: #ffc107;
        color: #212529;
    }
    .btn-warning:hover {
        background-color: #e0a800;
    }
    .btn-info {
        background-color: #17a2b8;
        color: white;
    }
    .btn-info:hover {
        background-color: #138496;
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
    .btn-sm {
        padding: 6px 10px;
        font-size: 12px;
    }
    .data-table {
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .table-wrapper {
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }
    th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: var(--dark-color);
    }
    tr:hover {
        background-color: #f8f9fa;
    }
    .overdue {
        background-color: #fff3cd !important;
    }
    .status-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
    }
    .status-badge.issued {
        background-color: #cce5ff;
        color: #004085;
    }
    .status-badge.returned {
        background-color: #d4edda;
        color: #155724;
    }
    .search-filter {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .search-box, .filter-dropdown {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
    }
</style>

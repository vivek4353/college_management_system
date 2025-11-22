<?php
$page_title = "Examinations Management";
include 'header.php';
include 'sidebar.php';

// Handle search and filters
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$status = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : '';

// Build query with filters
$sql = "SELECT * FROM examinations WHERE 1=1";

if ($search) {
    $search_escaped = $conn->real_escape_string($search);
    $sql .= " AND (exam_name LIKE '%$search_escaped%' OR course LIKE '%$search_escaped%')";
}
if ($status) {
    $sql .= " AND status = '$status'";
}

$sql .= " ORDER BY exam_date DESC";

$result = $conn->query($sql);
$exams = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $exams[] = $row;
    }
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Examinations Management</h2>
        <p>Manage examination schedules, results, and academic assessments.</p>
    </div>

    <div class="action-bar">
        <div class="action-buttons">
            <a href="exam_add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Schedule Exam
            </a>
        </div>

        <form method="GET" class="search-filter" style="gap: 15px; align-items: center;">
            <input type="text" name="search" placeholder="Search by exam name, course..." value="<?php echo htmlspecialchars($search); ?>" class="search-box" style="padding: 10px 15px; border-radius: 5px; border: 1px solid #ddd; width: 300px;">
            <select name="status" class="filter-dropdown" style="padding: 10px 15px; border-radius: 5px; border: 1px solid #ddd;">
                <option value="">All Status</option>
                <option value="Scheduled" <?php echo $status == 'Scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                <option value="Completed" <?php echo $status == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                <option value="Cancelled" <?php echo $status == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>
    </div>

    <div class="data-table">
        <div class="table-wrapper">
            <table id="examsTable">
                <thead>
                    <tr>
                        <th>Exam Name</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Exam Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($exams) === 0): ?>
                        <tr><td colspan="8" style="text-align:center;">No examinations found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($exams as $exam): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($exam['exam_name']); ?></td>
                                <td><?php echo htmlspecialchars($exam['course']); ?></td>
                                <td><?php echo htmlspecialchars($exam['semester']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($exam['exam_date'])); ?></td>
                                <td>
                                    <span class="status-badge <?php echo strtolower($exam['status']); ?>">
                                        <?php echo htmlspecialchars($exam['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    
                                    <a href="exam_edit.php?id=<?php echo $exam['id']; ?>" class="btn btn-sm btn-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="exam_delete.php?id=<?php echo $exam['id']; ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this exam?');">
                                        <i class="fas fa-trash"></i>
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
    .btn-success {
        background-color: var(--success-color);
        color: white;
    }
    .btn-success:hover {
        background-color: #218838;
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
    .btn-danger {
        background-color: var(--danger-color);
        color: white;
    }
    .btn-danger:hover {
        background-color: #c82333;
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
    .status-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
    }
    .status-badge.scheduled {
        background-color: #cce5ff;
        color: #0066cc;
    }
    .status-badge.completed {
        background-color: #d4edda;
        color: #155724;
    }
    .status-badge.cancelled {
        background-color: #f8d7da;
        color: #721c24;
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


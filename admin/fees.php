<?php
$page_title = "Fees Management";
include 'header.php';
include 'sidebar.php';

// Handle bulk operations
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bulk_action'])) {
    $action = $_POST['bulk_action'];
    $selected_ids = isset($_POST['selected_fees']) ? $_POST['selected_fees'] : [];

    if (!empty($selected_ids)) {
        if ($action == 'delete') {
            $ids_string = implode(',', array_map('intval', $selected_ids));
            $conn->query("DELETE FROM fees WHERE id IN ($ids_string)");
            $message = "Selected fee records deleted successfully.";
        }
    }
}

// Handle search and filters
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$course = isset($_GET['course']) ? $conn->real_escape_string($_GET['course']) : '';
$status = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : '';
$sort_by = isset($_GET['sort_by']) ? $conn->real_escape_string($_GET['sort_by']) : 'id';
$sort_order = isset($_GET['sort_order']) && $_GET['sort_order'] == 'asc' ? 'ASC' : 'DESC';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 10;
$offset = ($page - 1) * $per_page;

// Build query with filters
$sql = "SELECT f.*, s.student_id, s.first_name, s.last_name, s.course, s.year, s.semester
        FROM fees f
        JOIN students s ON f.student_id = s.id WHERE 1=1";

if ($search) {
    $search_escaped = $conn->real_escape_string($search);
    $sql .= " AND (f.receipt_number LIKE '%$search_escaped%' OR s.student_id LIKE '%$search_escaped%' OR s.first_name LIKE '%$search_escaped%' OR s.last_name LIKE '%$search_escaped%')";
}
if ($course) {
    $sql .= " AND s.course = '$course'";
}
if ($status) {
    $sql .= " AND f.status = '$status'";
}

// Fix: Add condition to exclude deleted records if soft delete is used
// If your fees table has a deleted or is_deleted column, uncomment below
// $sql .= " AND (f.deleted IS NULL OR f.deleted = 0)";

// Get total count for pagination
$count_sql = str_replace("SELECT f.*, s.student_id, s.first_name, s.last_name, s.course, s.year, s.semester", "SELECT COUNT(*)", $sql);
$total_records = $conn->query($count_sql)->fetch_row()[0];
$total_pages = ceil($total_records / $per_page);

// Add sorting and pagination
$sql .= " ORDER BY $sort_by $sort_order LIMIT $per_page OFFSET $offset";

$result = $conn->query($sql);
$fees = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Fix: Ensure amount fields are properly formatted as floats
        $row['amount_payable'] = (float)$row['amount_payable'];
        $row['amount_paid'] = (float)$row['amount_paid'];
        $row['balance_due'] = (float)$row['balance_due'];
        $fees[] = $row;
    }
} else {
    // Debug: Log query error if any
    error_log("Query failed: " . $conn->error);
}

// Get filter options
$courses_result = $conn->query("SELECT DISTINCT course FROM students ORDER BY course");
$courses = [];
while ($row = $courses_result->fetch_assoc()) {
    $courses[] = $row['course'];
}
?>

<main class="main-content">
    <div class="page-header">
        <div class="header-content">
            <div>
                <h2>Fees Management</h2>
                <p>Manage fee collection, payments, and receipts.</p>
            </div>
            <div class="header-stats">
                <span class="stat-item">Total: <?php echo $total_records; ?> records</span>
            </div>
        </div>
    </div>

    <?php if (isset($message)): ?>
        <div class="alert alert-success">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
        <div class="alert alert-success">
            Fee collected successfully!
        </div>
    <?php endif; ?>

    <!-- Advanced Search and Filters -->
    <div class="filters-section">
        <form method="GET" class="advanced-filters">
            <div class="filter-row">
                <div class="filter-group">
                    <label for="search">Search</label>
                    <input type="text" name="search" id="search" placeholder="Receipt No / Student ID" value="<?php echo htmlspecialchars($search); ?>" class="search-input">
                </div>
                <div class="filter-group">
                    <label for="course">Course</label>
                    <select name="course" id="course">
                        <option value="">All Courses</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?php echo htmlspecialchars($c); ?>" <?php echo $course == $c ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="status">Status</label>
                    <select name="status" id="status">
                        <option value="">All Status</option>
                        <option value="Paid" <?php echo $status == 'Paid' ? 'selected' : ''; ?>>Paid</option>
                        <option value="Partial" <?php echo $status == 'Partial' ? 'selected' : ''; ?>>Partial</option>
                        <option value="Pending" <?php echo $status == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    </select>
                </div>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Search
                </button>
                <a href="fees.php" class="btn btn-outline">
                    <i class="fas fa-times"></i> Clear Filters
                </a>
            </div>
        </form>
    </div>

    <!-- Action Bar -->
    <div class="action-bar">
        <div class="action-buttons">
            <a href="fees_add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Collect Fee
            </a>
            <button class="btn btn-outline" onclick="toggleBulkActions()">
                <i class="fas fa-tasks"></i> Bulk Actions
            </button>
        </div>

        <div class="sort-options">
            <label>Sort by:</label>
            <select name="sort_by" onchange="changeSort(this.value)">
                <option value="f.id" <?php echo $sort_by == 'f.id' ? 'selected' : ''; ?>>ID</option>
                <option value="f.receipt_number" <?php echo $sort_by == 'f.receipt_number' ? 'selected' : ''; ?>>Receipt No</option>
                <option value="s.first_name" <?php echo $sort_by == 's.first_name' ? 'selected' : ''; ?>>Student Name</option>
                <option value="f.payment_date" <?php echo $sort_by == 'f.payment_date' ? 'selected' : ''; ?>>Payment Date</option>
                <option value="f.amount_paid" <?php echo $sort_by == 'f.amount_paid' ? 'selected' : ''; ?>>Amount Paid</option>
            </select>
            <button class="sort-toggle" onclick="toggleSortOrder()">
                <i class="fas fa-sort-<?php echo $sort_order == 'ASC' ? 'up' : 'down'; ?>"></i>
            </button>
        </div>
    </div>

    <!-- Bulk Actions Form -->
    <form method="POST" id="bulkForm" style="display: none;">
        <div class="bulk-actions">
            <div class="bulk-selection">
                <label>
                    <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                    Select All
                </label>
                <span id="selectedCount">0 selected</span>
            </div>
            <div class="bulk-buttons">
                <select name="bulk_action" required>
                    <option value="">Choose Action</option>
                    <option value="delete">Delete Selected</option>
                </select>
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to perform this action?')">
                    <i class="fas fa-check"></i> Apply
                </button>
            </div>
        </div>
    </form>

    <!-- Fees Table -->
    <div class="data-table">
        <div class="table-wrapper">
            <table id="feesTable">
                <thead>
                    <tr>
                        <th width="40">
                            <input type="checkbox" id="headerCheckbox" onchange="toggleSelectAll()" style="display: none;">
                        </th>
                        <th>Receipt No</th>
                        <th>Student Name</th>
                        <th>Course</th>
                        <th>Fee Type</th>
                        <th>Amount Payable</th>
                        <th>Amount Paid</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($fees) === 0): ?>
                        <tr><td colspan="12" style="text-align:center;">No fee records found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($fees as $fee): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="selected_fees[]" value="<?php echo $fee['id']; ?>" form="bulkForm" onchange="updateSelectedCount()" style="display: none;">
                                </td>
                                <td><?php echo htmlspecialchars($fee['receipt_number']); ?></td>
                                <td><?php echo htmlspecialchars($fee['first_name'] . ' ' . $fee['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($fee['course']); ?></td>
                                <td><?php echo htmlspecialchars($fee['fee_type']); ?></td>
                                <td>₹<?php echo number_format($fee['amount_payable'], 2); ?></td>
                                <td>₹<?php echo number_format($fee['amount_paid'], 2); ?></td>
                                <td>
                                    <span class="status-badge <?php echo strtolower($fee['status']); ?>">
                                        <?php echo htmlspecialchars($fee['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="fees_view.php?id=<?php echo $fee['id']; ?>" class="btn btn-sm btn-outline" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="fees_edit.php?id=<?php echo $fee['id']; ?>" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="fees_delete.php?id=<?php echo $fee['id']; ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this fee record?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php
            $query_params = $_GET;
            unset($query_params['page']);
            $query_string = http_build_query($query_params);
            if ($query_string) $query_string .= '&';
            ?>

            <?php if ($page > 1): ?>
                <a href="?<?php echo $query_string; ?>page=<?php echo $page - 1; ?>" class="page-link">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
            <?php endif; ?>

            <?php
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);

            for ($i = $start_page; $i <= $end_page; $i++): ?>
                <a href="?<?php echo $query_string; ?>page=<?php echo $i; ?>"
                   class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="?<?php echo $query_string; ?>page=<?php echo $page + 1; ?>" class="page-link">
                    Next <i class="fas fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>

<script>
function toggleBulkActions() {
    const bulkForm = document.getElementById('bulkForm');
    const checkboxes = document.querySelectorAll('input[name="selected_fees[]"]');
    const headerCheckbox = document.getElementById('headerCheckbox');

    if (bulkForm.style.display === 'none' || bulkForm.style.display === '') {
        bulkForm.style.display = 'block';
        checkboxes.forEach(cb => cb.style.display = 'inline-block');
        headerCheckbox.style.display = 'inline-block';
    } else {
        bulkForm.style.display = 'none';
        checkboxes.forEach(cb => cb.style.display = 'none');
        headerCheckbox.style.display = 'none';
    }
}

function toggleSelectAll() {
    const headerCheckbox = document.getElementById('headerCheckbox');
    const checkboxes = document.querySelectorAll('input[name="selected_fees[]"]');

    checkboxes.forEach(cb => {
        cb.checked = headerCheckbox.checked;
    });

    updateSelectedCount();
}

function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('input[name="selected_fees[]"]:checked');
    const count = checkboxes.length;
    document.getElementById('selectedCount').textContent = count + ' selected';
}

function changeSort(sortBy) {
    const url = new URL(window.location);
    url.searchParams.set('sort_by', sortBy);
    window.location.href = url.toString();
}

function toggleSortOrder() {
    const url = new URL(window.location);
    const currentOrder = url.searchParams.get('sort_order') || 'desc';
    const newOrder = currentOrder === 'asc' ? 'desc' : 'asc';
    url.searchParams.set('sort_order', newOrder);
    window.location.href = url.toString();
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

.header-stats {
    display: flex;
    gap: 15px;
}

.stat-item {
    background: #f8f9fa;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    color: #495057;
}

.alert {
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 500;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.filters-section {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    margin-bottom: 20px;
}

.advanced-filters {
    width: 100%;
}

.filter-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 15px;
}

.filter-group {
    display: flex;
    flex-direction: column;
}

.filter-group label {
    margin-bottom: 8px;
    font-weight: 500;
    color: #2c3e50;
    font-size: 14px;
}

.search-input,
.filter-group select {
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

.filter-actions {
    display: flex;
    gap: 10px;
}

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
    flex-wrap: wrap;
}

.sort-options {
    display: flex;
    align-items: center;
    gap: 10px;
}

.sort-options label {
    font-weight: 500;
    color: #2c3e50;
}

.sort-options select {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

.sort-toggle {
    padding: 8px 12px;
    border: 1px solid #ddd;
    background: white;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.sort-toggle:hover {
    background: #f8f9fa;
}

.bulk-actions {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.bulk-selection {
    display: flex;
    align-items: center;
    gap: 15px;
}

.bulk-buttons {
    display: flex;
    gap: 10px;
}

.data-table {
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    overflow: hidden;
}

.table-wrapper {
    overflow-x: auto;
}

#feesTable {
    width: 100%;
    border-collapse: collapse;
}

#feesTable th,
#feesTable td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #f1f2f6;
}

#feesTable th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #2c3e50;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

#feesTable tr:hover {
    background-color: #f8f9fa;
}

.status-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-badge.paid {
    background: #d4edda;
    color: #155724;
}

.status-badge.partial {
    background: #fff3cd;
    color: #856404;
}

.status-badge.pending {
    background: #f8d7da;
    color: #721c24;
}

.action-buttons {
    display: flex;
    gap: 5px;
}

.btn {
    padding: 8px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s ease;
    font-size: 14px;
}

.btn-sm {
    padding: 6px 10px;
    font-size: 12px;
}

.btn-primary {
    background: #4a6bdf;
    color: white;
}

.btn-primary:hover {
    background: #3a5bd9;
    transform: translateY(-1px);
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-success:hover {
    background: #218838;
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

.btn-danger {
    background: #dc3545;
    color: white;
}

.btn-danger:hover {
    background: #c82333;
    transform: translateY(-1px);
}

.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    margin-top: 25px;
}

.page-link {
    padding: 8px 12px;
    border: 1px solid #dee2e6;
    background: white;
    color: #4a6bdf;
    text-decoration: none;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.page-link:hover,
.page-link.active {
    background: #4a6bdf;
    color: white;
    border-color: #4a6bdf;
}

@media (max-width: 768px) {
    .header-content {
        flex-direction: column;
        align-items: flex-start;
    }

    .action-bar {
        flex-direction: column;
        align-items: stretch;
    }

    .filter-row {
        grid-template-columns: 1fr;
    }

    .bulk-actions {
        flex-direction: column;
        align-items: stretch;
    }

    #feesTable {
        font-size: 14px;
    }

    #feesTable th,
    #feesTable td {
        padding: 8px 10px;
    }
}
</style>

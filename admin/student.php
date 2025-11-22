<?php
$page_title = "Student Management";
include 'header.php';
include 'sidebar.php';



// Handle bulk operations
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bulk_action'])) {
    $action = $_POST['bulk_action'];
    $selected_ids = isset($_POST['selected_students']) ? $_POST['selected_students'] : [];

    if (!empty($selected_ids)) {
        if ($action == 'delete') {
            $ids_string = implode(',', array_map('intval', $selected_ids));
            $conn->query("DELETE FROM students WHERE id IN ($ids_string)");
            $message = "Selected students deleted successfully.";
        } elseif ($action == 'activate') {
            $ids_string = implode(',', array_map('intval', $selected_ids));
            $conn->query("UPDATE students SET status = 'Active' WHERE id IN ($ids_string)");
            $message = "Selected students activated successfully.";
        } elseif ($action == 'deactivate') {
            $ids_string = implode(',', array_map('intval', $selected_ids));
            $conn->query("UPDATE students SET status = 'Inactive' WHERE id IN ($ids_string)");
            $message = "Selected students deactivated successfully.";
        }
    }
}

// Handle search and filters
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$course = isset($_GET['course']) ? $conn->real_escape_string($_GET['course']) : '';
$year = isset($_GET['year']) ? $conn->real_escape_string($_GET['year']) : '';
$gender = isset($_GET['gender']) ? $conn->real_escape_string($_GET['gender']) : '';
$status = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : '';
$sort_by = isset($_GET['sort_by']) ? $conn->real_escape_string($_GET['sort_by']) : 'id';
$sort_order = isset($_GET['sort_order']) && $_GET['sort_order'] == 'asc' ? 'ASC' : 'ASC';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 10;
$offset = ($page - 1) * $per_page;

// Build query with filters
$sql = "SELECT * FROM students WHERE 1=1";

if ($search) {
    $search_escaped = $conn->real_escape_string($search);
    $sql .= " AND (student_id LIKE '%$search_escaped%' OR first_name LIKE '%$search_escaped%' OR last_name LIKE '%$search_escaped%' OR email LIKE '%$search_escaped%' OR phone LIKE '%$search_escaped%')";
}
if ($course) {
    $sql .= " AND course = '$course'";
}
if ($year) {
    $sql .= " AND year = '$year'";
}
if ($gender) {
    $sql .= " AND gender = '$gender'";
}
if ($status) {
    $sql .= " AND status = '$status'";
}

// Get total count for pagination
$count_sql = str_replace("SELECT *", "SELECT COUNT(*)", $sql);
$total_records = $conn->query($count_sql)->fetch_row()[0];
$total_pages = ceil($total_records / $per_page);

// Add sorting and pagination
$sql .= " ORDER BY $sort_by $sort_order LIMIT $per_page OFFSET $offset";

$result = $conn->query($sql);
$students = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}

// Get filter options
$courses_result = $conn->query("SELECT DISTINCT course FROM students ORDER BY course");
$courses = [];
while ($row = $courses_result->fetch_assoc()) {
    $courses[] = $row['course'];
}

$years_result = $conn->query("SELECT DISTINCT year FROM students ORDER BY year");
$years = [];
while ($row = $years_result->fetch_assoc()) {
    $years[] = $row['year'];
}
?>

<main class="main-content">
    <div class="page-header">
        <div class="header-content">
            <div>
                <h2>Student Management</h2>
                <p>Manage student information, enrollment, and records.</p>
            </div>
            <div class="header-stats">
                <span class="stat-item">Total: <?php echo $total_records; ?> students</span>
            </div>
        </div>
    </div>

    <?php if (isset($message)): ?>
        <div class="alert alert-success">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <!-- Advanced Search and Filters -->
    <div class="filters-section">
        <form method="GET" class="advanced-filters">
            <div class="filter-row">
                <div class="filter-group">
                    <label for="search">Search</label>
                    <input type="text" name="search" id="search" placeholder="Student ID" value="<?php echo htmlspecialchars($search); ?>" class="search-input">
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
                    <label for="year">Year</label>
                    <select name="year" id="year">
                        <option value="">All Years</option>
                        <?php foreach ($years as $y): ?>
                            <option value="<?php echo htmlspecialchars($y); ?>" <?php echo $year == $y ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($y); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
               
                <div class="filter-group">
                    <label for="status">Status</label>
                    <select name="status" id="status">
                        <option value="">All Status</option>
                        <option value="Active" <?php echo $status == 'Active' ? 'selected' : ''; ?>>Active</option>
                        <option value="Inactive" <?php echo $status == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Search
                </button>
                <a href="student.php" class="btn btn-outline">
                    <i class="fas fa-times"></i> Clear Filters
                </a>
            </div>
        </form>
    </div>

    <!-- Action Bar -->
    <div class="action-bar">
        <div class="action-buttons">
            <a href="student_add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Student
            </a>
            <button class="btn btn-outline" onclick="toggleBulkActions()">
                <i class="fas fa-tasks"></i> Bulk Actions
            </button>
        </div>

        <div class="sort-options">
            <label>Sort by:</label>
            <select name="sort_by" onchange="changeSort(this.value)">
                <option value="id" <?php echo $sort_by == 'id' ? 'selected' : ''; ?>>ID</option>
                <option value="first_name" <?php echo $sort_by == 'first_name' ? 'selected' : ''; ?>>Name</option>
                <option value="student_id" <?php echo $sort_by == 'student_id' ? 'selected' : ''; ?>>Student ID</option>
                <option value="course" <?php echo $sort_by == 'course' ? 'selected' : ''; ?>>Course</option>
                <option value="created_at" <?php echo $sort_by == 'created_at' ? 'selected' : ''; ?>>Date Added</option>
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
                    <option value="activate">Activate Selected</option>
                    <option value="deactivate">Deactivate Selected</option>
                    <option value="delete">Delete Selected</option>
                </select>
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to perform this action?')">
                    <i class="fas fa-check"></i> Apply
                </button>
            </div>
        </div>
    </form>

    <!-- Students Table -->
    <div class="data-table">
        <div class="table-wrapper">
            <table id="studentTable">
                <thead>
                    <tr>
                        <th width="40">
                            <input type="checkbox" id="headerCheckbox" onchange="toggleSelectAll()" style="display: none;">
                        </th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) === 0): ?>
                        <tr><td colspan="10" style="text-align:center;">No students found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="selected_students[]" value="<?php echo $student['id']; ?>" form="bulkForm" onchange="updateSelectedCount()" style="display: none;">
                                </td>
                                <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                                <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($student['course']); ?></td>
                                <td><?php echo htmlspecialchars($student['year']); ?></td>
                                <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                <td><?php echo htmlspecialchars($student['email']); ?></td>
                                <td>
                                    <span class="status-badge <?php echo strtolower($student['status']); ?>">
                                        <?php echo htmlspecialchars($student['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="student_view.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-outline" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="student_edit.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="student_delete.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this student?');">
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
    const checkboxes = document.querySelectorAll('input[name="selected_students[]"]');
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
    const checkboxes = document.querySelectorAll('input[name="selected_students[]"]');

    checkboxes.forEach(cb => {
        cb.checked = headerCheckbox.checked;
    });

    updateSelectedCount();
}

function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('input[name="selected_students[]"]:checked');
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

#studentTable {
    width: 100%;
    border-collapse: collapse;
}

#studentTable th,
#studentTable td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #f1f2f6;
}

#studentTable th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #2c3e50;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

#studentTable tr:hover {
    background-color: #f8f9fa;
}

.status-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-badge.active {
    background: #d4edda;
    color: #155724;
}

.status-badge.inactive {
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

    #studentTable {
        font-size: 14px;
    }

    #studentTable th,
    #studentTable td {
        padding: 8px 10px;
    }
}
</style>


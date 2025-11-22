<?php
$page_title = "Faculty Management";
include 'header.php';
include 'sidebar.php';

// Handle search and filters
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$department = isset($_GET['department']) ? $conn->real_escape_string($_GET['department']) : '';

// Build query with filters
$sql = "SELECT * FROM faculty WHERE 1=1";

if ($search) {
    $search_escaped = $conn->real_escape_string($search);
    $sql .= " AND (faculty_id LIKE '%$search_escaped%' OR first_name LIKE '%$search_escaped%' OR last_name LIKE '%$search_escaped%' OR designation LIKE '%$search_escaped%')";
}
if ($department) {
    $sql .= " AND department = '$department'";
}

$sql .= " ORDER BY id DESC";

$result = $conn->query($sql);
$faculty = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $faculty[] = $row;
    }
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Faculty Management</h2>
        <p>Manage faculty information, profiles, and records.</p>
    </div>

    <div class="action-bar">
        <div class="action-buttons">
            <a href="faculty_add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Faculty
            </a>
        </div>

        <form method="GET" class="search-filter" style="gap: 15px; align-items: center;">
            <input type="text" name="search" placeholder="Search by name, faculty ID, designation..." value="<?php echo htmlspecialchars($search); ?>" class="search-box" style="padding: 10px 15px; border-radius: 5px; border: 1px solid #ddd; width: 300px;">
            <select name="department" class="filter-dropdown" style="padding: 10px 15px; border-radius: 5px; border: 1px solid #ddd;">
                <option value="">All Departments</option>
                <?php
                $departments = ['Computer Science', 'Engineering', 'Management', 'Science','Commerce', 'Arts'];
                foreach ($departments as $dept) {
                    $selected = ($department == $dept) ? 'selected' : '';
                    echo "<option value=\"$dept\" $selected>$dept</option>";
                }
                ?>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>
    </div>

    <div class="data-table">
        <div class="table-wrapper">
            <table id="facultyTable">
                <thead>
                    <tr>
                        <th>Faculty ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Department</th>
                        <th>Designation</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($faculty) === 0): ?>
                        <tr><td colspan="8" style="text-align:center;">No faculty found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($faculty as $member): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($member['faculty_id']); ?></td>
                                <td><?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($member['gender']); ?></td>
                                <td><?php echo htmlspecialchars($member['department']); ?></td>
                                <td><?php echo htmlspecialchars($member['designation']); ?></td>
                                <td><?php echo htmlspecialchars($member['phone']); ?></td>
                                <td><?php echo htmlspecialchars($member['email']); ?></td>
                                <td>
                                    <a href="faculty_view.php?id=<?php echo $member['id']; ?>" class="btn btn-sm btn-outline" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="faculty_edit.php?id=<?php echo $member['id']; ?>" class="btn btn-sm btn-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="faculty_delete.php?id=<?php echo $member['id']; ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this faculty member?');">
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


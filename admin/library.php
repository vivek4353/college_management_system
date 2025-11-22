<?php
$page_title = "Library Management";
include 'header.php';
include 'sidebar.php';

// Handle bulk delete
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bulk_action']) && $_POST['bulk_action'] == 'delete') {
    if (isset($_POST['selected_books']) && is_array($_POST['selected_books'])) {
        $selected_ids = array_map('intval', $_POST['selected_books']);
        $ids_string = implode(',', $selected_ids);
        $delete_sql = "DELETE FROM library_books WHERE id IN ($ids_string)";
        if ($conn->query($delete_sql)) {
            echo "<script>alert('Selected books deleted successfully.');</script>";
        } else {
            echo "<script>alert('Error deleting books.');</script>";
        }
    }
}

// Handle search and filters
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';
$status = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : '';

// Build query with filters
$sql = "SELECT * FROM library_books WHERE 1=1";

if ($search) {
    $search_escaped = $conn->real_escape_string($search);
    $sql .= " AND (book_title LIKE '%$search_escaped%' OR author LIKE '%$search_escaped%' OR isbn LIKE '%$search_escaped%')";
}
if ($category) {
    $sql .= " AND category = '$category'";
}
if ($status) {
    $sql .= " AND status = '$status'";
}

$sql .= " ORDER BY book_title ASC";

$result = $conn->query($sql);
$books = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
}

// Get unique categories for filter
$category_sql = "SELECT DISTINCT category FROM library_books WHERE category IS NOT NULL AND category != '' ORDER BY category";
$category_result = $conn->query($category_sql);
$categories = [];
if ($category_result) {
    while ($row = $category_result->fetch_assoc()) {
        $categories[] = $row['category'];
    }
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Library Management</h2>
        <p>Manage library books, inventory, and circulation.</p>
    </div>

    <div class="action-bar">
        <div class="action-buttons">
            <a href="library_add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Book
            </a>
            <a href="issued_books.php" class="btn btn-info">
                <i class="fas fa-book-open"></i> Issued Books
            </a>
        </div>

        <form method="GET" class="search-filter" style="gap: 15px; align-items: center;">
            <input type="text" name="search" placeholder="Search by title, author, ISBN..." value="<?php echo htmlspecialchars($search); ?>" class="search-box" style="padding: 10px 15px; border-radius: 5px; border: 1px solid #ddd; width: 300px;">
            <select name="category" class="filter-dropdown" style="padding: 10px 15px; border-radius: 5px; border: 1px solid #ddd;">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $category == $cat ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat); ?></option>
                <?php endforeach; ?>
            </select>
            <select name="status" class="filter-dropdown" style="padding: 10px 15px; border-radius: 5px; border: 1px solid #ddd;">
                <option value="">All Status</option>
                <option value="Available" <?php echo $status == 'Available' ? 'selected' : ''; ?>>Available</option>
                <option value="Out of Stock" <?php echo $status == 'Out of Stock' ? 'selected' : ''; ?>>Out of Stock</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>
    </div>

    

    <div class="data-table">
        <div class="table-wrapper">
            <form method="POST" id="bulk_form">
                <table id="booksTable">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Total Copies</th>
                            <th>Available</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($books) === 0): ?>
                            <tr><td colspan="9" style="text-align:center;">No books found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($books as $book): ?>
                                <tr class="<?php echo $book['available_copies'] <= 1 ? 'low-stock' : ''; ?>">
                                    <td><?php echo htmlspecialchars($book['book_title']); ?></td>
                                    <td><?php echo htmlspecialchars($book['author']); ?></td>
                                    <td><?php echo htmlspecialchars($book['category'] ?: 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($book['total_copies']); ?></td>
                                    <td><?php echo htmlspecialchars($book['available_copies']); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo strtolower(str_replace(' ', '-', $book['status'])); ?>">
                                            <?php echo htmlspecialchars($book['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="library_view.php?id=<?php echo $book['id']; ?>" class="btn btn-sm btn-outline" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="library_edit.php?id=<?php echo $book['id']; ?>" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="issue_book.php?book_id=<?php echo $book['id']; ?>" class="btn btn-sm btn-warning" title="Issue Book">
                                            <i class="fas fa-hand-holding"></i>
                                        </a>
                                        <a href="library_delete.php?id=<?php echo $book['id']; ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this book?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </form>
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
    .btn-info {
        background-color: #17a2b8;
        color: white;
    }
    .btn-info:hover {
        background-color: #138496;
    }
    .btn-warning {
        background-color: #ffc107;
        color: #212529;
    }
    .btn-warning:hover {
        background-color: #e0a800;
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
    .low-stock {
        background-color: #fff3cd !important;
    }
    .status-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
    }
    .status-badge.available {
        background-color: #d4edda;
        color: #155724;
    }
    .status-badge.out-of-stock {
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

<script>
document.getElementById('select_all').addEventListener('change', function() {
    var checkboxes = document.querySelectorAll('input[name="selected_books[]"]');
    for (var checkbox of checkboxes) {
        checkbox.checked = this.checked;
    }
});
</script>


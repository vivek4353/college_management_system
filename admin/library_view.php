<?php
$page_title = "View Book";
include 'header.php';
include 'sidebar.php';

// Get book ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: library.php");
    exit();
}

// Fetch book data
$sql = "SELECT * FROM library_books WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: library.php");
    exit();
}

$book = $result->fetch_assoc();
$stmt->close();

// Fetch issued books for this book
$issued_sql = "SELECT ib.*, s.first_name, s.last_name, s.roll_number, s.student_id
               FROM issued_books ib
               LEFT JOIN students s ON ib.student_id = s.id
               WHERE ib.book_id = ? AND ib.status = 'Issued'
               ORDER BY ib.issue_date DESC";
$issued_stmt = $conn->prepare($issued_sql);
$issued_stmt->bind_param("i", $id);
$issued_stmt->execute();
$issued_result = $issued_stmt->get_result();
$issued_books = [];
while ($row = $issued_result->fetch_assoc()) {
    $issued_books[] = $row;
}
$issued_stmt->close();
?>

<main class="main-content">
    <div class="page-header">
        <h2>Book Details</h2>
        <p>View complete information for "<?php echo htmlspecialchars($book['book_title']); ?>"</p>
    </div>

    <div class="data-table" style="padding: 25px;">
        <div class="book-details">
            <div class="book-header">
                <div class="book-avatar">
                    <i class="fas fa-book" style="font-size: 48px; color: var(--primary-color);"></i>
                </div>
                <div class="book-info">
                    <h3><?php echo htmlspecialchars($book['book_title']); ?></h3>
                    <p><strong>Author:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
                    <p><strong>Category:</strong> <?php echo htmlspecialchars($book['category'] ?: 'N/A'); ?></p>
                    <p><strong>ISBN:</strong> <?php echo htmlspecialchars($book['isbn'] ?: 'N/A'); ?></p>
                    <p><strong>Status:</strong>
                        <span class="status-badge <?php echo strtolower(str_replace(' ', '-', $book['status'])); ?>">
                            <?php echo htmlspecialchars($book['status']); ?>
                        </span>
                    </p>
                </div>
            </div>

            <div class="book-sections">
                <div class="book-section">
                    <h4>Book Information</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Publisher:</span>
                            <span class="info-value"><?php echo htmlspecialchars($book['publisher'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Publication Year:</span>
                            <span class="info-value"><?php echo htmlspecialchars($book['publication_year'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Total Copies:</span>
                            <span class="info-value"><?php echo htmlspecialchars($book['total_copies']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Available Copies:</span>
                            <span class="info-value"><?php echo htmlspecialchars($book['available_copies']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Location:</span>
                            <span class="info-value"><?php echo htmlspecialchars($book['location'] ?: 'N/A'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Created:</span>
                            <span class="info-value"><?php echo date('d/m/Y', strtotime($book['created_at'])); ?></span>
                        </div>
                    </div>
                </div>

                <?php if ($book['description']): ?>
                <div class="book-section">
                    <h4>Description</h4>
                    <p><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
                </div>
                <?php endif; ?>

                <?php if (count($issued_books) > 0): ?>
                <div class="book-section">
                    <h4>Currently Issued (<?php echo count($issued_books); ?>)</h4>
                    <div class="issued-list">
                        <?php foreach ($issued_books as $issued): ?>
                        <div class="issued-item">
                            <div class="issued-info">
                                <strong><?php echo htmlspecialchars($issued['first_name'] . ' ' . $issued['last_name']); ?></strong>
                                <span><?php echo htmlspecialchars($issued['student_id'] . ' (' . $issued['roll_number'] . ')'); ?></span>
                            </div>
                            <div class="issued-dates">
                                <span>Issued: <?php echo date('d/m/Y', strtotime($issued['issue_date'])); ?></span>
                                <span>Due: <?php echo date('d/m/Y', strtotime($issued['due_date'])); ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
            <a href="library_edit.php?id=<?php echo $book['id']; ?>" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px; margin-right: 10px;">Edit Book</a>
            <a href="issue_book.php?book_id=<?php echo $book['id']; ?>" class="btn btn-warning" style="padding: 12px 30px; font-size: 16px; margin-right: 10px;">Issue Book</a>
            <a href="library.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px;">Back to List</a>
        </div>
    </div>
</main>

<style>
    .book-details {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }
    .book-header {
        display: flex;
        align-items: center;
        gap: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    .book-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid var(--primary-color);
    }
    .book-info h3 {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 10px;
        color: var(--dark-color);
    }
    .book-info p {
        margin-bottom: 5px;
        font-size: 14px;
    }
    .book-sections {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .book-section {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
    }
    .book-section h4 {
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
    .status-badge.available {
        background-color: #d4edda;
        color: #155724;
    }
    .status-badge.out-of-stock {
        background-color: #f8d7da;
        color: #721c24;
    }
    .issued-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .issued-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        background-color: white;
        border-radius: 5px;
        border: 1px solid #eee;
    }
    .issued-info strong {
        display: block;
        font-size: 14px;
        color: var(--dark-color);
    }
    .issued-info span {
        font-size: 12px;
        color: var(--secondary-color);
    }
    .issued-dates {
        text-align: right;
    }
    .issued-dates span {
        display: block;
        font-size: 12px;
        color: var(--dark-color);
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
</style>

<?php
$page_title = "Edit Book";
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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input
    $book_title = sanitize($_POST['book_title']);
    $author = sanitize($_POST['author']);
    $isbn = sanitize($_POST['isbn']);
    $category = sanitize($_POST['category']);
    $publisher = sanitize($_POST['publisher']);
    $publication_year = sanitize($_POST['publication_year']);
    $total_copies = sanitize($_POST['total_copies']);
    $location = sanitize($_POST['location']);
    $description = sanitize($_POST['description']);

    // Calculate available_copies: existing issued + new total - old total
    $issued_count = $conn->query("SELECT COUNT(*) as issued FROM issued_books WHERE book_id = $id AND status = 'Issued'")->fetch_assoc()['issued'];
    $available_copies = $total_copies - $issued_count;

    // Determine status
    $status = $available_copies > 0 ? 'Available' : 'Out of Stock';

    // Update database
    $sql = "UPDATE library_books SET book_title = ?, author = ?, isbn = ?, category = ?, publisher = ?, publication_year = ?, total_copies = ?, available_copies = ?, location = ?, description = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssssssi", $book_title, $author, $isbn, $category, $publisher, $publication_year, $total_copies, $available_copies, $location, $description, $status, $id);

    if ($stmt->execute()) {
        $success = "Book updated successfully!";
        // Refresh book data
        $sql = "SELECT * FROM library_books WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $book = $result->fetch_assoc();
        $stmt->close();
    } else {
        $error = "Error updating book: " . $conn->error;
    }
    $stmt->close();
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Edit Book</h2>
        <p>Update information for "<?php echo htmlspecialchars($book['book_title']); ?>"</p>
    </div>

    <?php if (isset($error)): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($success)): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="data-table" style="padding: 25px;">
        <div class="form-section">
            <h4>Book Information</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="bookTitle">Book Title *</label>
                    <input type="text" class="form-control" id="bookTitle" name="book_title" value="<?php echo htmlspecialchars($book['book_title']); ?>" required placeholder="Enter book title">
                </div>
                <div class="form-group">
                    <label for="author">Author *</label>
                    <input type="text" class="form-control" id="author" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required placeholder="Enter author name">
                </div>
                <div class="form-group">
                    <label for="isbn">ISBN</label>
                    <input type="text" class="form-control" id="isbn" name="isbn" value="<?php echo htmlspecialchars($book['isbn'] ?: ''); ?>" placeholder="Enter ISBN (optional)">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="category">Category *</label>
                    <select class="form-control" id="category" name="category" required>
                        <option value="">Select Category</option>
                        <?php
                        $categories = ['Science', 'Commerce', 'Arts', 'Technology', 'Literature', 'History', 'Mathematics', 'Other'];
                        foreach ($categories as $cat) {
                            $selected = ($cat == $book['category']) ? 'selected' : '';
                            echo "<option value=\"$cat\" $selected>$cat</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="publisher">Publisher</label>
                    <input type="text" class="form-control" id="publisher" name="publisher" value="<?php echo htmlspecialchars($book['publisher'] ?: ''); ?>" placeholder="Enter publisher">
                </div>
                <div class="form-group">
                    <label for="publicationYear">Publication Year</label>
                    <input type="number" class="form-control" id="publicationYear" name="publication_year" value="<?php echo htmlspecialchars($book['publication_year'] ?: ''); ?>" min="1000" max="<?php echo date('Y'); ?>" placeholder="e.g., 2023">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="totalCopies">Total Copies *</label>
                    <input type="number" class="form-control" id="totalCopies" name="total_copies" value="<?php echo htmlspecialchars($book['total_copies']); ?>" required min="1" placeholder="Enter total copies">
                </div>
                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" class="form-control" id="location" name="location" value="<?php echo htmlspecialchars($book['location'] ?: ''); ?>" placeholder="e.g., Shelf A-1">
                </div>
                <div class="form-group">
                    <label for="availableCopies">Available Copies</label>
                    <input type="number" class="form-control" id="availableCopies" value="<?php echo htmlspecialchars($book['available_copies']); ?>" readonly>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Enter book description (optional)"><?php echo htmlspecialchars($book['description'] ?: ''); ?></textarea>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">Update Book</button>
            <a href="library_view.php?id=<?php echo $book['id']; ?>" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">View Details</a>
            <a href="library.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">Back to List</a>
        </div>
    </form>
</main>

<style>
    .form-section {
        margin-bottom: 25px;
    }
    .form-section h4 {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 15px;
        color: var(--dark-color);
        padding-bottom: 8px;
        border-bottom: 1px solid #eee;
    }
    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }
    .form-group {
        margin-bottom: 15px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--dark-color);
    }
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
        transition: border-color 0.3s ease;
    }
    .form-control:focus {
        border-color: var(--primary-color);
        outline: none;
    }
    .form-control[readonly] {
        background-color: #f8f9fa;
        cursor: not-allowed;
    }
    textarea.form-control {
        resize: vertical;
        min-height: 80px;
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

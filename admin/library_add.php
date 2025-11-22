<?php
$page_title = "Add New Book";
include 'header.php';
include 'sidebar.php';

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

    // Set available_copies to total_copies initially
    $available_copies = $total_copies;

    // Determine status
    $status = $available_copies > 0 ? 'Available' : 'Out of Stock';

    // Insert into database
    $sql = "INSERT INTO library_books (book_title, author, isbn, category, publisher, publication_year, total_copies, available_copies, location, description, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssssss", $book_title, $author, $isbn, $category, $publisher, $publication_year, $total_copies, $available_copies, $location, $description, $status);

    if ($stmt->execute()) {
        $success = "Book added successfully!";
        header("Location: library.php?success=1");
        exit();
    } else {
        $error = "Error adding book: " . $conn->error;
    }
    $stmt->close();
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Add New Book</h2>
        <p>Enter book details to add a new book to the library.</p>
    </div>

    <?php if (isset($error)): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="data-table" style="padding: 25px;">
        <div class="form-section">
            <h4>Book Information</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="bookTitle">Book Title *</label>
                    <input type="text" class="form-control" id="bookTitle" name="book_title" required placeholder="Enter book title">
                </div>
                <div class="form-group">
                    <label for="author">Author *</label>
                    <input type="text" class="form-control" id="author" name="author" required placeholder="Enter author name">
                </div>
                <div class="form-group">
                    <label for="isbn">ISBN</label>
                    <input type="text" class="form-control" id="isbn" name="isbn" placeholder="Enter ISBN (optional)">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="category">Category *</label>
                    <select class="form-control" id="category" name="category" required>
                        <option value="">Select Category</option>
                        <option value="Science">Science</option>
                        <option value="Commerce">Commerce</option>
                        <option value="Arts">Arts</option>
                        <option value="Technology">Technology</option>
                        <option value="Literature">Literature</option>
                        <option value="History">History</option>
                        <option value="Mathematics">Mathematics</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="publisher">Publisher</label>
                    <input type="text" class="form-control" id="publisher" name="publisher" placeholder="Enter publisher">
                </div>
                <div class="form-group">
                    <label for="publicationYear">Publication Year</label>
                    <input type="number" class="form-control" id="publicationYear" name="publication_year" min="1000" max="<?php echo date('Y'); ?>" placeholder="e.g., 2023">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="totalCopies">Total Copies *</label>
                    <input type="number" class="form-control" id="totalCopies" name="total_copies" required min="1" placeholder="Enter total copies">
                </div>
                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" class="form-control" id="location" name="location" placeholder="e.g., Shelf A-1">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Enter book description (optional)"></textarea>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">Add Book</button>
            <a href="library.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">Cancel</a>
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

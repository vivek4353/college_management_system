<?php
$page_title = "Issue Book";
include 'header.php';
include 'sidebar.php';

// Get book ID from URL if provided
$book_id = isset($_GET['book_id']) ? (int)$_GET['book_id'] : 0;

// Fetch book data if book_id provided
$book = null;
if ($book_id > 0) {
    $sql = "SELECT * FROM library_books WHERE id = ? AND available_copies > 0";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $book = $result->fetch_assoc();
    }
    $stmt->close();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $selected_book_id = sanitize($_POST['book_id']);
    $user_type = sanitize($_POST['user_type']);
    $user_id = sanitize($_POST['user_id']);
    $issue_date = sanitize($_POST['issue_date']);
    $due_date = sanitize($_POST['due_date']);

    // Validate inputs
    $errors = [];

    if (!$selected_book_id) $errors[] = "Please select a book.";
    if (!$user_id) $errors[] = "Please select a user.";
    if (!$issue_date) $errors[] = "Please enter issue date.";
    if (!$due_date) $errors[] = "Please enter due date.";

    if (empty($errors)) {
        // Check if book is available
        $book_check = $conn->query("SELECT available_copies FROM library_books WHERE id = $selected_book_id")->fetch_assoc();
        if ($book_check['available_copies'] <= 0) {
            $errors[] = "Book is not available.";
        }

        // Check if user already has this book issued
        $existing_issue = $conn->query("SELECT id FROM issued_books WHERE book_id = $selected_book_id AND student_id = $user_id AND status = 'Issued'")->num_rows;
        if ($existing_issue > 0) {
            $errors[] = "This user already has this book issued.";
        }

        // Check user's issued books limit (max 3 books)
        $user_issued_count = $conn->query("SELECT COUNT(*) as count FROM issued_books WHERE student_id = $user_id AND status = 'Issued'")->fetch_assoc()['count'];
        if ($user_issued_count >= 3) {
            $errors[] = "User has reached the maximum limit of 3 issued books.";
        }
    }

    if (empty($errors)) {
        // Insert into issued_books
        $sql = "INSERT INTO issued_books (student_id, book_id, issue_date, due_date, status) VALUES (?, ?, ?, ?, 'Issued')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiss", $user_id, $selected_book_id, $issue_date, $due_date);

        if ($stmt->execute()) {
            // Update available copies
            $conn->query("UPDATE library_books SET available_copies = available_copies - 1, updated_at = CURRENT_TIMESTAMP WHERE id = $selected_book_id");

            // Update status if no copies left
            $available_check = $conn->query("SELECT available_copies FROM library_books WHERE id = $selected_book_id")->fetch_assoc();
            if ($available_check['available_copies'] == 0) {
                $conn->query("UPDATE library_books SET status = 'Out of Stock' WHERE id = $selected_book_id");
            }

            $success = "Book issued successfully!";
            header("Location: issued_books.php?success=1");
            exit();
        } else {
            $error = "Error issuing book: " . $conn->error;
        }
        $stmt->close();
    } else {
        $error = implode("<br>", $errors);
    }
}

// Get all available books
$books_sql = "SELECT id, book_title, author, available_copies FROM library_books WHERE available_copies > 0 ORDER BY book_title";
$books_result = $conn->query($books_sql);
$available_books = [];
while ($row = $books_result->fetch_assoc()) {
    $available_books[] = $row;
}

// Get students and faculty
$students_sql = "SELECT id, student_id, roll_number, first_name, last_name FROM students WHERE status = 'Active' ORDER BY first_name";
$students_result = $conn->query($students_sql);
$students = [];
while ($row = $students_result->fetch_assoc()) {
    $students[] = $row;
}

$faculty_sql = "SELECT id, faculty_id, first_name, last_name FROM faculty WHERE status = 'Active' ORDER BY first_name";
$faculty_result = $conn->query($faculty_sql);
$faculty = [];
while ($row = $faculty_result->fetch_assoc()) {
    $faculty[] = $row;
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Issue Book</h2>
        <p>Issue a book to a student or faculty member.</p>
    </div>

    <?php if (isset($error)): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="data-table" style="padding: 25px;">
        <div class="form-section">
            <h4>Issue Details</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="bookSelect">Select Book *</label>
                    <select class="form-control" id="bookSelect" name="book_id" required>
                        <option value="">Choose a book...</option>
                        <?php foreach ($available_books as $b): ?>
                            <option value="<?php echo $b['id']; ?>" <?php echo ($book && $book['id'] == $b['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($b['book_title'] . ' by ' . $b['author'] . ' (' . $b['available_copies'] . ' available)'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="userType">User Type *</label>
                    <select class="form-control" id="userType" name="user_type" required>
                        <option value="student">Student</option>
                        <option value="faculty">Faculty</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="userSelect">Select User *</label>
                    <select class="form-control" id="userSelect" name="user_id" required>
                        <option value="">Choose a user...</option>
                        <!-- Options will be populated by JavaScript -->
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="issueDate">Issue Date *</label>
                    <input type="date" class="form-control" id="issueDate" name="issue_date" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group">
                    <label for="dueDate">Due Date *</label>
                    <input type="date" class="form-control" id="dueDate" name="due_date" value="<?php echo date('Y-m-d', strtotime('+14 days')); ?>" required>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">Issue Book</button>
            <a href="library.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">Cancel</a>
        </div>
    </form>
</main>

<script>
document.getElementById('userType').addEventListener('change', function() {
    const userType = this.value;
    const userSelect = document.getElementById('userSelect');
    userSelect.innerHTML = '<option value="">Choose a user...</option>';

    if (userType === 'student') {
        <?php foreach ($students as $student): ?>
        userSelect.innerHTML += '<option value="<?php echo $student['id']; ?>"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name'] . ' (' . $student['student_id'] . ' - ' . $student['roll_number'] . ')'); ?></option>';
        <?php endforeach; ?>
    } else if (userType === 'faculty') {
        <?php foreach ($faculty as $fac): ?>
        userSelect.innerHTML += '<option value="<?php echo $fac['id']; ?>"><?php echo htmlspecialchars($fac['first_name'] . ' ' . $fac['last_name'] . ' (' . $fac['faculty_id'] . ')'); ?></option>';
        <?php endforeach; ?>
    }
});

// Trigger change on page load if book is pre-selected
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('userType').dispatchEvent(new Event('change'));
});
</script>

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

<?php
$page_title = "Return Book";
include 'header.php';
include 'sidebar.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['return_book'])) {
    $issued_id = sanitize($_POST['issued_id']);
    $return_date = sanitize($_POST['return_date']);
    $fine = (float)sanitize($_POST['fine']);

    // Update issued_books
    $sql = "UPDATE issued_books SET return_date = ?, fine = ?, status = 'Returned', updated_at = CURRENT_TIMESTAMP WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdi", $return_date, $fine, $issued_id);

    if ($stmt->execute()) {
        // Get book_id to update available copies
        $book_query = $conn->query("SELECT book_id FROM issued_books WHERE id = $issued_id");
        $book_id = $book_query->fetch_assoc()['book_id'];

        // Update available copies
        $conn->query("UPDATE library_books SET available_copies = available_copies + 1, status = 'Available', updated_at = CURRENT_TIMESTAMP WHERE id = $book_id");

        $success = "Book returned successfully!";
        header("Location: issued_books.php?success=1");
        exit();
    } else {
        $error = "Error returning book: " . $conn->error;
    }
    $stmt->close();
}

// Get issued books with details
$sql = "SELECT ib.*, lb.book_title, lb.author, s.first_name, s.last_name, s.student_id, s.roll_number
        FROM issued_books ib
        JOIN library_books lb ON ib.book_id = lb.id
        LEFT JOIN students s ON ib.student_id = s.id
        WHERE ib.status = 'Issued'
        ORDER BY ib.due_date ASC";
$result = $conn->query($sql);
$issued_books = [];
while ($row = $result->fetch_assoc()) {
    // Calculate overdue days and fine
    $due_date = strtotime($row['due_date']);
    $today = strtotime(date('Y-m-d'));
    $overdue_days = max(0, ($today - $due_date) / (60*60*24));
    $row['overdue_days'] = floor($overdue_days);
    $row['fine'] = $row['overdue_days'] * 1; // 1 rupee per day
    $issued_books[] = $row;
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Return Book</h2>
        <p>Process book returns and calculate fines for overdue books.</p>
    </div>

    <?php if (isset($error)): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="data-table">
        <div class="table-wrapper">
            <table id="issuedBooksTable">
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Student</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Overdue Days</th>
                        <th>Fine (₹)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($issued_books) === 0): ?>
                        <tr><td colspan="8" style="text-align:center;">No books currently issued.</td></tr>
                    <?php else: ?>
                        <?php foreach ($issued_books as $issued): ?>
                            <tr class="<?php echo $issued['overdue_days'] > 0 ? 'overdue' : ''; ?>">
                                <td><?php echo htmlspecialchars($issued['book_title']); ?></td>
                                <td><?php echo htmlspecialchars($issued['author']); ?></td>
                                <td><?php echo htmlspecialchars($issued['first_name'] . ' ' . $issued['last_name'] . ' (' . $issued['student_id'] . ')'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($issued['issue_date'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($issued['due_date'])); ?></td>
                                <td><?php echo $issued['overdue_days']; ?></td>
                                <td>₹<?php echo number_format($issued['fine'], 2); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-success return-btn" data-id="<?php echo $issued['id']; ?>" data-fine="<?php echo $issued['fine']; ?>" data-book="<?php echo htmlspecialchars($issued['book_title']); ?>" data-student="<?php echo htmlspecialchars($issued['first_name'] . ' ' . $issued['last_name']); ?>">
                                        <i class="fas fa-undo"></i> Return
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Return Modal -->
<div id="returnModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirm Book Return</h3>
            <span class="close">&times;</span>
        </div>
        <form method="POST">
            <input type="hidden" name="issued_id" id="modalIssuedId">
            <div class="modal-body">
                <p>Book: <strong id="modalBookTitle"></strong></p>
                <p>Student: <strong id="modalStudentName"></strong></p>
                <div class="form-group">
                    <label for="returnDate">Return Date:</label>
                    <input type="date" id="returnDate" name="return_date" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group">
                    <label for="fineAmount">Fine Amount (₹):</label>
                    <input type="number" id="fineAmount" name="fine" step="0.01" min="0" readonly>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="return_book" class="btn btn-success">Confirm Return</button>
                <button type="button" class="btn btn-outline close">Cancel</button>
            </div>
        </form>
    </div>
</div>

<style>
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
    .btn {
        padding: 6px 12px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
        text-align: center;
    }
    .btn-success {
        background-color: #28a745;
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
    .btn-sm {
        padding: 4px 8px;
        font-size: 11px;
    }

    /* Modal Styles */
    .modal {
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
    }
    .modal-content {
        background-color: white;
        margin: 15% auto;
        padding: 0;
        border-radius: 8px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    .modal-header {
        padding: 20px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .modal-header h3 {
        margin: 0;
        color: var(--dark-color);
    }
    .close {
        color: #aaa;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }
    .close:hover {
        color: #000;
    }
    .modal-body {
        padding: 20px;
    }
    .modal-body p {
        margin-bottom: 10px;
    }
    .form-group {
        margin-bottom: 15px;
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
    }
    .form-group input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    .modal-footer {
        padding: 20px;
        border-top: 1px solid #eee;
        text-align: right;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('returnModal');
    const closeBtn = document.querySelector('.close');
    const cancelBtn = document.querySelector('.modal-footer .close');
    const returnBtns = document.querySelectorAll('.return-btn');

    returnBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const fine = this.getAttribute('data-fine');
            const book = this.getAttribute('data-book');
            const student = this.getAttribute('data-student');

            document.getElementById('modalIssuedId').value = id;
            document.getElementById('modalBookTitle').textContent = book;
            document.getElementById('modalStudentName').textContent = student;
            document.getElementById('fineAmount').value = fine;

            modal.style.display = 'block';
        });
    });

    closeBtn.addEventListener('click', () => modal.style.display = 'none');
    cancelBtn.addEventListener('click', () => modal.style.display = 'none');

    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
});
</script>

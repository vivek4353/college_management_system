<?php
$page_title = "Collect Fee";
include 'header.php';
include 'sidebar.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Generate unique receipt number
    $result = $conn->query("SELECT MAX(CAST(SUBSTRING(receipt_number, 4) AS UNSIGNED)) AS max_id FROM fees");
    $row = $result->fetch_assoc();
    $max_id = $row['max_id'] ?? 0;
    $new_id_num = $max_id + 1;
    $receipt_number = 'REC' . str_pad($new_id_num, 3, '0', STR_PAD_LEFT);

    // Sanitize and validate input
    $student_id = (int)sanitize($_POST['student_id']);
    $fee_type = sanitize($_POST['fee_type']);
    $amount_payable = (float)sanitize($_POST['amount_payable']);
    $amount_paid = (float)sanitize($_POST['amount_paid']);
    $balance_due = $amount_payable - $amount_paid;
    $payment_date = sanitize($_POST['payment_date']);
    $due_date = sanitize($_POST['due_date']);
    $payment_method = sanitize($_POST['payment_method']);
    $transaction_id = isset($_POST['transaction_id']) ? sanitize($_POST['transaction_id']) : '';

    // Determine status
    if ($balance_due == 0) {
        $status = 'Paid';
    } elseif ($amount_paid > 0) {
        $status = 'Partial';
    } else {
        $status = 'Pending';
    }

    // Insert into database
    $sql = "INSERT INTO fees (student_id, receipt_number, fee_type, amount_payable, amount_paid, balance_due, payment_date, due_date, payment_method, transaction_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $error = "Prepare failed: (" . $conn->errno . ") " . $conn->error;
    } else {
        $bind = $stmt->bind_param("issddddssss", $student_id, $receipt_number, $fee_type, $amount_payable, $amount_paid, $balance_due, $payment_date, $due_date, $payment_method, $transaction_id, $status);
        if (!$bind) {
            $error = "Bind param failed: (" . $stmt->errno . ") " . $stmt->error;
        } else {
            $exec = $stmt->execute();
            if ($exec) {
                $success = "Fee collected successfully! Receipt Number: " . $receipt_number;
                // Redirect to fees list
                header("Location: fees.php?success=1");
                exit();
            } else {
                $error = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
            }
        }
    }
    $stmt->close();
}

// Get students for dropdown
$students_result = $conn->query("SELECT id, student_id, first_name, last_name, course, year, semester FROM students WHERE status = 'Active' ORDER BY first_name");
$students = [];
while ($row = $students_result->fetch_assoc()) {
    $students[] = $row;
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Collect Fee</h2>
        <p>Record fee payment for a student.</p>
    </div>

    <?php if (isset($error)): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($success)): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $success; ?>
            <br><br>
            <a href="fees.php" class="btn btn-primary" style="margin-top: 10px;">View All Fees</a>
        </div>
    <?php endif; ?>

    <form method="POST" class="data-table" style="padding: 25px;">
        <!-- Student Selection -->
        <div class="form-section">
            <h4>Student Information</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="student_id">Select Student *</label>
                    <select class="form-control" id="student_id" name="student_id" required onchange="loadStudentDetails()">
                        <option value="">Choose Student</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?php echo $student['id']; ?>" data-course="<?php echo htmlspecialchars($student['course']); ?>" data-year="<?php echo htmlspecialchars($student['year']); ?>" data-semester="<?php echo htmlspecialchars($student['semester']); ?>">
                                <?php echo htmlspecialchars($student['student_id'] . ' - ' . $student['first_name'] . ' ' . $student['last_name'] . ' (' . $student['course'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="fee_type">Fee Type *</label>
                    <select class="form-control" id="fee_type" name="fee_type" required onchange="loadFeeStructure()">
                        <option value="">Select Fee Type</option>
                        <option value="Semester Fees">Semester Fees</option>
                        <option value="Exam Fees">Exam Fees</option>
                        <option value="Library Fees">Library Fees</option>
                        <option value="Hostel Fees">Hostel Fees</option>
                        <option value="Tution Fees">Tution Fees</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="course">Course</label>
                    <input type="text" class="form-control" id="course" readonly>
                </div>
                <div class="form-group">
                    <label for="year">Year</label>
                    <input type="text" class="form-control" id="year" readonly>
                </div>
                <div class="form-group">
                    <label for="semester">Semester</label>
                    <input type="text" class="form-control" id="semester" readonly>
                </div>
            </div>
        </div>

        <!-- Fee Details -->
        <div class="form-section">
            <h4>Fee Details</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="amount_payable">Amount Payable (₹) *</label>
                    <input type="number" class="form-control" id="amount_payable" name="amount_payable" step="0.01" min="0" required onchange="calculateBalance()">
                </div>
                <div class="form-group">
                    <label for="amount_paid">Amount Paid (₹) *</label>
                    <input type="number" class="form-control" id="amount_paid" name="amount_paid" step="0.01" min="0" required onchange="calculateBalance()">
                </div>
                <div class="form-group">
                    <label for="balance_due">Balance Due (₹)</label>
                    <input type="number" class="form-control" id="balance_due" name="balance_due" step="0.01" readonly>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="payment_date">Payment Date *</label>
                    <input type="date" class="form-control" id="payment_date" name="payment_date" required>
                </div>
                <div class="form-group">
                    <label for="due_date">Due Date *</label>
                    <input type="date" class="form-control" id="due_date" name="due_date" required>
                </div>
                <div class="form-group">
                    <label for="payment_method">Payment Method *</label>
                    <select class="form-control" id="payment_method" name="payment_method" required>
                        <option value="">Select Payment Method</option>
                        <option value="Cash">Cash</option>
                        <option value="Online">Online</option>
                        <option value="Cheque">Cheque</option>
                        <option value="DD">Demand Draft</option>
                        <option value="Card">Card</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="transaction_id">Transaction ID / Cheque No.</label>
                    <input type="text" class="form-control" id="transaction_id" name="transaction_id">
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">Collect Fee</button>
            <a href="fees.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">Cancel</a>
        </div>
    </form>
</main>

<script>
function loadStudentDetails() {
    const studentSelect = document.getElementById('student_id');
    const selectedOption = studentSelect.options[studentSelect.selectedIndex];

    if (selectedOption.value) {
        document.getElementById('course').value = selectedOption.getAttribute('data-course') || '';
        document.getElementById('year').value = selectedOption.getAttribute('data-year') || '';
        document.getElementById('semester').value = selectedOption.getAttribute('data-semester') || '';

        // Auto-load fee structure if semester fees is selected
        if (document.getElementById('fee_type').value === 'Semester Fees') {
            loadFeeStructure();
        }
    } else {
        document.getElementById('course').value = '';
        document.getElementById('year').value = '';
        document.getElementById('semester').value = '';
    }
}

function loadFeeStructure() {
    const studentSelect = document.getElementById('student_id');
    const feeTypeSelect = document.getElementById('fee_type');
    const course = document.getElementById('course').value;
    const year = document.getElementById('year').value;
    const semester = document.getElementById('semester').value;

    if (studentSelect.value && feeTypeSelect.value === 'Semester Fees' && course && year && semester) {
        // Fetch fee structure from database via AJAX
        fetch(`get_fee_structure.php?course=${encodeURIComponent(course)}&year=${encodeURIComponent(year)}&semester=${encodeURIComponent(semester)}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.fee_structure) {
                    document.getElementById('amount_payable').value = data.fee_structure.total_fees;
                    calculateBalance();
                }
            })
            .catch(error => console.error('Error loading fee structure:', error));
    }
}

function calculateBalance() {
    const payable = parseFloat(document.getElementById('amount_payable').value) || 0;
    const paid = parseFloat(document.getElementById('amount_paid').value) || 0;
    const balance = payable - paid;
    document.getElementById('balance_due').value = balance.toFixed(2);
}

// Set default due date to 30 days from now
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date();
    const dueDate = new Date(today);
    dueDate.setDate(today.getDate() + 30);
    document.getElementById('due_date').value = dueDate.toISOString().split('T')[0];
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

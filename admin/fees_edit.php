<?php
$page_title = "Edit Fee Record";
include 'header.php';
include 'sidebar.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: fees.php");
    exit();
}

$id = (int)$_GET['id'];

// Fetch existing fee record
$sql = "SELECT * FROM fees WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: fees.php");
    exit();
}

$fee = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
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

    $update_sql = "UPDATE fees SET fee_type = ?, amount_payable = ?, amount_paid = ?, balance_due = ?, payment_date = ?, due_date = ?, payment_method = ?, transaction_id = ?, status = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("sdddsssssi", $fee_type, $amount_payable, $amount_paid, $balance_due, $payment_date, $due_date, $payment_method, $transaction_id, $status, $id);

    if ($update_stmt->execute()) {
        $success = "Fee record updated successfully!";
        // Refresh the fee data
        $sql = "SELECT * FROM fees WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $fee = $result->fetch_assoc();
        $stmt->close();
    } else {
        $error = "Error updating fee record: " . $conn->error;
    }
    $update_stmt->close();
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Edit Fee Record</h2>
        <p>Modify fee payment details.</p>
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
        <!-- Fee Details -->
        <div class="form-section">
            <h4>Fee Details</h4>
            <div class="form-row">
                <div class="form-group">
                    <label for="fee_type">Fee Type *</label>
                    <select class="form-control" id="fee_type" name="fee_type" required>
                        <option value="Semester Fees" <?php echo $fee['fee_type'] == 'Semester Fees' ? 'selected' : ''; ?>>Semester Fees</option>
                        <option value="Exam Fees" <?php echo $fee['fee_type'] == 'Exam Fees' ? 'selected' : ''; ?>>Exam Fees</option>
                        <option value="Library Fees" <?php echo $fee['fee_type'] == 'Library Fees' ? 'selected' : ''; ?>>Library Fees</option>
                        <option value="Hostel Fees" <?php echo $fee['fee_type'] == 'Hostel Fees' ? 'selected' : ''; ?>>Hostel Fees</option>
                        <option value="Tution Fees" <?php echo $fee['fee_type'] == 'Tution Fees' ? 'selected' : ''; ?>>Tution Fees</option>
                        <option value="Other" <?php echo $fee['fee_type'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="amount_payable">Amount Payable (₹) *</label>
                    <input type="number" class="form-control" id="amount_payable" name="amount_payable" step="0.01" min="0" required value="<?php echo $fee['amount_payable']; ?>" onchange="calculateBalance()">
                </div>
                <div class="form-group">
                    <label for="amount_paid">Amount Paid (₹) *</label>
                    <input type="number" class="form-control" id="amount_paid" name="amount_paid" step="0.01" min="0" required value="<?php echo $fee['amount_paid']; ?>" onchange="calculateBalance()">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="balance_due">Balance Due (₹)</label>
                    <input type="number" class="form-control" id="balance_due" name="balance_due" step="0.01" readonly value="<?php echo $fee['balance_due']; ?>">
                </div>
                <div class="form-group">
                    <label for="payment_date">Payment Date *</label>
                    <input type="date" class="form-control" id="payment_date" name="payment_date" required value="<?php echo $fee['payment_date']; ?>">
                </div>
                <div class="form-group">
                    <label for="due_date">Due Date *</label>
                    <input type="date" class="form-control" id="due_date" name="due_date" required value="<?php echo $fee['due_date']; ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="payment_method">Payment Method *</label>
                    <select class="form-control" id="payment_method" name="payment_method" required>
                        <option value="Cash" <?php echo $fee['payment_method'] == 'Cash' ? 'selected' : ''; ?>>Cash</option>
                        <option value="Online" <?php echo $fee['payment_method'] == 'Online' ? 'selected' : ''; ?>>Online</option>
                        <option value="Cheque" <?php echo $fee['payment_method'] == 'Cheque' ? 'selected' : ''; ?>>Cheque</option>
                        <option value="DD" <?php echo $fee['payment_method'] == 'DD' ? 'selected' : ''; ?>>Demand Draft</option>
                        <option value="Card" <?php echo $fee['payment_method'] == 'Card' ? 'selected' : ''; ?>>Card</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="transaction_id">Transaction ID / Cheque No.</label>
                    <input type="text" class="form-control" id="transaction_id" name="transaction_id" value="<?php echo htmlspecialchars($fee['transaction_id']); ?>">
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">Update Fee Record</button>
            <a href="fees.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">Cancel</a>
        </div>
    </form>
</main>

<script>
function calculateBalance() {
    const payable = parseFloat(document.getElementById('amount_payable').value) || 0;
    const paid = parseFloat(document.getElementById('amount_paid').value) || 0;
    const balance = payable - paid;
    document.getElementById('balance_due').value = balance.toFixed(2);
}

// Calculate balance on page load
document.addEventListener('DOMContentLoaded', function() {
    calculateBalance();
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

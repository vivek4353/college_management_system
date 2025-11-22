<?php
$page_title = "View Fee Details";
include 'header.php';
include 'sidebar.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: fees.php");
    exit();
}

$id = (int)$_GET['id'];

$sql = "SELECT f.*, s.student_id, s.first_name, s.last_name, s.course, s.year, s.semester
        FROM fees f
        JOIN students s ON f.student_id = s.id
        WHERE f.id = ?";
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
?>

<main class="main-content">
    <div class="page-header">
        <h2>Fee Details</h2>
        <p>Details of fee payment and receipt.</p>
    </div>

    <div class="data-table" style="padding: 20px; max-width: 700px; margin: auto; background: white; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08);">
        <table>
            <tr>
                <th>Receipt Number:</th>
                <td><?php echo htmlspecialchars($fee['receipt_number']); ?></td>
            </tr>
            <tr>
                <th>Student ID:</th>
                <td><?php echo htmlspecialchars($fee['student_id']); ?></td>
            </tr>
            <tr>
                <th>Student Name:</th>
                <td><?php echo htmlspecialchars($fee['first_name'] . ' ' . $fee['last_name']); ?></td>
            </tr>
            <tr>
                <th>Course:</th>
                <td><?php echo htmlspecialchars($fee['course']); ?></td>
            </tr>
            <tr>
                <th>Fee Type:</th>
                <td><?php echo htmlspecialchars($fee['fee_type']); ?></td>
            </tr>
            <tr>
                <th>Amount Payable:</th>
                <td>₹<?php echo number_format($fee['amount_payable'], 2); ?></td>
            </tr>
            <tr>
                <th>Amount Paid:</th>
                <td>₹<?php echo number_format($fee['amount_paid'], 2); ?></td>
            </tr>
            <tr>
                <th>Balance Due:</th>
                <td>₹<?php echo number_format($fee['balance_due'], 2); ?></td>
            </tr>
            <tr>
                <th>Payment Date:</th>
                <td><?php echo date('m/d/Y', strtotime($fee['payment_date'])); ?></td>
            </tr>
            <tr>
                <th>Due Date:</th>
                <td><?php echo date('d/m/Y', strtotime($fee['due_date'])); ?></td>
            </tr>
            <tr>
                <th>Payment Method:</th>
                <td><?php echo htmlspecialchars($fee['payment_method']); ?></td>
            </tr>
            <tr>
                <th>Transaction ID:</th>
                <td><?php echo htmlspecialchars($fee['transaction_id']); ?></td>
            </tr>
            <tr>
                <th>Status:</th>
                <td><?php echo htmlspecialchars($fee['status']); ?></td>
            </tr>
            <tr>
                <th>Created At:</th>
                <td><?php echo date('d/m/Y H:i', strtotime($fee['created_at'])); ?></td>
            </tr>
            <tr>
                <th>Updated At:</th>
                <td><?php echo date('d/m/Y H:i', strtotime($fee['updated_at'])); ?></td>
            </tr>
        </table>
        <div style="margin-top: 20px; text-align: center;">
            <a href="fees.php" class="btn btn-outline" style="padding: 10px 20px;">Back to Fees</a>
            <button onclick="window.print()" class="btn btn-primary" style="padding: 10px 20px; margin-left: 10px;">Print Receipt</button>
        </div>
    </div>
</main>

<style>
.data-table table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th, .data-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #f1f2f6;
    text-align: left;
    font-size: 14px;
}

.data-table th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #2c3e50;
    width: 35%;
}

.btn {
    padding: 8px 15px;
    border-radius: 6px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    font-size: 14px;
    border: none;
    transition: all 0.3s ease;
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

.btn-primary {
    background: #4a6bdf;
    color: white;
}

.btn-primary:hover {
    background: #3a5bd9;
}
</style>

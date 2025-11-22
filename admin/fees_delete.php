<?php
include '../config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: fees.php");
    exit();
}

$id = (int)$_GET['id'];

// Check if fee record exists
$sql = "SELECT f.*, s.first_name, s.last_name FROM fees f JOIN students s ON f.student_id = s.id WHERE f.id = ?";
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

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_delete'])) {
    $delete_sql = "DELETE FROM fees WHERE id = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $id);

    if ($delete_stmt->execute()) {
        header("Location: fees.php?deleted=1");
        exit();
    } else {
        $error = "Error deleting fee record: " . $conn->error;
    }
    $delete_stmt->close();
}

$page_title = "Delete Fee Record";
include 'header.php';
include 'sidebar.php';
?>

<main class="main-content">
    <div class="page-header">
        <h2>Delete Fee Record</h2>
        <p>Are you sure you want to delete this fee record? This action cannot be undone.</p>
    </div>

    <?php if (isset($error)): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="data-table" style="padding: 25px; max-width: 600px; margin: auto; background: white; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08);">
        <div style="background-color: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <h4 style="color: #856404; margin: 0 0 10px 0;">⚠️ Warning</h4>
            <p style="color: #856404; margin: 0;">This will permanently delete the fee record for <strong><?php echo htmlspecialchars($fee['first_name'] . ' ' . $fee['last_name']); ?></strong> with receipt number <strong><?php echo htmlspecialchars($fee['receipt_number']); ?></strong>.</p>
        </div>

        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <th style="padding: 10px; border-bottom: 1px solid #eee; text-align: left; background: #f8f9fa;">Receipt Number:</th>
                <td style="padding: 10px; border-bottom: 1px solid #eee;"><?php echo htmlspecialchars($fee['receipt_number']); ?></td>
            </tr>
            <tr>
                <th style="padding: 10px; border-bottom: 1px solid #eee; text-align: left; background: #f8f9fa;">Student Name:</th>
                <td style="padding: 10px; border-bottom: 1px solid #eee;"><?php echo htmlspecialchars($fee['first_name'] . ' ' . $fee['last_name']); ?></td>
            </tr>
            <tr>
                <th style="padding: 10px; border-bottom: 1px solid #eee; text-align: left; background: #f8f9fa;">Fee Type:</th>
                <td style="padding: 10px; border-bottom: 1px solid #eee;"><?php echo htmlspecialchars($fee['fee_type']); ?></td>
            </tr>
            <tr>
                <th style="padding: 10px; border-bottom: 1px solid #eee; text-align: left; background: #f8f9fa;">Amount Paid:</th>
                <td style="padding: 10px; border-bottom: 1px solid #eee;">₹<?php echo number_format($fee['amount_paid'], 2); ?></td>
            </tr>
            <tr>
                <th style="padding: 10px; border-bottom: 1px solid #eee; text-align: left; background: #f8f9fa;">Payment Date:</th>
                <td style="padding: 10px; border-bottom: 1px solid #eee;"><?php echo date('d/m/Y', strtotime($fee['payment_date'])); ?></td>
            </tr>
        </table>

        <form method="POST" style="margin-top: 20px; text-align: center;">
            <button type="submit" name="confirm_delete" class="btn btn-danger" style="padding: 12px 30px; font-size: 16px;">
                <i class="fas fa-trash"></i> Yes, Delete Fee Record
            </button>
            <a href="fees.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; margin-left: 10px;">
                <i class="fas fa-times"></i> Cancel
            </a>
        </form>
    </div>
</main>

<style>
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

.btn-danger {
    background-color: #dc3545;
    color: white;
}

.btn-danger:hover {
    background-color: #c82333;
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

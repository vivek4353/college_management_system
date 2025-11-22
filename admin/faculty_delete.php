<?php
require_once '../config.php';
requireLogin();

if ($_SESSION['role'] != 'admin') {
    redirect('../login.php');
}

// Get faculty ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: faculty.php");
    exit();
}

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_delete'])) {
    // Delete faculty
    $sql = "DELETE FROM faculty WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $success = "Faculty member deleted successfully!";
        header("Location: faculty.php?success=1");
        exit();
    } else {
        $error = "Error deleting faculty member: " . $conn->error;
    }
    $stmt->close();
}

// Fetch faculty data for confirmation
$sql = "SELECT first_name, last_name, faculty_id, designation FROM faculty WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: faculty.php");
    exit();
}

$faculty = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Faculty - College Management System</title>
    <style>
        :root {
            --primary-color: #4a6bdf;
            --danger-color: #dc3545;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f5f7fb;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .delete-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        .delete-icon {
            font-size: 64px;
            color: var(--danger-color);
            margin-bottom: 20px;
        }
        h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark-color);
        }
        .faculty-info {
            background-color: var(--light-color);
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
        }
        .faculty-info p {
            margin-bottom: 8px;
            font-size: 14px;
        }
        .faculty-info strong {
            color: var(--dark-color);
        }
        .warning-text {
            color: var(--danger-color);
            font-weight: 500;
            margin: 20px 0;
            font-size: 16px;
        }
        .btn-container {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-danger {
            background-color: var(--danger-color);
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
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="delete-container">
        <div class="delete-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>

        <h2>Delete Faculty Member</h2>

        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="faculty-info">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($faculty['first_name'] . ' ' . $faculty['last_name']); ?></p>
            <p><strong>Faculty ID:</strong> <?php echo htmlspecialchars($faculty['faculty_id']); ?></p>
            <p><strong>Designation:</strong> <?php echo htmlspecialchars($faculty['designation']); ?></p>
        </div>

        <p class="warning-text">
            Are you sure you want to delete this faculty member? This action cannot be undone and will permanently remove all faculty data.
        </p>

        <form method="POST" style="display: inline;">
            <input type="hidden" name="confirm_delete" value="1">
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you absolutely sure you want to delete this faculty member? This action cannot be undone.')">
                <i class="fas fa-trash"></i> Yes, Delete Faculty Member
            </button>
        </form>

        <div class="btn-container">
            <a href="faculty_view.php?id=<?php echo $id; ?>" class="btn btn-outline">
                <i class="fas fa-eye"></i> View Details
            </a>
            <a href="faculty.php" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></script>
</body>
</html>

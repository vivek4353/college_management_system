<?php
$page_title = "Admin Profile";
include 'header.php';
include 'sidebar.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'admin') {
    redirect('../login.php');
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $errors = [];

    // Validate input
    if (empty($username)) {
        $errors[] = "Username is required.";
    }
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Check current password if changing password
    if (!empty($new_password)) {
        if (empty($current_password)) {
            $errors[] = "Current password is required to change password.";
        } elseif (!password_verify($current_password, $_SESSION['password_hash'])) {
            $errors[] = "Current password is incorrect.";
        }
        if (strlen($new_password) < 6) {
            $errors[] = "New password must be at least 6 characters long.";
        }
        if ($new_password !== $confirm_password) {
            $errors[] = "New passwords do not match.";
        }
    }

    if (empty($errors)) {
        // Update profile
        $update_fields = [];
        $params = [];
        $types = "";

        if ($username !== $_SESSION['username']) {
            $update_fields[] = "username = ?";
            $params[] = $username;
            $types .= "s";
        }

        if ($email !== $_SESSION['email']) {
            $update_fields[] = "email = ?";
            $params[] = $email;
            $types .= "s";
        }

        if (!empty($new_password)) {
            $update_fields[] = "password = ?";
            $params[] = password_hash($new_password, PASSWORD_DEFAULT);
            $types .= "s";
        }

        if (!empty($update_fields)) {
            $params[] = $_SESSION['user_id'];
            $types .= "i";

            $sql = "UPDATE users SET " . implode(", ", $update_fields) . " WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param($types, ...$params);

            if ($stmt->execute()) {
                // Update session
                $_SESSION['username'] = $username;
                $_SESSION['email'] = $email;
                if (!empty($new_password)) {
                    $_SESSION['password_hash'] = password_hash($new_password, PASSWORD_DEFAULT);
                }
                $success = "Profile updated successfully.";
            } else {
                $errors[] = "Failed to update profile.";
            }
        } else {
            $success = "No changes made.";
        }
    }
}

// Get current admin info
$admin_id = $_SESSION['user_id'];
$admin_query = $conn->prepare("SELECT * FROM users WHERE id = ?");
$admin_query->bind_param("i", $admin_id);
$admin_query->execute();
$admin = $admin_query->get_result()->fetch_assoc();
?>

<main class="main-content">
    <div class="page-header">
        <h2>Admin Profile</h2>
        <p>Manage your account information and settings.</p>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="profile-container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <img src="../image/user logo.jpeg" alt="Admin Avatar">
                </div>
                <div class="profile-info">
                    <h3><?php echo htmlspecialchars($admin['username']); ?></h3>
                    <p>Administrator</p>
                    <p><?php echo htmlspecialchars($admin['email']); ?></p>
                </div>
            </div>

            <form method="POST" class="profile-form">
                <div class="form-section">
                    <h4>Account Information</h4>

                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($admin['username']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Change Password</h4>
                    <p class="form-note">Leave blank if you don't want to change your password.</p>

                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password">
                    </div>

                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password">
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

<style>
.profile-container {
    max-width: 800px;
    margin: 0 auto;
}

.profile-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    overflow: hidden;
}

.profile-header {
    background: linear-gradient(135deg, #4a6bdf, #6c8ce6);
    color: white;
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 20px;
}

.profile-avatar img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    border: 4px solid white;
    object-fit: cover;
}

.profile-info h3 {
    margin: 0 0 5px 0;
    font-size: 24px;
}

.profile-info p {
    margin: 0;
    opacity: 0.9;
}

.profile-form {
    padding: 30px;
}

.form-section {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f1f2f6;
}

.form-section:last-child {
    border-bottom: none;
}

.form-section h4 {
    margin: 0 0 15px 0;
    color: #2c3e50;
    font-size: 18px;
}

.form-note {
    color: #7f8c8d;
    font-size: 14px;
    margin-bottom: 15px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #2c3e50;
}

.form-group input {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color 0.3s ease;
}

.form-group input:focus {
    outline: none;
    border-color: #4a6bdf;
    box-shadow: 0 0 0 2px rgba(74, 107, 223, 0.1);
}

.form-actions {
    text-align: right;
    padding-top: 20px;
    border-top: 1px solid #f1f2f6;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-primary {
    background: #4a6bdf;
    color: white;
}

.btn-primary:hover {
    background: #3a5bd9;
    transform: translateY(-1px);
}

.alert {
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 500;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert ul {
    margin: 0;
    padding-left: 20px;
}

.alert li {
    margin-bottom: 5px;
}

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }

    .profile-form {
        padding: 20px;
    }
}
</style>

<?php include 'footer.php'; ?>

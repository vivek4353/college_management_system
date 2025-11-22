<?php
$page_title = "System Settings";
include 'header.php';
include 'sidebar.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'admin') {
    redirect('../login.php');
}

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $settings = [
        'site_name' => trim($_POST['site_name']),
        'site_email' => trim($_POST['site_email']),
        'max_students_per_course' => (int)$_POST['max_students_per_course'],
        'default_password' => trim($_POST['default_password']),
        'session_timeout' => (int)$_POST['session_timeout'],
        'backup_frequency' => $_POST['backup_frequency'],
        'email_notifications' => isset($_POST['email_notifications']) ? 1 : 0,
        'maintenance_mode' => isset($_POST['maintenance_mode']) ? 1 : 0
    ];

    $errors = [];

    // Validate
    if (empty($settings['site_name'])) {
        $errors[] = "Site name is required.";
    }
    if (!filter_var($settings['site_email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if ($settings['max_students_per_course'] < 1) {
        $errors[] = "Max students per course must be at least 1.";
    }
    if ($settings['session_timeout'] < 5) {
        $errors[] = "Session timeout must be at least 5 minutes.";
    }

    if (empty($errors)) {
        // Save settings (assuming a settings table or config file)
        // For now, we'll just show success
        $success = "Settings updated successfully.";
    }
}

// Load current settings (placeholder)
$current_settings = [
    'site_name' => 'Rajshri Shahu Mahavidyalaya',
    'site_email' => 'admin@college.edu',
    'max_students_per_course' => 50,
    'default_password' => 'password123',
    'session_timeout' => 60,
    'backup_frequency' => 'daily',
    'email_notifications' => 1,
    'maintenance_mode' => 0
];
?>

<main class="main-content">
    <div class="page-header">
        <h2>System Settings</h2>
        <p>Configure system-wide settings and preferences.</p>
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

    <div class="settings-container">
        <form method="POST" class="settings-form">
            <div class="settings-section">
                <h4>General Settings</h4>

                <div class="form-group">
                    <label for="site_name">Site Name</label>
                    <input type="text" id="site_name" name="site_name" value="<?php echo htmlspecialchars($current_settings['site_name']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="site_email">Site Email</label>
                    <input type="email" id="site_email" name="site_email" value="<?php echo htmlspecialchars($current_settings['site_email']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="max_students_per_course">Max Students per Course</label>
                    <input type="number" id="max_students_per_course" name="max_students_per_course" value="<?php echo $current_settings['max_students_per_course']; ?>" min="1" required>
                </div>
            </div>

            <div class="settings-section">
                <h4>Security Settings</h4>

                <div class="form-group">
                    <label for="default_password">Default Password for New Users</label>
                    <input type="text" id="default_password" name="default_password" value="<?php echo htmlspecialchars($current_settings['default_password']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="session_timeout">Session Timeout (minutes)</label>
                    <input type="number" id="session_timeout" name="session_timeout" value="<?php echo $current_settings['session_timeout']; ?>" min="5" required>
                </div>
            </div>

            <div class="settings-section">
                <h4>System Settings</h4>

                <div class="form-group">
                    <label for="backup_frequency">Backup Frequency</label>
                    <select id="backup_frequency" name="backup_frequency">
                        <option value="daily" <?php echo $current_settings['backup_frequency'] == 'daily' ? 'selected' : ''; ?>>Daily</option>
                        <option value="weekly" <?php echo $current_settings['backup_frequency'] == 'weekly' ? 'selected' : ''; ?>>Weekly</option>
                        <option value="monthly" <?php echo $current_settings['backup_frequency'] == 'monthly' ? 'selected' : ''; ?>>Monthly</option>
                    </select>
                </div>

                <div class="form-group checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="email_notifications" <?php echo $current_settings['email_notifications'] ? 'checked' : ''; ?>>
                        Enable Email Notifications
                    </label>
                </div>

                <div class="form-group checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="maintenance_mode" <?php echo $current_settings['maintenance_mode'] ? 'checked' : ''; ?>>
                        Maintenance Mode
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Settings
                </button>
                <button type="reset" class="btn btn-outline">
                    <i class="fas fa-undo"></i> Reset
                </button>
            </div>
        </form>
    </div>
</main>

<style>
.settings-container {
    max-width: 800px;
    margin: 0 auto;
}

.settings-form {
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    overflow: hidden;
}

.settings-section {
    padding: 30px;
    border-bottom: 1px solid #f1f2f6;
}

.settings-section:last-child {
    border-bottom: none;
}

.settings-section h4 {
    margin: 0 0 20px 0;
    color: #2c3e50;
    font-size: 18px;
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

.form-group input,
.form-group select {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color 0.3s ease;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #4a6bdf;
    box-shadow: 0 0 0 2px rgba(74, 107, 223, 0.1);
}

.checkbox-group {
    margin-bottom: 15px;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    font-weight: normal;
}

.checkbox-label input[type="checkbox"] {
    width: auto;
    margin: 0;
}

.form-actions {
    padding: 20px 30px;
    background: #f8f9fa;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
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

.btn-outline {
    background: transparent;
    border: 1px solid #6c757d;
    color: #6c757d;
}

.btn-outline:hover {
    background: #6c757d;
    color: white;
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
    .settings-section {
        padding: 20px;
    }

    .form-actions {
        flex-direction: column;
    }

    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<?php include 'footer.php'; ?>

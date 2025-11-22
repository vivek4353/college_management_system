<?php
$page_title = "Export & Import Data";
include 'header.php';
include 'sidebar.php';

// Handle export requests
if (isset($_GET['export']) && isset($_GET['module'])) {
    $module = $_GET['module'];
    $format = isset($_GET['format']) ? $_GET['format'] : 'csv';

    // Set headers for download
    if ($format == 'csv') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $module . '_export_' . date('Y-m-d') . '.csv"');
    } elseif ($format == 'excel') {
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $module . '_export_' . date('Y-m-d') . '.xls"');
    }

    // Get data based on module
    switch ($module) {
        case 'students':
            $sql = "SELECT id, student_id, first_name, last_name, email, phone, gender, date_of_birth, address, course, status, created_at FROM students ORDER BY created_at DESC";
            $headers = ['ID', 'Student ID', 'First Name', 'Last Name', 'Email', 'Phone', 'Gender', 'Date of Birth', 'Address', 'Course', 'Status', 'Created At'];
            break;
        case 'faculty':
            $sql = "SELECT id, faculty_id, first_name, last_name, email, phone, gender, department, qualification, experience_years, status, created_at FROM faculty ORDER BY created_at DESC";
            $headers = ['ID', 'Faculty ID', 'First Name', 'Last Name', 'Email', 'Phone', 'Gender', 'Department', 'Qualification', 'Experience (Years)', 'Status', 'Created At'];
            break;
        case 'courses':
            $sql = "SELECT id, course_code, course_name, department, duration, credits, description, status, created_at FROM courses ORDER BY created_at DESC";
            $headers = ['ID', 'Course Code', 'Course Name', 'Department', 'Duration', 'Credits', 'Description', 'Status', 'Created At'];
            break;
        case 'exams':
            $sql = "SELECT id, exam_name, course, exam_date, exam_time, duration, total_marks, passing_marks, status, created_at FROM examinations ORDER BY created_at DESC";
            $headers = ['ID', 'Exam Name', 'Course', 'Exam Date', 'Exam Time', 'Duration', 'Total Marks', 'Passing Marks', 'Status', 'Created At'];
            break;
        case 'fees':
            $sql = "SELECT f.id, f.receipt_number, f.student_id, s.first_name, s.last_name, s.course, f.fee_type, f.amount_payable, f.amount_paid, f.balance_due, f.payment_date, f.due_date, f.payment_method, f.transaction_id, f.status, f.created_at FROM fees f JOIN students s ON f.student_id = s.id ORDER BY f.created_at DESC";
            $headers = ['ID', 'Receipt Number', 'Student ID', 'First Name', 'Last Name', 'Course', 'Fee Type', 'Amount Payable', 'Amount Paid', 'Balance Due', 'Payment Date', 'Due Date', 'Payment Method', 'Transaction ID', 'Status', 'Created At'];
            break;
        case 'library':
            $sql = "SELECT id, book_title, author, isbn, category, publisher, publication_year, total_copies, available_copies, location, status, created_at FROM library_books ORDER BY created_at DESC";
            $headers = ['ID', 'Book Title', 'Author', 'ISBN', 'Category', 'Publisher', 'Publication Year', 'Total Copies', 'Available Copies', 'Location', 'Status', 'Created At'];
            break;
        default:
            die('Invalid module selected');
    }

    $result = $conn->query($sql);

    // Output CSV headers
    if ($format == 'csv') {
        $output = fopen('php://output', 'w');
        fputcsv($output, $headers);

        while ($row = $result->fetch_assoc()) {
            fputcsv($output, $row);
        }

        fclose($output);
        exit();
    }
    // For Excel format, we'll use CSV with Excel headers
    elseif ($format == 'excel') {
        $output = fopen('php://output', 'w');
        fputcsv($output, $headers);

        while ($row = $result->fetch_assoc()) {
            fputcsv($output, $row);
        }

        fclose($output);
        exit();
    }
}

// Handle import requests
$import_message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['import_file'])) {
    $module = $_POST['import_module'];
    $file = $_FILES['import_file'];

    if ($file['error'] == 0) {
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($file_ext == 'csv') {
            $handle = fopen($file['tmp_name'], 'r');
            $headers = fgetcsv($handle); // Skip header row
            $success_count = 0;
            $error_count = 0;

            while (($data = fgetcsv($handle)) !== FALSE) {
                try {
                    switch ($module) {
                        case 'students':
                            if (count($data) >= 10) {
                                $stmt = $conn->prepare("INSERT INTO students (student_id, first_name, last_name, email, phone, gender, date_of_birth, address, course, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                                $stmt->bind_param("ssssssssss", $data[1], $data[2], $data[3], $data[4], $data[5], $data[6], $data[7], $data[8], $data[9], $data[10]);
                                $stmt->execute();
                                $stmt->close();
                                $success_count++;
                            }
                            break;
                        case 'faculty':
                            if (count($data) >= 10) {
                                $stmt = $conn->prepare("INSERT INTO faculty (faculty_id, first_name, last_name, email, phone, gender, department, qualification, experience_years, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                                $stmt->bind_param("ssssssssss", $data[1], $data[2], $data[3], $data[4], $data[5], $data[6], $data[7], $data[8], $data[9], $data[10]);
                                $stmt->execute();
                                $stmt->close();
                                $success_count++;
                            }
                            break;
                        case 'courses':
                            if (count($data) >= 7) {
                                $stmt = $conn->prepare("INSERT INTO courses (course_code, course_name, department, duration, credits, description, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
                                $stmt->bind_param("sssssss", $data[1], $data[2], $data[3], $data[4], $data[5], $data[6], $data[7]);
                                $stmt->execute();
                                $stmt->close();
                                $success_count++;
                            }
                            break;
                    }
                } catch (Exception $e) {
                    $error_count++;
                }
            }

            fclose($handle);
            $import_message = "Import completed! Successfully imported: $success_count records, Errors: $error_count records";
        } else {
            $import_message = "Error: Only CSV files are supported for import.";
        }
    } else {
        $import_message = "Error uploading file.";
    }
}
?>

<main class="main-content">
    <div class="page-header">
        <h2>Export & Import Data</h2>
        <p>Export data to CSV/Excel or import bulk data from CSV files</p>
    </div>

    <?php if ($import_message): ?>
        <div class="alert <?php echo strpos($import_message, 'Error') === 0 ? 'alert-error' : 'alert-success'; ?>">
            <?php echo $import_message; ?>
        </div>
    <?php endif; ?>

    <div class="export-import-container">
        <!-- Export Section -->
        <div class="export-section">
            <h3><i class="fas fa-download"></i> Export Data</h3>
            <p>Download data from any module in CSV or Excel format</p>

            <form method="GET" class="export-form">
                <input type="hidden" name="export" value="1">

                <div class="form-row">
                    <div class="form-group">
                        <label for="exportModule">Select Module</label>
                        <select name="module" id="exportModule" required>
                            <option value="">Choose Module</option>
                            <option value="students">Students</option>
                            <option value="faculty">Faculty</option>
                            <option value="courses">Courses</option>
                            <option value="exams">Examinations</option>
                            <option value="fees">Fees</option>
                            <option value="library">Library</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="exportFormat">Export Format</label>
                        <select name="format" id="exportFormat" required>
                            <option value="csv">CSV</option>
                            <option value="excel">Excel (CSV)</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-download"></i> Export Data
                </button>
            </form>

            <!-- Quick Export Buttons -->
            <div class="quick-exports">
                <h4>Quick Export</h4>
                <div class="quick-buttons">
                    <a href="?export=1&module=students&format=csv" class="quick-btn">
                        <i class="fas fa-user-graduate"></i>
                        <span>Students</span>
                    </a>
                    <a href="?export=1&module=faculty&format=csv" class="quick-btn">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Faculty</span>
                    </a>
                    <a href="?export=1&module=courses&format=csv" class="quick-btn">
                        <i class="fas fa-book"></i>
                        <span>Courses</span>
                    </a>
                    <a href="?export=1&module=fees&format=csv" class="quick-btn">
                        <i class="fas fa-rupee-sign"></i>
                        <span>Fees</span>
                    </a>
                    <a href="?export=1&module=library&format=csv" class="quick-btn">
                        <i class="fas fa-book-open"></i>
                        <span>Library</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Import Section -->
        <div class="import-section">
            <h3><i class="fas fa-upload"></i> Import Data</h3>
            <p>Upload CSV files to bulk import data into the system</p>

            <form method="POST" enctype="multipart/form-data" class="import-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="importModule">Select Module</label>
                        <select name="import_module" id="importModule" required>
                            <option value="">Choose Module</option>
                            <option value="students">Students</option>
                            <option value="faculty">Faculty</option>
                            <option value="courses">Courses</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="importFile">Select CSV File</label>
                        <input type="file" name="import_file" id="importFile" accept=".csv" required>
                        <small class="file-help">Only CSV files are supported. Make sure the file has proper headers.</small>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-upload"></i> Import Data
                </button>
            </form>

            <!-- Import Templates -->
            <div class="import-templates">
                <h4>Download Templates</h4>
                <p>Get CSV templates with proper column headers for each module:</p>
                <div class="template-buttons">
                    <a href="download_template.php?module=students" class="template-btn">
                        <i class="fas fa-file-csv"></i>
                        <span>Students Template</span>
                    </a>
                    <a href="download_template.php?module=faculty" class="template-btn">
                        <i class="fas fa-file-csv"></i>
                        <span>Faculty Template</span>
                    </a>
                    <a href="download_template.php?module=courses" class="template-btn">
                        <i class="fas fa-file-csv"></i>
                        <span>Courses Template</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Backup Section -->
    <div class="backup-section">
        <h3><i class="fas fa-database"></i> Database Backup</h3>
        <p>Create a complete backup of your college management system data</p>

        <div class="backup-options">
            <div class="backup-option">
                <h4>Full Database Backup</h4>
                <p>Download a complete SQL backup of all tables and data</p>
                <a href="backup.php?type=full" class="btn btn-secondary">
                    <i class="fas fa-download"></i> Download Full Backup
                </a>
            </div>
            <div class="backup-option">
                <h4>Structure Only Backup</h4>
                <p>Download database structure without data (for migration)</p>
                <a href="backup.php?type=structure" class="btn btn-secondary">
                    <i class="fas fa-download"></i> Download Structure
                </a>
            </div>
        </div>
    </div>
</main>

<style>
.alert {
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 25px;
    font-weight: 500;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.export-import-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 30px;
}

.export-section,
.import-section {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.export-section h3,
.import-section h3 {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 10px 0;
    color: #2c3e50;
    font-size: 18px;
}

.export-section p,
.import-section p {
    color: #7f8c8d;
    margin: 0 0 20px 0;
}

.export-form,
.import-form {
    margin-bottom: 30px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    margin-bottom: 8px;
    font-weight: 500;
    color: #2c3e50;
}

.form-group select,
.form-group input[type="file"] {
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

.form-group input[type="file"] {
    padding: 10px;
}

.file-help {
    font-size: 12px;
    color: #6c757d;
    margin-top: 5px;
}

.btn {
    padding: 12px 25px;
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

.btn-success {
    background: #28a745;
    color: white;
}

.btn-success:hover {
    background: #218838;
    transform: translateY(-1px);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-1px);
}

.quick-exports {
    border-top: 1px solid #eee;
    padding-top: 20px;
}

.quick-exports h4 {
    margin: 0 0 15px 0;
    color: #2c3e50;
    font-size: 16px;
}

.quick-buttons {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 10px;
}

.quick-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    padding: 15px 10px;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    text-decoration: none;
    color: #495057;
    transition: all 0.3s ease;
}

.quick-btn:hover {
    background: #4a6bdf;
    color: white;
    transform: translateY(-2px);
}

.quick-btn i {
    font-size: 20px;
}

.quick-btn span {
    font-size: 12px;
    font-weight: 500;
    text-align: center;
}

.import-templates {
    border-top: 1px solid #eee;
    padding-top: 20px;
}

.import-templates h4 {
    margin: 0 0 10px 0;
    color: #2c3e50;
    font-size: 16px;
}

.import-templates p {
    color: #7f8c8d;
    margin: 0 0 15px 0;
    font-size: 14px;
}

.template-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.template-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 15px;
    background: #e9ecef;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    text-decoration: none;
    color: #495057;
    font-size: 14px;
    transition: all 0.3s ease;
}

.template-btn:hover {
    background: #4a6bdf;
    color: white;
    border-color: #4a6bdf;
}

.backup-section {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.backup-section h3 {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 10px 0;
    color: #2c3e50;
    font-size: 18px;
}

.backup-section > p {
    color: #7f8c8d;
    margin: 0 0 25px 0;
}

.backup-options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.backup-option {
    padding: 20px;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    text-align: center;
}

.backup-option h4 {
    margin: 0 0 10px 0;
    color: #2c3e50;
}

.backup-option p {
    color: #6c757d;
    margin: 0 0 15px 0;
    font-size: 14px;
}

@media (max-width: 768px) {
    .export-import-container {
        grid-template-columns: 1fr;
    }

    .form-row {
        grid-template-columns: 1fr;
    }

    .backup-options {
        grid-template-columns: 1fr;
    }

    .quick-buttons {
        grid-template-columns: repeat(3, 1fr);
    }
}
</style>


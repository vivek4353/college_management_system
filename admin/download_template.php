<?php
require_once '../config.php';
requireLogin();

$module = isset($_GET['module']) ? $_GET['module'] : '';

if (!$module) {
    die('Module not specified');
}

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $module . '_template.csv"');

// Create CSV output
$output = fopen('php://output', 'w');

// Write headers based on module
switch ($module) {
    case 'students':
        fputcsv($output, ['Student ID', 'First Name', 'Last Name', 'Email', 'Phone', 'Gender', 'Date of Birth (YYYY-MM-DD)', 'Address', 'Course', 'Status']);
        // Add sample row
        fputcsv($output, ['STU001', 'John', 'Doe', 'john.doe@example.com', '1234567890', 'Male', '2000-01-15', '123 Main St, City', 'Computer Science', 'Active']);
        break;

    case 'faculty':
        fputcsv($output, ['Faculty ID', 'First Name', 'Last Name', 'Email', 'Phone', 'Gender', 'Department', 'Qualification', 'Experience Years', 'Status']);
        // Add sample row
        fputcsv($output, ['FAC001', 'Dr. Jane', 'Smith', 'jane.smith@example.com', '0987654321', 'Female', 'Computer Science', 'PhD in Computer Science', '10', 'Active']);
        break;

    case 'courses':
        fputcsv($output, ['Course Code', 'Course Name', 'Department', 'Duration', 'Credits', 'Description', 'Status']);
        // Add sample row
        fputcsv($output, ['CS101', 'Introduction to Programming', 'Computer Science', '4 months', '4', 'Basic programming concepts using Python', 'Active']);
        break;

    case 'results':
        fputcsv($output, ['Roll No', 'Student Name', 'Course', 'Subject Code', 'Marks Obtained', 'Max Marks', 'Exam Type', 'Semester']);
        // Add sample row
        fputcsv($output, ['101', 'John Doe', 'Computer Science', 'CS101', '85', '100', 'Internal', 'III']);
        fputcsv($output, ['101', 'John Doe', 'Computer Science', 'CS102', '78', '100', 'Internal', 'III']);
        fputcsv($output, ['102', 'Jane Smith', 'Computer Science', 'CS101', '92', '100', 'External', 'III']);
        break;

    default:
        die('Invalid module specified');
}

fclose($output);
exit();
?>

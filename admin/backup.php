<?php
require_once '../config.php';
requireLogin();

$type = isset($_GET['type']) ? $_GET['type'] : 'full';

// Set headers for SQL file download
header('Content-Type: application/sql');
header('Content-Disposition: attachment; filename="cms_backup_' . date('Y-m-d_H-i-s') . '.sql"');

// Get all tables
$tables = [];
$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_array()) {
    $tables[] = $row[0];
}

$sql_content = "-- College Management System Database Backup\n";
$sql_content .= "-- Generated on: " . date('Y-m-d H:i:s') . "\n";
$sql_content .= "-- Version: 1.0\n\n";

$sql_content .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";

foreach ($tables as $table) {
    // Get table structure
    $result = $conn->query("SHOW CREATE TABLE `$table`");
    $row = $result->fetch_row();

    $sql_content .= "-- Table structure for `$table`\n";
    $sql_content .= "DROP TABLE IF EXISTS `$table`;\n";
    $sql_content .= $row[1] . ";\n\n";

    // Get table data if full backup
    if ($type == 'full') {
        $result = $conn->query("SELECT * FROM `$table`");

        if ($result->num_rows > 0) {
            $sql_content .= "-- Data for `$table`\n";
            $sql_content .= "INSERT INTO `$table` VALUES\n";

            $first = true;
            while ($row = $result->fetch_assoc()) {
                if (!$first) {
                    $sql_content .= ",\n";
                }
                $first = false;

                $values = [];
                foreach ($row as $value) {
                    if ($value === null) {
                        $values[] = "NULL";
                    } else {
                        $values[] = "'" . $conn->real_escape_string($value) . "'";
                    }
                }
                $sql_content .= "(" . implode(", ", $values) . ")";
            }
            $sql_content .= ";\n\n";
        }
    }
}

$sql_content .= "SET FOREIGN_KEY_CHECKS = 1;\n";

echo $sql_content;
exit();
?>

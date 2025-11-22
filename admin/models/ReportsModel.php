<?php

class ReportsModel {
    private $conn;

    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    /**
     * Get summary statistics for the dashboard
     */
    public function getSummaryStats() {
        $stats = [];

        // Total students
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM students");
        $stats['students'] = $result->fetch_assoc()['total'];

        // Total faculty
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM faculty");
        $stats['faculty'] = $result->fetch_assoc()['total'];

        // Total courses
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM courses");
        $stats['courses'] = $result->fetch_assoc()['total'];

        // Total subjects
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM subjects");
        $stats['subjects'] = $result->fetch_assoc()['total'];

        // Total exams
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM examinations");
        $stats['exams'] = $result->fetch_assoc()['total'];

        // Total fees collected
        $result = $this->conn->query("SELECT SUM(amount_paid) AS total FROM fees");
        $stats['fees'] = $result->fetch_assoc()['total'] ?? 0;

        // Available library books
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM library_books WHERE status = 'Available'");
        $stats['library'] = $result->fetch_assoc()['total'] ?? 0;

        return $stats;
    }

    /**
     * Get fee collection statistics
     */
    public function getFeeStats() {
        $query = "
            SELECT
                SUM(CASE WHEN status = 'Paid' THEN amount_paid ELSE 0 END) as paid_amount,
                SUM(CASE WHEN status IN ('Pending', 'Partial') THEN balance_due ELSE 0 END) as pending_amount
            FROM fees
        ";
        $result = $this->conn->query($query);
        return $result->fetch_assoc();
    }

    /**
     * Get monthly student enrollment data for the last 6 months
     */
    public function getMonthlyStudents() {
        $query = "
            SELECT
                DATE_FORMAT(created_at, '%Y-%m') as month,
                COUNT(*) as count
            FROM students
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY month
        ";
        return $this->conn->query($query);
    }

    /**
     * Get department-wise course distribution
     */
    public function getDepartmentCourses() {
        $query = "
            SELECT department, COUNT(*) as count
            FROM courses
            GROUP BY department
            ORDER BY count DESC
        ";
        return $this->conn->query($query);
    }

    /**
     * Get recent activities (students, faculty, exams)
     */
    public function getRecentActivities() {
        $query = "
            (SELECT 'student' as type, CONCAT(first_name, ' ', last_name) as name, created_at as date FROM students ORDER BY created_at DESC LIMIT 5)
            UNION ALL
            (SELECT 'faculty' as type, CONCAT(first_name, ' ', last_name) as name, created_at as date FROM faculty ORDER BY created_at DESC LIMIT 5)
            UNION ALL
            (SELECT 'exam' as type, exam_name as name, created_at as date FROM examinations ORDER BY created_at DESC LIMIT 5)
            ORDER BY date DESC LIMIT 10
        ";
        return $this->conn->query($query);
    }

    /**
     * Get upcoming exams in the next 7 days
     */
    public function getUpcomingExams() {
        $query = "
            SELECT exam_name, exam_date, exam_time, course
            FROM examinations
            WHERE exam_date >= CURDATE() AND exam_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
            ORDER BY exam_date, exam_time
            LIMIT 5
        ";
        return $this->conn->query($query);
    }
}
?>

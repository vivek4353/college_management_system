-- College Management System Database Schema

CREATE DATABASE IF NOT EXISTS college_cms;
USE college_cms;

-- Users table for login
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'faculty', 'student') NOT NULL DEFAULT 'admin',
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Students table
CREATE TABLE IF NOT EXISTS students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id VARCHAR(20) UNIQUE NOT NULL,
    roll_number VARCHAR(20) UNIQUE NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    last_name VARCHAR(50) NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    dob DATE NOT NULL,
    blood_group VARCHAR(5),
    nationality VARCHAR(50) DEFAULT 'Indian',
    caste VARCHAR(50),
    religion VARCHAR(50),
    aadhar VARCHAR(12),
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT,
    emergency_contact VARCHAR(15),
    guardian_name VARCHAR(100),
    guardian_contact VARCHAR(15),
    admission_date DATE NOT NULL,
    course VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    year VARCHAR(20) NOT NULL,
    semester VARCHAR(10) NOT NULL,
    class VARCHAR(10),
    batch VARCHAR(50),
    admission_type VARCHAR(50) DEFAULT 'Regular',
    admission_no VARCHAR(50),
    previous_school VARCHAR(200),
    previous_qualification VARCHAR(100),
    previous_marks DECIMAL(5,2),
    hostel ENUM('Yes', 'No') DEFAULT 'No',
    transport VARCHAR(100),
    library_id VARCHAR(20),
    sports ENUM('Yes', 'No') DEFAULT 'No',
    sports_details VARCHAR(100),
    extracurricular TEXT,
    medical_history TEXT,
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Faculty table
CREATE TABLE IF NOT EXISTS faculty (
    id INT PRIMARY KEY AUTO_INCREMENT,
    faculty_id VARCHAR(20) UNIQUE NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    last_name VARCHAR(50) NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    dob DATE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT,
    department VARCHAR(100) NOT NULL,
    designation VARCHAR(100) NOT NULL,
    qualification VARCHAR(200),
    experience_years INT,
    joining_date DATE NOT NULL,
    salary DECIMAL(10,2),
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Courses table
CREATE TABLE IF NOT EXISTS courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_code VARCHAR(20) UNIQUE NOT NULL,
    course_name VARCHAR(200) NOT NULL,
    department VARCHAR(100) NOT NULL,
    duration_years INT NOT NULL,
    total_semesters INT NOT NULL,
    description TEXT,
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Examinations table
CREATE TABLE IF NOT EXISTS examinations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    exam_name VARCHAR(200) NOT NULL,
    course VARCHAR(100) NOT NULL,
    semester VARCHAR(10) NOT NULL,
    exam_date DATE NOT NULL,
    exam_time TIME NOT NULL,
    duration_minutes INT NOT NULL,
    total_marks INT NOT NULL,
    passing_marks INT NOT NULL,
    status ENUM('Scheduled', 'Completed', 'Cancelled') DEFAULT 'Scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Fees Structure table
CREATE TABLE IF NOT EXISTS fees_structure (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course VARCHAR(100) NOT NULL,
    semester VARCHAR(10) NOT NULL,
    year VARCHAR(20) NOT NULL,
    tuition_fees DECIMAL(10,2) DEFAULT 0,
    exam_fees DECIMAL(10,2) DEFAULT 0,
    library_fees DECIMAL(10,2) DEFAULT 0,
    hostel_fees DECIMAL(10,2) DEFAULT 0,
    miscellaneous_fees DECIMAL(10,2) DEFAULT 0,
    total_fees DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Fees table
CREATE TABLE IF NOT EXISTS fees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    receipt_number VARCHAR(20) UNIQUE NOT NULL,
    fee_type VARCHAR(100) NOT NULL,
    amount_payable DECIMAL(10,2) NOT NULL,
    amount_paid DECIMAL(10,2) NOT NULL,
    balance_due DECIMAL(10,2) NOT NULL,
    payment_date DATE NOT NULL,
    due_date DATE NOT NULL,
    payment_method VARCHAR(50),
    transaction_id VARCHAR(100),
    status ENUM('Paid', 'Partial', 'Pending') DEFAULT 'Paid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Library table
CREATE TABLE IF NOT EXISTS library_books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    book_title VARCHAR(300) NOT NULL,
    author VARCHAR(200) NOT NULL,
    isbn VARCHAR(20),
    category VARCHAR(100),
    publisher VARCHAR(200),
    publication_year YEAR,
    total_copies INT NOT NULL DEFAULT 1,
    available_copies INT NOT NULL DEFAULT 1,
    location VARCHAR(100),
    description TEXT,
    status ENUM('Available', 'Out of Stock') DEFAULT 'Available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Book issues table
CREATE TABLE IF NOT EXISTS issued_books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    book_id INT NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE,
    fine DECIMAL(6,2) DEFAULT 0,
    status ENUM('Issued', 'Returned', 'Overdue') DEFAULT 'Issued',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES library_books(id) ON DELETE CASCADE
);

-- Insert default admin user
INSERT IGNORE INTO users (username, password, role, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'admin@college.edu');
-- Password is 'password' (hashed with bcrypt)

-- Insert sample students
INSERT IGNORE INTO students (student_id, roll_number, first_name, last_name, gender, dob, phone, email, course, department, year, semester, admission_date) VALUES
('STU001', 'CS2023001', 'John', 'Doe', 'Male', '2000-05-15', '9876543210', 'john.doe@example.com', 'Computer Science', 'Science', '2nd Year', 'III', '2022-06-15'),
('STU002', 'EE2023005', 'Jane', 'Smith', 'Female', '2001-02-20', '9876543213', 'jane.smith@example.com', 'Electrical Engineering', 'Engineering', '1st Year', 'I', '2023-06-15'),
('STU003', 'ME2023002', 'Robert', 'Johnson', 'Male', '2000-11-10', '9876543216', 'robert.johnson@example.com', 'Mechanical Engineering', 'Engineering', '3rd Year', 'V', '2021-06-15'),
('STU004', 'CE2023004', 'Emily', 'Davis', 'Female', '2001-07-25', '9876543219', 'emily.davis@example.com', 'Civil Engineering', 'Engineering', '1st Year', 'I', '2023-06-15'),
('STU005', 'BA2023003', 'Michael', 'Wilson', 'Male', '2000-09-05', '9876543222', 'michael.wilson@example.com', 'Business Administration', 'Commerce', '2nd Year', 'III', '2022-06-15');

-- Insert sample faculty
INSERT IGNORE INTO faculty (faculty_id, first_name, last_name, gender, dob, phone, email, department, designation, joining_date) VALUES
('FAC001', 'Dr. Sarah', 'Williams', 'Female', '1980-03-10', '9876543225', 'sarah.williams@college.edu', 'Computer Science', 'Professor', '2015-07-01'),
('FAC002', 'Prof. David', 'Brown', 'Male', '1975-08-22', '9876543228', 'david.brown@college.edu', 'Electrical Engineering', 'Associate Professor', '2010-08-15'),
('FAC003', 'Dr. Lisa', 'Garcia', 'Female', '1982-11-05', '9876543231', 'lisa.garcia@college.edu', 'Mathematics', 'Assistant Professor', '2018-01-10');

-- Insert sample courses
INSERT IGNORE INTO courses (course_code, course_name, department, duration_years, total_semesters) VALUES
('BA101', 'Business Administration', 'Commerce', 3, 6),
('CS101', 'Computer Science', 'Science', 3, 6),
('EE101', 'Electrical Engineering', 'Engineering', 4, 8),
('ME101', 'Mechanical Engineering', 'Engineering', 4, 8),
('CE101', 'Civil Engineering', 'Engineering', 4, 8);

-- Insert sample subjects
INSERT IGNORE INTO subjects (subject_code, subject_name, course_id, faculty_id, semester) VALUES
('BA101', 'Principles of Management', 1, 1, 'I'),
('BA102', 'Business Mathematics', 1, 2, 'I'),
('BA201', 'Financial Accounting', 1, 1, 'II'),
('BA202', 'Marketing Management', 1, 2, 'II'),
('BA301', 'Human Resource Management', 1, 1, 'III'),
('BA302', 'Business Law', 1, 2, 'III'),
('CS101', 'Programming Fundamentals', 2, 1, 'I'),
('CS102', 'Data Structures', 2, 1, 'II'),
('CS201', 'Database Management', 2, 1, 'III'),
('CS202', 'Web Development', 2, 1, 'IV'),
('EE101', 'Circuit Theory', 3, 2, 'I'),
('EE102', 'Electrical Machines', 3, 2, 'II'),
('ME101', 'Engineering Mechanics', 4, 3, 'I'),
('ME102', 'Thermodynamics', 4, 3, 'II'),
('CE101', 'Structural Analysis', 5, 3, 'I'),
('CE102', 'Fluid Mechanics', 5, 3, 'II');

-- Insert sample books
INSERT IGNORE INTO library_books (book_title, author, category, total_copies, available_copies) VALUES
('Introduction to Algorithms', 'Thomas H. Cormen', 'Computer Science', 2, 1),

-- Insert sample fees structure
INSERT IGNORE INTO fees_structure (course, semester, year, tuition_fees, exam_fees, library_fees, hostel_fees, miscellaneous_fees, total_fees) VALUES
('Mechanical Engineering', 'I', '1st Year', 25000.00, 2000.00, 500.00, 1000.00, 1000.00, 28500.00),
('Bachelor of Science in Biotechnology', 'I', '1st Year', 30000.00, 2000.00, 500.00, 1000.00, 1500.00, 34000.00),
('Bachelor of Science in Physics', 'I', '1st Year', 29700.00, 2000.00, 500.00, 1000.00, 1500.00, 33700.00),
('Bachelor of Science in Mathematics', 'I', '1st Year', 26600.00, 2000.00, 500.00, 1000.00, 1500.00, 30600.00),
('Bachelor of Commerce', 'I', '1st Year', 20000.00, 2000.00, 500.00, 1000.00, 1500.00, 24000.00),
('Bachelor of Arts', 'I', '1st Year', 25000.00, 2000.00, 500.00, 1000.00, 1500.00, 28500.00),
('Bachelor of Business Administration (CA)', 'I', '1st Year', 30000.00, 2000.00, 500.00, 1000.00, 1500.00, 34000.00),
('Bachelor of Computer Science', 'I', '1st Year', 29700.00, 2000.00, 500.00, 1000.00, 1500.00, 33700.00),
('Diploma in Pharmacy', 'I', '1st Year', 26600.00, 2000.00, 500.00, 1000.00, 1500.00, 30600.00);

-- Insert sample fees
INSERT IGNORE INTO fees (student_id, receipt_number, fee_type, amount_payable, amount_paid, balance_due, payment_date, due_date, payment_method, transaction_id, status) VALUES
(1, 'REC001', 'Semester Fees', 28500.00, 28500.00, 0.00, '2023-08-15', '2023-08-15', 'Online', 'TXN001', 'Paid'),
(2, 'REC002', 'Semester Fees', 34000.00, 17000.00, 17000.00, '2023-08-10', '2023-08-15', 'Cash', 'TXN002', 'Partial'),
(3, 'REC003', 'Semester Fees', 33700.00, 33700.00, 0.00, '2023-08-12', '2023-08-15', 'Cheque', 'TXN003', 'Paid'),
(4, 'REC004', 'Semester Fees', 30600.00, 30600.00, 0.00, '2023-08-14', '2023-08-15', 'Online', 'TXN004', 'Paid'),
(5, 'REC005', 'Semester Fees', 24000.00, 12000.00, 12000.00, '2023-08-13', '2023-08-15', 'Cash', 'TXN005', 'Partial');

-- Create subjects table
CREATE TABLE IF NOT EXISTS subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject_code VARCHAR(20),
    subject_name VARCHAR(100) NOT NULL,
    course_id INT NOT NULL,
    faculty_id INT NULL,
    semester VARCHAR(20),
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (faculty_id) REFERENCES faculty(id) ON DELETE SET NULL
);

-- Exams table
CREATE TABLE IF NOT EXISTS exams (
    exam_id INT PRIMARY KEY AUTO_INCREMENT,
    exam_name VARCHAR(200) NOT NULL,
    course_id INT NOT NULL,
    semester VARCHAR(10) NOT NULL,
    exam_type ENUM('Internal', 'External', 'Final', 'Other') NOT NULL,
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Exam Schedule table
CREATE TABLE IF NOT EXISTS exam_schedule (
    schedule_id INT PRIMARY KEY AUTO_INCREMENT,
    exam_id INT NOT NULL,
    subject_id INT NOT NULL,
    exam_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (exam_id) REFERENCES exams(exam_id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

-- Insert sample exams
INSERT IGNORE INTO exams (exam_name, course_id, semester, exam_type, status) VALUES
('Computer Science Sem 2 Final Exam', 2, 'II', 'Final', 'Active'),
('Electrical Engineering Sem 1 Internal Exam', 3, 'I', 'Internal', 'Active');

-- Insert sample exam schedules
INSERT IGNORE INTO exam_schedule (exam_id, subject_id, exam_date, start_time, end_time) VALUES
(1, 7, '2024-05-15', '10:00:00', '12:00:00'),
(1, 8, '2024-05-16', '10:00:00', '12:00:00'),
(2, 11, '2024-05-20', '09:00:00', '11:00:00');

-- Exam Subjects table
CREATE TABLE IF NOT EXISTS exam_subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    exam_id INT NOT NULL,
    subject_id INT NOT NULL,
    exam_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    room_no VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);



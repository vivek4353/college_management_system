-- Library Books Management System - SQL Schema for phpMyAdmin Import

-- Create database if not exists (optional, can be removed if importing into existing database)
CREATE DATABASE IF NOT EXISTS college_cms;
USE college_cms;

-- Library Books table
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

-- Book Issues table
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

-- Sample Library Books Data (50 books)
INSERT IGNORE INTO library_books (book_title, author, isbn, category, publisher, publication_year, total_copies, available_copies, location, description, status) VALUES
('Introduction to Algorithms', 'Thomas H. Cormen', '9780262033848', 'Computer Science', 'MIT Press', 2009, 3, 2, 'Shelf A1', 'Comprehensive textbook on algorithms with clear explanations and examples.', 'Available'),
('Clean Code: A Handbook of Agile Software Craftsmanship', 'Robert C. Martin', '9780132350884', 'Computer Science', 'Prentice Hall', 2008, 2, 1, 'Shelf A2', 'Guide to writing clean, maintainable code following best practices.', 'Available'),
('The Pragmatic Programmer', 'Andrew Hunt and David Thomas', '9780201616224', 'Computer Science', 'Addison-Wesley', 1999, 2, 2, 'Shelf A3', 'Essential guide for software developers covering practical programming techniques.', 'Available'),
('Database System Concepts', 'Abraham Silberschatz', '9780073523323', 'Computer Science', 'McGraw-Hill', 2010, 4, 3, 'Shelf B1', 'Comprehensive coverage of database systems and concepts.', 'Available'),
('Operating System Concepts', 'Abraham Silberschatz', '9781119800361', 'Computer Science', 'Wiley', 2020, 3, 1, 'Shelf B2', 'Detailed explanation of operating system principles and implementation.', 'Available'),
('Data Structures and Algorithm Analysis in Java', 'Mark Allen Weiss', '9780132576277', 'Computer Science', 'Pearson', 2011, 2, 2, 'Shelf B3', 'Java-based approach to data structures and algorithms.', 'Available'),
('Computer Networks: A Top-Down Approach', 'James F. Kurose', '9780133594140', 'Computer Science', 'Pearson', 2016, 3, 2, 'Shelf C1', 'Comprehensive guide to computer networking concepts.', 'Available'),
('Artificial Intelligence: A Modern Approach', 'Stuart Russell', '9780134610993', 'Computer Science', 'Pearson', 2020, 2, 1, 'Shelf C2', 'Leading textbook on artificial intelligence and machine learning.', 'Available'),
('Software Engineering', 'Ian Sommerville', '9780137035151', 'Computer Science', 'Pearson', 2010, 3, 3, 'Shelf C3', 'Comprehensive guide to software engineering principles and practices.', 'Available'),
('Discrete Mathematics and Its Applications', 'Kenneth Rosen', '9780073383095', 'Mathematics', 'McGraw-Hill', 2011, 4, 3, 'Shelf D1', 'Essential mathematics for computer science students.', 'Available'),
('Linear Algebra and Its Applications', 'Gilbert Strang', '9780030105678', 'Mathematics', 'Cengage Learning', 2005, 2, 2, 'Shelf D2', 'Comprehensive linear algebra textbook with applications.', 'Available'),
('Calculus: Early Transcendentals', 'James Stewart', '9780538497909', 'Mathematics', 'Cengage Learning', 2012, 3, 2, 'Shelf D3', 'Complete calculus textbook for engineering and science students.', 'Available'),
('Physics for Scientists and Engineers', 'Raymond A. Serway', '9781133947271', 'Physics', 'Cengage Learning', 2013, 4, 3, 'Shelf E1', 'Comprehensive physics textbook with problem-solving approach.', 'Available'),
('Chemistry: The Central Science', 'Theodore L. Brown', '9780321910417', 'Chemistry', 'Pearson', 2014, 3, 2, 'Shelf E2', 'Leading general chemistry textbook with modern applications.', 'Available'),
('Biology', 'Campbell', '9780321558237', 'Biology', 'Pearson', 2009, 2, 1, 'Shelf E3', 'Comprehensive biology textbook covering all major concepts.', 'Available'),
('Principles of Economics', 'N. Gregory Mankiw', '9781305585126', 'Economics', 'Cengage Learning', 2017, 3, 3, 'Shelf F1', 'Clear and engaging introduction to economics principles.', 'Available'),
('Financial Accounting', 'Jerry J. Weygandt', '9781119502307', 'Accounting', 'Wiley', 2018, 4, 3, 'Shelf F2', 'Comprehensive financial accounting textbook with real-world examples.', 'Available'),
('Marketing Management', 'Philip Kotler', '9780133856460', 'Marketing', 'Pearson', 2015, 2, 1, 'Shelf F3', 'Leading marketing textbook covering strategy and implementation.', 'Available'),
('Human Resource Management', 'Gary Dessler', '9780134235455', 'Management', 'Pearson', 2016, 3, 2, 'Shelf G1', 'Comprehensive guide to human resource management practices.', 'Available'),
('Business Law: Text and Cases', 'Kenneth W. Clarkson', '9781337405644', 'Law', 'Cengage Learning', 2018, 2, 2, 'Shelf G2', 'Business law textbook with case studies and legal principles.', 'Available'),
('Java Programming Language', 'James Gosling', '9780321349804', 'Computer Science', 'Addison-Wesley', 2005, 3, 2, 'Shelf H1', 'Official guide to Java programming language.', 'Available'),
('Python Crash Course', 'Eric Matthes', '9781593279288', 'Computer Science', 'No Starch Press', 2019, 4, 3, 'Shelf H2', 'Fast-paced introduction to Python programming.', 'Available'),
('C++ Primer', 'Stanley B. Lippman', '9780321714114', 'Computer Science', 'Addison-Wesley', 2012, 2, 1, 'Shelf H3', 'Comprehensive C++ programming textbook.', 'Available'),
('Web Design with HTML, CSS, JavaScript and jQuery', 'Jon Duckett', '9781118907443', 'Computer Science', 'Wiley', 2014, 3, 3, 'Shelf I1', 'Visual guide to web development technologies.', 'Available'),
('Computer Organization and Design', 'David A. Patterson', '9780124077263', 'Computer Science', 'Morgan Kaufmann', 2013, 2, 2, 'Shelf I2', 'Hardware and software interface concepts.', 'Available'),
('Introduction to Machine Learning', 'Ethem Alpaydin', '9780262028189', 'Computer Science', 'MIT Press', 2014, 3, 2, 'Shelf I3', 'Comprehensive introduction to machine learning.', 'Available'),
('Digital Design', 'Morris Mano', '9780131989245', 'Computer Science', 'Pearson', 2006, 4, 3, 'Shelf J1', 'Principles of digital system design.', 'Available'),
('Signals and Systems', 'Alan V. Oppenheim', '9780138147570', 'Electrical Engineering', 'Pearson', 2010, 2, 1, 'Shelf J2', 'Fundamental concepts in signals and systems.', 'Available'),
('Electric Circuits', 'James W. Nilsson', '9780133760033', 'Electrical Engineering', 'Pearson', 2014, 3, 2, 'Shelf J3', 'Comprehensive coverage of electric circuit analysis.', 'Available'),
('Mechanics of Materials', 'James M. Gere', '9781111577735', 'Mechanical Engineering', 'Cengage Learning', 2012, 2, 2, 'Shelf K1', 'Analysis of stress and strain in materials.', 'Available'),
('Thermodynamics: An Engineering Approach', 'Yunus A. Cengel', '9780073398174', 'Mechanical Engineering', 'McGraw-Hill', 2014, 3, 3, 'Shelf K2', 'Engineering thermodynamics principles and applications.', 'Available'),
('Fluid Mechanics', 'Frank M. White', '9780073398273', 'Mechanical Engineering', 'McGraw-Hill', 2016, 4, 3, 'Shelf K3', 'Comprehensive fluid mechanics textbook.', 'Available'),
('Structural Analysis', 'Russell C. Hibbeler', '9780134610672', 'Civil Engineering', 'Pearson', 2017, 2, 1, 'Shelf L1', 'Analysis of structures and structural elements.', 'Available'),
('Soil Mechanics and Foundations', 'Muni Budhu', '9781119470717', 'Civil Engineering', 'Wiley', 2015, 3, 2, 'Shelf L2', 'Principles of soil mechanics and foundation engineering.', 'Available'),
('Transportation Engineering', 'C.J. Khisty', '9780131873217', 'Civil Engineering', 'Pearson', 2008, 2, 2, 'Shelf L3', 'Planning and design of transportation systems.', 'Available'),
('Organic Chemistry', 'Paula Yurkanis Bruice', '9780134042282', 'Chemistry', 'Pearson', 2016, 3, 3, 'Shelf M1', 'Comprehensive organic chemistry textbook.', 'Available'),
('Inorganic Chemistry', 'Catherine E. Housecroft', '9780273742753', 'Chemistry', 'Pearson', 2012, 2, 1, 'Shelf M2', 'Principles and applications of inorganic chemistry.', 'Available'),
('Physical Chemistry', 'Peter Atkins', '9780198769866', 'Chemistry', 'Oxford University Press', 2018, 3, 2, 'Shelf M3', 'Fundamental concepts in physical chemistry.', 'Available'),
('Molecular Biology of the Gene', 'James D. Watson', '9780321762436', 'Biology', 'Pearson', 2013, 2, 2, 'Shelf N1', 'Classic textbook on molecular biology.', 'Available'),
('Genetics: From Genes to Genomes', 'Hartwell', '9780073525266', 'Biology', 'McGraw-Hill', 2011, 3, 3, 'Shelf N2', 'Comprehensive genetics textbook.', 'Available'),
('Ecology: Concepts and Applications', 'Manuel C. Molles', '9780077837280', 'Biology', 'McGraw-Hill', 2015, 4, 3, 'Shelf N3', 'Principles and applications of ecology.', 'Available'),
('Microeconomics', 'Robert Pindyck', '9780133423855', 'Economics', 'Pearson', 2014, 2, 1, 'Shelf O1', 'Advanced microeconomic theory and applications.', 'Available'),
('Macroeconomics', 'N. Gregory Mankiw', '9781319106059', 'Economics', 'Worth Publishers', 2018, 3, 2, 'Shelf O2', 'Principles of macroeconomics.', 'Available'),
('International Economics', 'Paul Krugman', '9780133423640', 'Economics', 'Pearson', 2014, 2, 2, 'Shelf O3', 'Theory and policy of international trade and finance.', 'Available'),
('Managerial Accounting', 'Ray Garrison', '9780078025631', 'Accounting', 'McGraw-Hill', 2014, 3, 3, 'Shelf P1', 'Principles of managerial accounting.', 'Available'),
('Auditing and Assurance Services', 'Timothy Louwers', '9780077862343', 'Accounting', 'McGraw-Hill', 2014, 2, 1, 'Shelf P2', 'Comprehensive auditing textbook.', 'Available'),
('Taxation of Individuals', 'Brian Spilker', '9780077862374', 'Accounting', 'McGraw-Hill', 2016, 3, 2, 'Shelf P3', 'Principles of individual taxation.', 'Available');

-- Sample Issued Books Data (assuming student IDs 1-5 exist from main database)
INSERT IGNORE INTO issued_books (student_id, book_id, issue_date, due_date, status) VALUES
(1, 1, '2024-01-15', '2024-02-15', 'Issued'),
(2, 3, '2024-01-10', '2024-02-10', 'Issued'),
(3, 5, '2024-01-08', '2024-02-08', 'Returned'),
(4, 7, '2024-01-12', '2024-02-12', 'Overdue'),
(5, 9, '2024-01-20', '2024-02-20', 'Issued');

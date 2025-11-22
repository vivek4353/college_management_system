-- Import courses data into the courses table
-- Use INSERT IGNORE to avoid duplicates based on unique course_code

INSERT IGNORE INTO courses (course_code, course_name, department, duration_years, total_semesters, description, status) VALUES
('BBA-CA', 'B.B.A. (Computer Application)', 'Business Administration', 3, 6, 'A program focusing on business management and computer applications.', 'Active'),
('MSC-CS', 'M.Sc. (Computer Science)', 'Science', 2, 4, 'Advanced study in computer science with programming and research focus.', 'Active'),
('MCA', 'M.C.A. (Master of Computer Application)', 'Computer Science', 3, 6, 'A professional course in software development and application design.', 'Active'),
('BSC-CS', 'B.Sc. (Computer Science)', 'Science', 3, 6, 'Undergraduate program in computer science and technology.', 'Active'),
('BSC', 'B.Sc. (Bachelor of Science)', 'Science', 3, 6, 'A course covering fundamental sciences like physics, chemistry, and biology.', 'Active'),
('BSC-MATH', 'B.Sc. (Mathematics)', 'Mathematics', 3, 6, 'Undergraduate degree focusing on mathematical theories and applications.', 'Active'),
('DPH', 'D.Pharm (Diploma in Pharmacy)', 'Pharmacy', 2, 4, 'Diploma course covering pharmaceutical sciences and drug manufacturing.', 'Active'),
('BCOM', 'B.Com (Bachelor of Commerce)', 'Commerce', 3, 6, 'Focuses on accounting, finance, and business economics.', 'Active'),
('BA', 'B.A. (Bachelor of Arts)', 'Arts', 3, 6, 'Covers humanities subjects such as literature, sociology, and history.', 'Active');

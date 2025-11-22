-- Import exam records data into the examinations table
-- Use INSERT IGNORE to avoid duplicates based on unique constraints

INSERT IGNORE INTO examinations (exam_name, course, semester, exam_date, exam_time, duration_minutes, total_marks, passing_marks, status) VALUES
('Final Exam - Sem 3', 'B.Com (Bachelor of Commerce)', '3', '2025-06-26', '10:00:00', 180, 100, 40, 'Scheduled'),
('Mid-Term Exam - Sem 2', 'B.Sc. (Bachelor of Science)', '2', '2025-06-13', '09:00:00', 180, 100, 40, 'Scheduled'),
('Final Exam - Sem 5', 'D.Pharm (Diploma in Pharmacy)', '5', '2025-06-26', '13:00:00', 180, 100, 40, 'Scheduled'),
('Final Exam - Sem 1', 'B.Sc. (Mathematics)', '1', '2025-03-23', '09:00:00', 180, 100, 40, 'Scheduled'),
('Mid-Term Exam - Sem 4', 'B.Sc. (Mathematics)', '4', '2025-06-18', '13:00:00', 180, 100, 40, 'Scheduled'),
('Practical Exam - Sem 2', 'B.Sc. (Mathematics)', '2', '2025-07-22', '10:00:00', 180, 100, 40, 'Scheduled'),
('Practical Exam - Sem 6', 'M.Sc. (Computer Science)', '6', '2025-07-04', '14:00:00', 180, 100, 40, 'Scheduled'),
('Viva Exam - Sem 2', 'B.B.A. (Computer Application)', '2', '2025-04-15', '13:00:00', 180, 100, 40, 'Scheduled'),
('Practical Exam - Sem 2', 'D.Pharm (Diploma in Pharmacy)', '2', '2025-06-30', '09:00:00', 180, 100, 40, 'Scheduled'),
('Final Exam - Sem 2', 'D.Pharm (Diploma in Pharmacy)', '2', '2025-04-04', '13:00:00', 180, 100, 40, 'Scheduled'),
('Viva Exam - Sem 3', 'B.Sc. (Bachelor of Science)', '3', '2025-04-24', '14:00:00', 180, 100, 40, 'Scheduled'),
('Viva Exam - Sem 4', 'B.A. (Bachelor of Arts)', '4', '2025-07-16', '14:00:00', 180, 100, 40, 'Scheduled'),
('Viva Exam - Sem 6', 'M.Sc. (Computer Science)', '6', '2025-04-17', '09:00:00', 180, 100, 40, 'Scheduled'),
('Practical Exam - Sem 2', 'M.Sc. (Computer Science)', '2', '2025-05-01', '13:00:00', 180, 100, 40, 'Scheduled'),
('Mid-Term Exam - Sem 2', 'B.B.A. (Computer Application)', '2', '2025-08-09', '13:00:00', 180, 100, 40, 'Scheduled'),
('Practical Exam - Sem 1', 'B.Com (Bachelor of Commerce)', '1', '2025-08-24', '09:00:00', 180, 100, 40, 'Scheduled'),
('Practical Exam - Sem 6', 'B.Sc. (Mathematics)', '6', '2025-03-25', '13:00:00', 180, 100, 40, 'Scheduled'),
('Viva Exam - Sem 4', 'B.B.A. (Computer Application)', '4', '2025-04-18', '14:00:00', 180, 100, 40, 'Scheduled'),
('Practical Exam - Sem 3', 'B.Sc. (Bachelor of Science)', '3', '2025-05-16', '13:00:00', 180, 100, 40, 'Scheduled'),
('Practical Exam - Sem 3', 'M.C.A. (Master of Computer Application)', '3', '2025-04-11', '13:00:00', 180, 100, 40, 'Scheduled');

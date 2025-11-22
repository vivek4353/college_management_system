-- Import fee records data into the fees table
-- Use INSERT IGNORE to avoid duplicates based on unique receipt_number

INSERT IGNORE INTO fees (student_id, receipt_number, fee_type, amount_payable, amount_paid, balance_due, payment_date, due_date, payment_method, transaction_id, status) VALUES
(1, 'REC001', 'Tuition Fee', 12821.00, 6427.00, 6394.00, '2025-09-01', '2025-11-28', 'Bank Transfer', 'TXN906682', 'Partial'),
(2, 'REC002', 'Exam Fee', 14197.00, 5905.00, 8292.00, '2025-01-23', '2025-11-28', 'Cash', 'TXN462911', 'Partial'),
(3, 'REC003', 'Exam Fee', 10120.00, 5866.00, 4254.00, '2025-09-10', '2025-11-28', 'Card', 'TXN941276', 'Partial'),
(4, 'REC004', 'Hostel Fee', 22698.00, 15495.00, 7203.00, '2025-03-15', '2025-11-28', 'UPI', 'TXN699379', 'Partial'),
(5, 'REC005', 'Tuition Fee', 12178.00, 8321.00, 3857.00, '2025-07-13', '2025-11-28', 'Card', 'TXN245866', 'Partial'),
(6, 'REC006', 'Library Fee', 16035.00, 13530.00, 2505.00, '2025-07-05', '2025-11-28', 'Bank Transfer', 'TXN236171', 'Partial'),
(7, 'REC007', 'Library Fee', 11833.00, 7577.00, 4256.00, '2025-10-13', '2025-11-28', 'Card', 'TXN797381', 'Partial'),
(8, 'REC008', 'Library Fee', 19190.00, 12905.00, 6285.00, '2025-01-18', '2025-11-28', 'Card', 'TXN714760', 'Partial'),
(9, 'REC009', 'Tuition Fee', 12988.00, 5243.00, 7745.00, '2025-09-20', '2025-11-28', 'Cheque', 'TXN325727', 'Partial'),
(10, 'REC010', 'Library Fee', 21020.00, 11976.00, 9044.00, '2025-07-07', '2025-11-28', 'Bank Transfer', 'TXN356524', 'Partial'),
(11, 'REC011', 'Lab Fee', 18452.00, 12388.00, 6064.00, '2025-01-08', '2025-11-28', 'Cash', 'TXN474662', 'Partial'),
(12, 'REC012', 'Library Fee', 11189.00, 7361.00, 3828.00, '2025-02-23', '2025-11-28', 'UPI', 'TXN684204', 'Partial'),
(13, 'REC013', 'Library Fee', 23448.00, 21271.00, 2177.00, '2025-08-13', '2025-11-28', 'UPI', 'TXN230513', 'Partial'),
(14, 'REC014', 'Exam Fee', 15506.00, 12747.00, 2759.00, '2025-03-05', '2025-11-28', 'Card', 'TXN315827', 'Partial'),
(15, 'REC015', 'Exam Fee', 13031.00, 6794.00, 6237.00, '2025-08-05', '2025-11-28', 'Card', 'TXN210298', 'Partial'),
(16, 'REC016', 'Library Fee', 18812.00, 11313.00, 7499.00, '2025-01-02', '2025-11-28', 'Bank Transfer', 'TXN235767', 'Partial'),
(17, 'REC017', 'Hostel Fee', 23187.00, 21025.00, 2162.00, '2025-04-24', '2025-11-28', 'Cheque', 'TXN494343', 'Partial'),
(18, 'REC018', 'Lab Fee', 14878.00, 11035.00, 3843.00, '2025-03-07', '2025-11-28', 'Cheque', 'TXN958099', 'Partial'),
(19, 'REC019', 'Hostel Fee', 19532.00, 5817.00, 13715.00, '2025-01-15', '2025-11-28', 'UPI', 'TXN211886', 'Partial'),
(20, 'REC020', 'Tuition Fee', 18197.00, 16971.00, 1226.00, '2025-04-08', '2025-11-28', 'Bank Transfer', 'TXN861288', 'Partial');

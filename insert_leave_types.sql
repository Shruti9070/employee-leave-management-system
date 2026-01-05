-- Insert default leave types
INSERT INTO leave_types (name, code, description, days_per_year, is_paid) VALUES 
('Sick Leave', 'SL', 'Sick Leave', 10, 1),
('Annual Leave', 'AL', 'Annual Leave', 20, 1),
('Casual Leave', 'CL', 'Casual Leave', 8, 1),
('Maternity Leave', 'ML', 'Maternity Leave', 90, 1);

INSERT INTO USER (userName, password, firstName, lastName, role) VALUES
('bsmith', '$2y$10$GUqAG1mfVwS0C1BWWjjQx.DbPJwbJ9dOUhdY9VYy2ea5mzmZUBaQC', 'Bob', 'Smith', 'Admin'),
('pjones', '$2y$10$ryHs8GKuBAw4qCm.JzNmeOl7s3tvMpBIlSNPdpPUlDqe31ZhELOvm', 'Pat', 'Jones', 'Customer'),
('jdoe', '$2y$10$SEG2YTZfjAIR7x7GfNHWteVWM2PrWsMb0jZXDLlnmUOeEjlkJ2csG', 'Jane', 'Doe', 'Customer'),
('mchen', '$2y$10$dxeDCNrxamEXTeRbgs7JU.Tst2EQ0YlOrjhgaulcwqEMDb9p93OeG', 'Mei', 'Chen', 'Customer'),
('rpatel', '$2y$10$9XYE8atya5eELr.P904t2euTngbruaQyvHKImTAlFBJo3/DLtr2r2', 'Raj', 'Patel', 'Customer');

INSERT INTO ACCOUNT (userId, accountType, points) VALUES
(1, 'Admin', 10000),
(2, 'Standard', 6000),
(3, 'Standard', 5000),
(4, 'Premium', 120000),
(5, 'Standard', 2500);

INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES
('AirAsia Flight Voucher $50', 'Travel', 50.00, 5000),
('AirAsia Flight Voucher $100', 'Travel', 100.00, 10000),
('AirAsia Hotel Voucher $50', 'Travel', 50.00, 3500),
('Dining Credit $25', 'Dining', 25.00, 2000),
('Retail Shopping $50', 'Retail', 50.00, 4500),
('AirAsia Upgrade Voucher', 'Travel', 75.00, 7000),
('Airport Lounge Access', 'Travel', 40.00, 3000),
('In-Flight Meal Voucher', 'Dining', 15.00, 1000),
('Duty Free Retail $100', 'Retail', 100.00, 9000),
('Baggage Fee Waiver', 'Travel', 30.00, 2500),
('Premium Seat Selection', 'Travel', 20.00, 1500),
('Rental Car Credit $50', 'Travel', 50.00, 4000),
('Theme Park Ticket', 'Travel', 80.00, 7500),
('Coffee Shop Gift Card $10', 'Dining', 10.00, 800),
('Ride Share Credit $20', 'Travel', 20.00, 1800),
('Movie Theater Tickets', 'Retail', 30.00, 2500),
('Spa Service $50', 'Retail', 50.00, 4500),
('Fine Dining $100', 'Dining', 100.00, 8500),
('Priority Boarding Pass', 'Travel', 15.00, 1200),
('In-Flight Wi-Fi Pass', 'Travel', 10.00, 800);

-- ============================================================
--  Garage Service Management System - Final 3-Module Schema
--  Modules / Tables:
--    1. Customer
--    2. Service_Requests  (FK -> Customer)
--    3. Service_Orders    (FK -> Customer, FK -> Service_Requests)
-- ============================================================

CREATE DATABASE IF NOT EXISTS GarageServiceDB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE GarageServiceDB;

DROP TABLE IF EXISTS Service_Orders;
DROP TABLE IF EXISTS Service_Requests;
DROP TABLE IF EXISTS Customer;

-- Module 1: Customer
CREATE TABLE Customer (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    contact_no VARCHAR(15) NOT NULL,
    location VARCHAR(100),
    dob DATE,
    gender ENUM('Male','Female','Other')
) ENGINE=InnoDB;

-- Module 2: Service_Requests
CREATE TABLE Service_Requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    vehicle_model VARCHAR(100) NOT NULL,
    issue_description TEXT NOT NULL,
    service_type VARCHAR(40) NOT NULL,
    estimated_cost DECIMAL(10,2) NOT NULL,
    discount_percent DECIMAL(5,2) DEFAULT 0,
    request_date DATE NOT NULL,
    CHECK (estimated_cost >= 0),
    CHECK (discount_percent >= 0 AND discount_percent <= 100),
    FOREIGN KEY (customer_id) REFERENCES Customer(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Module 3: Service_Orders (Exact 6 fields)
CREATE TABLE Service_Orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    request_id INT NOT NULL,
    technician_name VARCHAR(100) NOT NULL,
    final_cost DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','In Progress','Completed') DEFAULT 'Pending',
    CHECK (final_cost >= 0),
    FOREIGN KEY (customer_id) REFERENCES Customer(id) ON DELETE RESTRICT,
    FOREIGN KEY (request_id) REFERENCES Service_Requests(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ===================== Sample Data =====================

INSERT INTO Customer (full_name, contact_no, location, dob, gender) VALUES
('Rahim Ahmed',   '01712345678', 'Mirpur',    '2000-01-15', 'Male'),
('Karim Hasan',   '01812345678', 'Uttara',    '1999-04-12', 'Male'),
('Nusrat Jahan',  '01512345678', 'Mirpur',    '2001-09-18', 'Female'),
('Sadia Islam',   '01912345678', 'Dhanmondi', '1998-07-21', 'Female'),
('Sakib Khan',    '01798765432', 'Banani',    '2000-12-30', 'Male'),
('Tariqul Islam', '01755667788', 'Tongi',     '2001-05-10', 'Male');

INSERT INTO Service_Requests (customer_id, vehicle_model, issue_description, service_type, estimated_cost, discount_percent, request_date) VALUES
(1, 'Toyota Corolla Axio', 'Engine oil change and filter check',       'Maintenance', 1800.00, 10, '2026-11-01'),
(2, 'Honda Civic 2020',    'Front brake pad grinding noise',           'Repair',      2500.00,  5, '2026-11-04'),
(3, 'Toyota Premio',       'AC not cooling properly in traffic',       'Electrical',  2200.00, 15, '2026-11-08'),
(4, 'Nissan X-Trail',      'Full exterior wash and interior polish',   'Detailing',    900.00,  0, '2026-11-12'),
(5, 'Mitsubishi Lancer',   'Battery dead, needs new 12V battery',      'Electrical',  4500.00, 10, '2026-11-15'),
(1, 'Suzuki Swift',        'Wheel alignment vibrating at high speed',  'Maintenance', 1500.00,  5, '2026-11-19'),
(2, 'Honda Grace',         'Engine misfire and full tune-up needed',   'Repair',      3200.00, 10, '2026-11-22');

INSERT INTO Service_Orders (customer_id, request_id, technician_name, final_cost, status) VALUES
(1, 1, 'Kamal Hasan',    1620.00, 'Completed'),
(2, 2, 'Sohel Rana',     2375.00, 'Completed'),
(3, 3, 'Mizanur Rahman', 1870.00, 'Completed'),
(4, 4, 'Kamal Hasan',     900.00, 'Completed'),
(5, 5, 'Sohel Rana',     4050.00, 'In Progress'),
(1, 6, 'Mizanur Rahman', 1425.00, 'Pending');

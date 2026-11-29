-- ============================================================
--  Garage Service Management System - Lab SQL Queries
--  3 Modules: Customer, Service_Requests, Service_Orders
-- ============================================================

USE GarageServiceDB;

-- 1. Describe & Basic Read
DESCRIBE Customer;
DESCRIBE Service_Requests;
DESCRIBE Service_Orders;

SELECT * FROM Customer;
SELECT * FROM Service_Requests;
SELECT * FROM Service_Orders;

-- 2. Customer Filters
SELECT * FROM Customer WHERE location = 'Mirpur';
SELECT * FROM Customer WHERE contact_no LIKE '017%' OR contact_no LIKE '015%';
SELECT * FROM Customer WHERE gender = 'Female';
SELECT * FROM Customer WHERE dob > '2000-01-01';

-- 3. Discounted Estimated Cost
SELECT
    id,
    vehicle_model,
    service_type,
    estimated_cost,
    discount_percent,
    ROUND(estimated_cost - (estimated_cost * discount_percent / 100), 2) AS Discounted_Cost
FROM Service_Requests;

-- 4. 3-Table JOIN: Service Order + Customer + Service Request
SELECT
    so.id AS Order_ID,
    c.full_name AS Customer,
    CONCAT(sr.vehicle_model, ' — ', sr.issue_description) AS Service_Request,
    so.technician_name AS Technician_Name,
    so.final_cost AS Final_Cost,
    so.status AS Status
FROM Service_Orders so
JOIN Customer c ON so.customer_id = c.id
JOIN Service_Requests sr ON so.request_id = sr.id;

-- 5. Orders Count & Total Revenue by Status (GROUP BY)
SELECT
    status,
    COUNT(*) AS Total_Orders,
    SUM(final_cost) AS Total_Revenue
FROM Service_Orders
GROUP BY status;

-- 6. Orders Count & Revenue by Technician (GROUP BY)
SELECT
    technician_name,
    COUNT(*) AS Assigned_Orders,
    SUM(final_cost) AS Total_Billed
FROM Service_Orders
GROUP BY technician_name
ORDER BY Total_Billed DESC;

-- 7. Customers Who Have Never Placed a Service Order (LEFT JOIN ... IS NULL)
SELECT c.id, c.full_name, c.location
FROM Customer c
LEFT JOIN Service_Orders so ON c.id = so.customer_id
WHERE so.id IS NULL;

-- 8. Service Requests Without a Service Order Yet (LEFT JOIN ... IS NULL)
SELECT sr.id, sr.vehicle_model, sr.issue_description
FROM Service_Requests sr
LEFT JOIN Service_Orders so ON sr.id = so.request_id
WHERE so.id IS NULL;

-- 9. All 5 Standard Aggregate Functions (COUNT, SUM, AVG, MIN, MAX)
SELECT
    COUNT(*) AS Total_Orders,
    SUM(final_cost) AS Total_Revenue,
    ROUND(AVG(final_cost), 2) AS Avg_Order_Cost,
    MIN(final_cost) AS Lowest_Order,
    MAX(final_cost) AS Highest_Order
FROM Service_Orders;

USE GarageServiceDB;

-- 1. 3-Table JOIN: Full Service Orders with Customer, Service Request, Discount & Net Cost
SELECT so.id AS Order_ID,
       c.full_name AS Customer,
       CONCAT(sr.vehicle_model, ' - ', sr.issue_description) AS Service_Request,
       so.technician_name AS Technician_Name,
       so.final_cost AS Final_Cost,
       so.discount_percent AS Discount_Percent,
       ROUND(so.final_cost * (1 - so.discount_percent / 100), 2) AS Net_Cost,
       so.status AS Status
FROM Service_Orders so
JOIN Customer c ON so.customer_id = c.id
JOIN Service_Requests sr ON so.request_id = sr.id
ORDER BY so.id ASC;

-- 2. Aggregate Summary on Service Orders (Net Cost after Discount)
SELECT COUNT(*) AS Total_Orders,
       ROUND(SUM(final_cost * (1 - discount_percent / 100)), 2) AS Total_Net_Revenue,
       ROUND(AVG(final_cost * (1 - discount_percent / 100)), 2) AS Avg_Order_Net_Cost,
       ROUND(MIN(final_cost * (1 - discount_percent / 100)), 2) AS Lowest_Order,
       ROUND(MAX(final_cost * (1 - discount_percent / 100)), 2) AS Highest_Order
FROM Service_Orders;

-- 3. Technician Workload and Net Revenue (GROUP BY)
SELECT technician_name,
       COUNT(*) AS Orders_Handled,
       ROUND(SUM(final_cost * (1 - discount_percent / 100)), 2) AS Total_Billed
FROM Service_Orders
GROUP BY technician_name
ORDER BY Total_Billed DESC;

-- 4. Order Count by Status
SELECT status, COUNT(*) AS Order_Count
FROM Service_Orders
GROUP BY status;

-- 5. Unassigned Service Requests (LEFT JOIN ... IS NULL)
SELECT sr.id, c.full_name AS Customer, sr.vehicle_model, sr.issue_description, sr.request_date
FROM Service_Requests sr
JOIN Customer c ON sr.customer_id = c.id
LEFT JOIN Service_Orders so ON sr.id = so.request_id
WHERE so.id IS NULL;

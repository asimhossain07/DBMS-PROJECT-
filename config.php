<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$dbname = "GarageServiceDB";

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS Customer (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(100) NOT NULL,
            contact_no VARCHAR(20) NOT NULL,
            location VARCHAR(150) DEFAULT NULL,
            dob DATE DEFAULT NULL,
            gender ENUM('Male','Female','Other') NOT NULL DEFAULT 'Male'
        ) ENGINE=InnoDB
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS Service_Requests (
            id INT AUTO_INCREMENT PRIMARY KEY,
            customer_id INT NOT NULL,
            vehicle_model VARCHAR(100) NOT NULL,
            issue_description TEXT NOT NULL,
            service_type VARCHAR(50) NOT NULL,
            estimated_cost DECIMAL(10,2) NOT NULL,
            request_date DATE NOT NULL,
            CHECK (estimated_cost >= 0),
            FOREIGN KEY (customer_id) REFERENCES Customer(id) ON DELETE CASCADE
        ) ENGINE=InnoDB
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS Service_Orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            customer_id INT NOT NULL,
            request_id INT NOT NULL,
            technician_name VARCHAR(100) NOT NULL,
            final_cost DECIMAL(10,2) NOT NULL,
            discount_percent DECIMAL(5,2) NOT NULL DEFAULT 0,
            status ENUM('Pending','In Progress','Completed') NOT NULL DEFAULT 'Pending',
            CHECK (final_cost >= 0),
            CHECK (discount_percent >= 0 AND discount_percent <= 100),
            FOREIGN KEY (customer_id) REFERENCES Customer(id) ON DELETE CASCADE,
            FOREIGN KEY (request_id) REFERENCES Service_Requests(id) ON DELETE CASCADE
        ) ENGINE=InnoDB
    ");

    // Auto-migrate existing XAMPP database if Service_Orders doesn't have discount_percent yet
    $hasOrderDiscount = $pdo->query("SHOW COLUMNS FROM Service_Orders LIKE 'discount_percent'")->fetch();
    if (!$hasOrderDiscount) {
        $pdo->exec("ALTER TABLE Service_Orders ADD COLUMN discount_percent DECIMAL(5,2) NOT NULL DEFAULT 0 AFTER final_cost");
    }
    $hasReqDiscount = $pdo->query("SHOW COLUMNS FROM Service_Requests LIKE 'discount_percent'")->fetch();
    if ($hasReqDiscount) {
        $pdo->exec("ALTER TABLE Service_Requests DROP COLUMN discount_percent");
    }

    // Seed sample data only if Customer table is empty
    $cCount = (int)$pdo->query("SELECT COUNT(*) FROM Customer")->fetchColumn();
    if ($cCount === 0) {
        $pdo->exec("
            INSERT INTO Customer (full_name, contact_no, location, dob, gender) VALUES
            ('Rahim Ahmed', '01711-100001', 'Uttara, Dhaka', '1992-04-15', 'Male'),
            ('Karim Hasan', '01711-100002', 'Tongi, Gazipur', '1988-09-20', 'Male'),
            ('Nusrat Jahan', '01811-200003', 'Mirpur, Dhaka', '1995-11-05', 'Female'),
            ('Sadia Islam', '01911-300004', 'Dhanmondi, Dhaka', '1997-02-18', 'Female'),
            ('Sakib Khan', '01611-400005', 'Banani, Dhaka', '1990-07-30', 'Male'),
            ('Tariqul Islam', '01511-500006', 'Tongi, Gazipur', '1994-12-10', 'Male')
        ");

        $pdo->exec("
            INSERT INTO Service_Requests (customer_id, vehicle_model, issue_description, service_type, estimated_cost, request_date) VALUES
            (1, 'Toyota Corolla Axio', 'Engine oil change and filter replacement', 'Maintenance', 1800.00, '2026-10-10'),
            (2, 'Honda Civic 2020', 'Front brake pad replacement and rotor check', 'Repair', 2500.00, '2026-10-12'),
            (3, 'Toyota Premio', 'Battery drain and alternator wiring check', 'Electrical', 2200.00, '2026-10-15'),
            (4, 'Nissan X-Trail', 'Full exterior polish and interior deep clean', 'Detailing', 1000.00, '2026-10-18'),
            (5, 'Mitsubishi Lancer', 'AC compressor repair and gas refill', 'Electrical', 4500.00, '2026-10-20'),
            (1, 'Suzuki Swift', 'Periodic tune-up and wheel alignment', 'Maintenance', 1500.00, '2026-10-22'),
            (6, 'Honda Grace', 'Suspension noise on rough roads', 'Repair', 3200.00, '2026-10-25')
        ");

        $pdo->exec("
            INSERT INTO Service_Orders (customer_id, request_id, technician_name, final_cost, discount_percent, status) VALUES
            (1, 1, 'Kamal Hasan', 1800.00, 10.00, 'Completed'),
            (2, 2, 'Sohel Rana', 2500.00, 5.00, 'Completed'),
            (3, 3, 'Mizanur Rahman', 2200.00, 15.00, 'Completed'),
            (4, 4, 'Kamal Hasan', 1000.00, 10.00, 'Completed'),
            (5, 5, 'Sohel Rana', 4500.00, 10.00, 'In Progress'),
            (1, 6, 'Mizanur Rahman', 1500.00, 5.00, 'Pending')
        ");
    }
} catch (PDOException $e) {
    die("Database connection failed: " . htmlspecialchars($e->getMessage()));
}

function h($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

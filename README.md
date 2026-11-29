# Garage Service Management System — Final 3-Module Project

## 3 Modules
1. **Customer** (`customers.php` → `Customer` table)
2. **Service Requests** (`service_requests.php` → `Service_Requests` table)
3. **Service Orders** (`service_orders.php` → `Service_Orders` table: Order ID, Customer, Service Request, Technician Name, Final Cost, Status)

## How to Run on XAMPP (PHP + MySQL)
1. Extract `garage-project` into `C:\xampp\htdocs\garage-project`.
2. Start **Apache** and **MySQL** in XAMPP Control Panel.
3. Open **`http://localhost/garage-project/`** in your browser.
   *(Note: `config.php` automatically creates `GarageServiceDB` and all 3 tables on first visit. If you previously imported an older version of `GarageServiceDB`, re-import `database.sql` in phpMyAdmin to refresh the schema.)*

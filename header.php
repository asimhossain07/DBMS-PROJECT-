<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Garage Service Management System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div class="header-overlay">
      <div class="brand-box">
        <img src="images/logo.jpg" alt="Garage Logo" class="brand-logo">
        <h1>Garage Service Management System</h1>
      </div>
    </div>
  </header>

  <nav class="main-nav">
    <a href="customers.php" class="nav-link <?php echo ($currentPage === 'customers.php') ? 'active' : ''; ?>">Customer</a>
    <a href="service_requests.php" class="nav-link <?php echo ($currentPage === 'service_requests.php') ? 'active' : ''; ?>">Service Requests</a>
    <a href="service_orders.php" class="nav-link <?php echo ($currentPage === 'service_orders.php') ? 'active' : ''; ?>">Service Orders</a>
  </nav>

  <main class="container">

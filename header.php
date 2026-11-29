<?php
$active = $active ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? "Garage Service Management System") ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Nunito+Sans:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --orange-dark: #c2410c;
      --orange: #ea580c;
      --orange-bright: #f97316;
      --orange-soft: #fff7ed;
      --sky-dark: #0369a1;
      --sky: #0284c7;
      --sky-mid: #38bdf8;
      --sky-light: #e0f2fe;
      --sky-border: #bae6fd;
      --text: #0f172a;
      --muted: #475569;
      --white: #ffffff;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: "Nunito Sans", "Segoe UI", Arial, sans-serif;
      color: var(--text);
      line-height: 1.6;
      background-color: var(--sky-light);
      background-image: linear-gradient(rgba(224, 242, 254, 0.80), rgba(240, 249, 255, 0.90)), url("images/background.png");
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      min-height: 100vh;
    }
    .header {
      background-image: linear-gradient(115deg, rgba(3, 105, 161, 0.84) 0%, rgba(2, 132, 199, 0.68) 55%, rgba(234, 88, 12, 0.78) 100%), url("images/background.png");
      background-size: cover;
      background-position: center;
      color: var(--white);
      padding: 34px 24px 30px;
      text-align: center;
      border-bottom: 5px solid var(--orange-bright);
      box-shadow: 0 6px 20px rgba(3, 105, 161, 0.22);
    }
    .header-brand {
      display: inline-flex;
      align-items: center;
      gap: 16px;
      justify-content: center;
      flex-wrap: wrap;
      background: rgba(15, 23, 42, 0.42);
      backdrop-filter: blur(6px);
      padding: 12px 24px;
      border-radius: 18px;
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    .header-brand img {
      width: 68px;
      height: 68px;
      object-fit: contain;
      border-radius: 14px;
      background: var(--white);
      padding: 4px;
      border: 3px solid var(--orange-bright);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }
    .header h1 {
      font-family: "Lora", Georgia, serif;
      font-size: 2rem;
      letter-spacing: 0.4px;
      text-shadow: 0 2px 6px rgba(0,0,0,0.35);
    }
    nav {
      background: rgba(255, 255, 255, 0.94);
      backdrop-filter: blur(8px);
      position: sticky;
      top: 0;
      z-index: 10;
      border-bottom: 2px solid var(--sky-border);
      box-shadow: 0 2px 10px rgba(2, 132, 199, 0.08);
    }
    .nav {
      list-style: none;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 8px;
      padding: 11px 14px;
    }
    .nav a, .nav button {
      display: inline-block;
      text-decoration: none;
      background: transparent;
      border: 1px solid transparent;
      cursor: pointer;
      font: inherit;
      color: var(--sky-dark);
      font-weight: 700;
      padding: 8px 20px;
      border-radius: 999px;
      transition: all 0.15s ease;
    }
    .nav a:hover, .nav button:hover {
      background: var(--sky-light);
      border-color: var(--sky-mid);
      color: var(--sky-dark);
    }
    .nav a.active, .nav button.active {
      background: var(--orange);
      color: var(--white);
      border-color: var(--orange-dark);
      box-shadow: 0 3px 10px rgba(234, 88, 12, 0.28);
    }
    .container { max-width: 1080px; margin: 0 auto; padding: 24px 16px 52px; }
    section {
      margin-top: 20px;
      background: rgba(255, 255, 255, 0.94);
      backdrop-filter: blur(6px);
      border: 1px solid var(--sky-border);
      border-radius: 16px;
      padding: 22px 24px;
      box-shadow: 0 6px 20px rgba(3, 105, 161, 0.08);
    }
    section h2 {
      font-family: "Lora", Georgia, serif;
      color: var(--sky-dark);
      font-size: 1.5rem;
      margin-bottom: 14px;
    }
    .table-box {
      background: var(--white);
      border-radius: 12px;
      overflow-x: auto;
      border: 1px solid var(--sky-border);
    }
    table { width: 100%; border-collapse: collapse; min-width: 580px; }
    th {
      background: var(--sky-dark);
      color: var(--white);
      text-align: left;
      padding: 12px 14px;
      font-weight: 700;
      font-size: 0.9rem;
    }
    td { padding: 11px 14px; border-top: 1px solid #e0f2fe; font-size: 0.93rem; }
    tr:nth-child(even) td { background: #f8fcff; }
    .money { font-weight: 700; white-space: nowrap; color: var(--sky-dark); }
    .badge {
      display: inline-block;
      padding: 2px 10px;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 700;
      background: var(--sky-light);
      color: var(--sky-dark);
    }
    .badge.orange { background: #ffedd5; color: var(--orange-dark); }
    .badge.green { background: #dcfce7; color: #166534; }
    .flash {
      padding: 12px 16px;
      border-radius: 10px;
      margin-bottom: 14px;
      font-weight: 700;
    }
    .flash.ok { background: #e0f2fe; color: var(--sky-dark); border: 1px solid var(--sky-mid); }
    .flash.error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    .add-box {
      background: #f8fcff;
      border: 1px solid var(--sky-border);
      border-radius: 12px;
      margin-bottom: 16px;
    }
    .add-box summary {
      cursor: pointer;
      padding: 12px 16px;
      font-weight: 800;
      color: var(--orange-dark);
    }
    .add-box[open] summary { border-bottom: 1px solid var(--sky-border); }
    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
      gap: 12px;
      padding: 16px;
    }
    .form-grid label { display: block; font-size: 0.84rem; color: var(--sky-dark); font-weight: 700; }
    .form-grid input, .form-grid select {
      width: 100%;
      margin-top: 4px;
      padding: 9px 10px;
      border: 1px solid var(--sky-border);
      border-radius: 8px;
      font: inherit;
      color: var(--text);
      background: var(--white);
    }
    .form-grid input:focus, .form-grid select:focus {
      outline: 3px solid rgba(249, 115, 22, 0.25);
      border-color: var(--orange);
    }
    .btn-save {
      background: var(--orange);
      color: var(--white);
      border: none;
      padding: 10px 22px;
      border-radius: 8px;
      font: inherit;
      font-weight: 700;
      cursor: pointer;
      align-self: end;
    }
    .btn-save:hover { background: var(--orange-dark); }
    .btn-del {
      background: transparent;
      color: #b91c1c;
      border: 1px solid #fca5a5;
      padding: 4px 10px;
      border-radius: 8px;
      font: inherit;
      font-size: 0.83rem;
      cursor: pointer;
    }
    .btn-del:hover { background: #fee2e2; }
    .workflow-note {
      margin-top: 18px;
      padding: 12px 16px;
      background: var(--orange-soft);
      border: 1px solid #fed7aa;
      border-radius: 10px;
      font-size: 0.88rem;
      color: var(--text);
    }
    .workflow-note ol { padding-left: 20px; margin-top: 4px; }
    .footer {
      text-align: center;
      color: var(--sky-dark);
      padding: 20px;
      font-size: 0.9rem;
      font-weight: 600;
      border-top: 3px solid var(--orange-bright);
      background: rgba(255, 255, 255, 0.94);
    }
    .footer a { color: var(--orange-dark); text-decoration: none; font-weight: 700; }
    @media (max-width: 640px) {
      .header h1 { font-size: 1.5rem; }
      section { padding: 16px; }
    }

  </style>
</head>
<body id="top">

  <header class="header">
    <div class="header-brand">
      <img src="images/logo.jpg" alt="Garage Service Management Logo">
      <h1>Garage Service Management System</h1>
    </div>
  </header>

  <nav>
    <ul class="nav">
      <li><a href="customers.php"        class="<?= $active == 'customer' ? 'active' : '' ?>">Customer</a></li>
      <li><a href="service_requests.php" class="<?= $active == 'requests' ? 'active' : '' ?>">Service Requests</a></li>
      <li><a href="service_orders.php"   class="<?= $active == 'orders'   ? 'active' : '' ?>">Service Orders</a></li>
    </ul>
  </nav>

  <main class="container">
    <?php
    if (isset($_GET['ok']))    echo '<div class="flash ok">'    . e($_GET['ok'])    . '</div>';
    if (isset($_GET['error'])) echo '<div class="flash error">' . e($_GET['error']) . '</div>';
    ?>

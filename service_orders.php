<?php
require "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    try {
        $stmt = $pdo->prepare("INSERT INTO Service_Orders (customer_id, request_id, technician_name, final_cost, status) VALUES (:customer_id, :request_id, :technician_name, :final_cost, :status)");
        $stmt->execute([
            ':customer_id'     => post('customer_id'),
            ':request_id'      => post('request_id'),
            ':technician_name' => post('technician_name'),
            ':final_cost'      => post('final_cost'),
            ':status'          => post('status'),
        ]);
        go("service_orders.php", "Service order added successfully.");
    } catch (PDOException $e) {
        go("service_orders.php", "Could not add order: " . $e->getMessage(), "error");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    try {
        $stmt = $pdo->prepare("DELETE FROM Service_Orders WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        go("service_orders.php", "Service order deleted.");
    } catch (PDOException $e) {
        go("service_orders.php", "Delete failed.", "error");
    }
}

$orders = $pdo->query("
    SELECT so.id, c.full_name AS customer_name, sr.vehicle_model, sr.issue_description,
           so.technician_name, so.final_cost, so.status
    FROM Service_Orders so
    JOIN Customer c ON so.customer_id = c.id
    JOIN Service_Requests sr ON so.request_id = sr.id
    ORDER BY so.id
")->fetchAll();

$customers = $pdo->query("SELECT id, full_name FROM Customer ORDER BY full_name")->fetchAll();
$requests  = $pdo->query("
    SELECT sr.id, sr.vehicle_model, sr.issue_description, c.full_name AS customer_name
    FROM Service_Requests sr
    JOIN Customer c ON sr.customer_id = c.id
    ORDER BY sr.id
")->fetchAll();

$pageTitle = "Service Orders - Garage Service Management";
$active    = "orders";
require "header.php";
?>

<section>
  <h2>Service Orders</h2>

  <details class="add-box" open>
    <summary>+ Add Service Order</summary>
    <form method="post" class="form-grid">
      <input type="hidden" name="action" value="add">
      <label>Customer
        <select name="customer_id" required>
          <?php foreach ($customers as $c): ?>
            <option value="<?= e($c['id']) ?>"><?= e($c['full_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Service Request
        <select name="request_id" required>
          <?php foreach ($requests as $r): ?>
            <option value="<?= e($r['id']) ?>">#<?= e($r['id']) ?> — <?= e($r['vehicle_model']) ?>: <?= e($r['issue_description']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Technician Name <input type="text" name="technician_name" placeholder="Kamal Hasan" required></label>
      <label>Final Cost (৳) <input type="number" name="final_cost" min="0" step="0.01" placeholder="1800" required></label>
      <label>Status
        <select name="status" required>
          <?php foreach ($ORDER_STATUS as $st): ?>
            <option><?= e($st) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <button class="btn-save" type="submit">Save Order</button>
    </form>
  </details>

  <div class="table-box">
    <table>
      <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Service Request</th>
        <th>Technician Name</th>
        <th>Final Cost</th>
        <th>Status</th>
        <th></th>
      </tr>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td>#<?= e($o['id']) ?></td>
          <td><strong><?= e($o['customer_name']) ?></strong></td>
          <td><?= e($o['vehicle_model']) ?> — <?= e($o['issue_description']) ?></td>
          <td><?= e($o['technician_name']) ?></td>
          <td class="money">৳ <?= taka($o['final_cost']) ?></td>
          <td><span class="badge <?= $o['status'] === 'Completed' ? 'green' : 'orange' ?>"><?= e($o['status']) ?></span></td>
          <td>
            <form method="post" onsubmit="return confirm('Delete this service order?');">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= e($o['id']) ?>">
              <button class="btn-del" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</section>

<?php require "footer.php"; ?>

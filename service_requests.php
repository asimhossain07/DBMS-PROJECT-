<?php
require "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    try {
        $stmt = $pdo->prepare("INSERT INTO Service_Requests (customer_id, vehicle_model, issue_description, service_type, estimated_cost, discount_percent, request_date) VALUES (:customer_id, :vehicle_model, :issue_description, :service_type, :estimated_cost, :discount_percent, :request_date)");
        $stmt->execute([
            ':customer_id'       => post('customer_id'),
            ':vehicle_model'     => post('vehicle_model'),
            ':issue_description' => post('issue_description'),
            ':service_type'      => post('service_type'),
            ':estimated_cost'    => post('estimated_cost'),
            ':discount_percent'  => post('discount_percent'),
            ':request_date'      => post('request_date'),
        ]);
        go("service_requests.php", "Service request added successfully.");
    } catch (PDOException $e) {
        go("service_requests.php", "Could not add request: " . $e->getMessage(), "error");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    try {
        $stmt = $pdo->prepare("DELETE FROM Service_Requests WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        go("service_requests.php", "Service request deleted.");
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') {
            go("service_requests.php", "Cannot delete: a Service Order already exists for this request.", "error");
        }
        go("service_requests.php", "Delete failed.", "error");
    }
}

$requests = $pdo->query("
    SELECT sr.*, c.full_name AS customer_name,
           ROUND(sr.estimated_cost - (sr.estimated_cost * sr.discount_percent / 100), 2) AS discounted_cost
    FROM Service_Requests sr
    JOIN Customer c ON sr.customer_id = c.id
    ORDER BY sr.id
")->fetchAll();

$customers = $pdo->query("SELECT id, full_name FROM Customer ORDER BY full_name")->fetchAll();

$pageTitle = "Service Requests - Garage Service Management";
$active    = "requests";
require "header.php";
?>

<section>
  <h2>Service Requests</h2>

  <details class="add-box" open>
    <summary>+ Add Service Request</summary>
    <form method="post" class="form-grid">
      <input type="hidden" name="action" value="add">
      <label>Customer
        <select name="customer_id" required>
          <?php foreach ($customers as $c): ?>
            <option value="<?= e($c['id']) ?>"><?= e($c['full_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Vehicle Model <input type="text" name="vehicle_model" placeholder="Toyota Corolla Axio" required></label>
      <label>Service Type
        <select name="service_type" required>
          <?php foreach ($SERVICE_TYPES as $t): ?>
            <option><?= e($t) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Estimated Cost (৳) <input type="number" name="estimated_cost" min="0" step="0.01" placeholder="2000" required></label>
      <label>Discount (%) <input type="number" name="discount_percent" min="0" max="100" step="0.01" value="5" required></label>
      <label>Request Date <input type="date" name="request_date" value="<?= date('Y-m-d') ?>" required></label>
      <label>Issue Description <input type="text" name="issue_description" placeholder="Describe vehicle issue" required></label>
      <button class="btn-save" type="submit">Save Request</button>
    </form>
  </details>

  <div class="table-box">
    <table>
      <tr><th>ID</th><th>Customer</th><th>Vehicle Model</th><th>Type</th><th>Issue Description</th><th>Est. Cost</th><th>Discount</th><th>Net Cost</th><th>Date</th><th></th></tr>
      <?php foreach ($requests as $r): ?>
        <tr>
          <td>#<?= e($r['id']) ?></td>
          <td><strong><?= e($r['customer_name']) ?></strong></td>
          <td><?= e($r['vehicle_model']) ?></td>
          <td><span class="badge"><?= e($r['service_type']) ?></span></td>
          <td><?= e($r['issue_description']) ?></td>
          <td class="money">৳ <?= taka($r['estimated_cost']) ?></td>
          <td><?= e($r['discount_percent']) ?>%</td>
          <td class="money">৳ <?= taka($r['discounted_cost']) ?></td>
          <td><?= e($r['request_date']) ?></td>
          <td>
            <form method="post" onsubmit="return confirm('Delete this service request?');">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= e($r['id']) ?>">
              <button class="btn-del" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</section>

<?php require "footer.php"; ?>

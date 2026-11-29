<?php
require_once "config.php";

$msg = $_GET["msg"] ?? "";
$err = "";

// Handle Delete
if (isset($_GET["delete"])) {
    $delId = (int)$_GET["delete"];
    if ($delId > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM Service_Requests WHERE id = ?");
            $stmt->execute([$delId]);
            header("Location: service_requests.php?msg=" . urlencode("Service request deleted successfully."));
            exit;
        } catch (PDOException $e) {
            $err = "Cannot delete this service request because a service order is linked to it.";
        }
    }
}

// Handle Add or Update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id                = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
    $customer_id       = (int)($_POST["customer_id"] ?? 0);
    $vehicle_model     = trim($_POST["vehicle_model"] ?? "");
    $issue_description = trim($_POST["issue_description"] ?? "");
    $service_type      = trim($_POST["service_type"] ?? "");
    $estimated_cost    = (float)($_POST["estimated_cost"] ?? -1);
    $discount_percent  = (float)($_POST["discount_percent"] ?? 0);
    $request_date      = trim($_POST["request_date"] ?? "");

    if ($customer_id <= 0 || $vehicle_model === "" || $issue_description === "" || $service_type === "" || $request_date === "") {
        $err = "Please fill in all required fields.";
    } elseif ($estimated_cost < 0) {
        $err = "Estimated cost cannot be negative.";
    } elseif ($discount_percent < 0 || $discount_percent > 100) {
        $err = "Discount percent must be between 0 and 100.";
    } else {
        try {
            if ($id > 0) {
                $stmt = $pdo->prepare("
                    UPDATE Service_Requests
                    SET customer_id = ?, vehicle_model = ?, issue_description = ?, service_type = ?,
                        estimated_cost = ?, discount_percent = ?, request_date = ?
                    WHERE id = ?
                ");
                $stmt->execute([$customer_id, $vehicle_model, $issue_description, $service_type, $estimated_cost, $discount_percent, $request_date, $id]);
                header("Location: service_requests.php?msg=" . urlencode("Service request updated successfully."));
                exit;
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO Service_Requests (customer_id, vehicle_model, issue_description, service_type, estimated_cost, discount_percent, request_date)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$customer_id, $vehicle_model, $issue_description, $service_type, $estimated_cost, $discount_percent, $request_date]);
                header("Location: service_requests.php?msg=" . urlencode("Service request added successfully."));
                exit;
            }
        } catch (PDOException $e) {
            $err = "Database error: " . $e->getMessage();
        }
    }
}

// Load record if editing
$editReq = null;
if (isset($_GET["edit"])) {
    $editId = (int)$_GET["edit"];
    if ($editId > 0) {
        $stmt = $pdo->prepare("SELECT * FROM Service_Requests WHERE id = ?");
        $stmt->execute([$editId]);
        $editReq = $stmt->fetch() ?: null;
    }
}

$customers = $pdo->query("SELECT id, full_name FROM Customer ORDER BY full_name ASC")->fetchAll();
$requests  = $pdo->query("
    SELECT sr.*, c.full_name AS customer_name,
           ROUND(sr.estimated_cost * (1 - sr.discount_percent / 100), 2) AS net_cost
    FROM Service_Requests sr
    JOIN Customer c ON sr.customer_id = c.id
    ORDER BY sr.id ASC
")->fetchAll();

include "header.php";
?>

<?php if ($msg !== ""): ?>
  <div class="alert alert-success"><?php echo h($msg); ?></div>
<?php endif; ?>

<?php if ($err !== ""): ?>
  <div class="alert alert-error"><?php echo h($err); ?></div>
<?php endif; ?>

<h2 class="page-heading">Service Requests</h2>

<section class="card form-card">
  <h3><?php echo $editReq ? "Edit service request" : "Add new service request"; ?></h3>
  <form method="POST" action="service_requests.php" class="app-form">
    <?php if ($editReq): ?>
      <input type="hidden" name="id" value="<?php echo (int)$editReq['id']; ?>">
    <?php endif; ?>

    <div class="form-row">
      <div class="form-group">
        <label for="customer_id">Customer</label>
        <select id="customer_id" name="customer_id" required>
          <option value="">-- Select Customer --</option>
          <?php foreach ($customers as $c): ?>
            <option value="<?php echo (int)$c['id']; ?>"
              <?php echo ((int)($editReq['customer_id'] ?? 0) === (int)$c['id']) ? 'selected' : ''; ?>>
              <?php echo h($c['full_name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="vehicle_model">Vehicle Model</label>
        <input type="text" id="vehicle_model" name="vehicle_model" required
               placeholder="e.g. Toyota Corolla Axio"
               value="<?php echo h($editReq['vehicle_model'] ?? ''); ?>">
      </div>
    </div>

    <div class="form-group">
      <label for="issue_description">Issue Description</label>
      <input type="text" id="issue_description" name="issue_description" required
             placeholder="Describe the vehicle problem"
             value="<?php echo h($editReq['issue_description'] ?? ''); ?>">
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="service_type">Service Type</label>
        <?php $curType = $editReq['service_type'] ?? 'Maintenance'; ?>
        <select id="service_type" name="service_type" required>
          <option value="Maintenance" <?php echo ($curType === 'Maintenance') ? 'selected' : ''; ?>>Maintenance</option>
          <option value="Repair"      <?php echo ($curType === 'Repair')      ? 'selected' : ''; ?>>Repair</option>
          <option value="Electrical"  <?php echo ($curType === 'Electrical')  ? 'selected' : ''; ?>>Electrical</option>
          <option value="Detailing"   <?php echo ($curType === 'Detailing')   ? 'selected' : ''; ?>>Detailing</option>
        </select>
      </div>

      <div class="form-group">
        <label for="request_date">Request Date</label>
        <input type="date" id="request_date" name="request_date" required
               value="<?php echo h($editReq['request_date'] ?? date('Y-m-d')); ?>">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="estimated_cost">Estimated Cost</label>
        <input type="number" step="0.01" min="0" id="estimated_cost" name="estimated_cost" required
               placeholder="0.00"
               value="<?php echo h($editReq['estimated_cost'] ?? ''); ?>">
      </div>

      <div class="form-group">
        <label for="discount_percent">Discount (%)</label>
        <input type="number" step="0.01" min="0" max="100" id="discount_percent" name="discount_percent"
               value="<?php echo h($editReq['discount_percent'] ?? '0'); ?>">
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Save</button>
      <?php if ($editReq): ?>
        <a href="service_requests.php" class="btn btn-cancel">Cancel</a>
      <?php endif; ?>
    </div>
  </form>
</section>

<section class="card table-card">
  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Customer</th>
          <th>Vehicle Model</th>
          <th>Issue</th>
          <th>Service Type</th>
          <th>Est. Cost</th>
          <th>Discount</th>
          <th>Net Cost</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($requests)): ?>
          <tr><td colspan="10" class="empty-row">No service requests found.</td></tr>
        <?php else: ?>
          <?php foreach ($requests as $r): ?>
            <tr>
              <td><?php echo (int)$r['id']; ?></td>
              <td><?php echo h($r['customer_name']); ?></td>
              <td><?php echo h($r['vehicle_model']); ?></td>
              <td><?php echo h($r['issue_description']); ?></td>
              <td><span class="badge badge-type"><?php echo h($r['service_type']); ?></span></td>
              <td><?php echo number_format((float)$r['estimated_cost'], 2); ?></td>
              <td><?php echo number_format((float)$r['discount_percent'], 0); ?>%</td>
              <td><?php echo number_format((float)$r['net_cost'], 2); ?></td>
              <td><?php echo h($r['request_date']); ?></td>
              <td class="action-cell">
                <a href="service_requests.php?edit=<?php echo (int)$r['id']; ?>" class="action-edit">Edit</a>
                <a href="service_requests.php?delete=<?php echo (int)$r['id']; ?>"
                   class="action-delete"
                   onclick="return confirm('Delete this service request?');">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<?php include "footer.php"; ?>

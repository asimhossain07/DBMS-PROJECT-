<?php
require_once "config.php";

$msg = $_GET["msg"] ?? "";
$err = "";

// Handle Delete
if (isset($_GET["delete"])) {
    $delId = (int)$_GET["delete"];
    if ($delId > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM Service_Orders WHERE id = ?");
            $stmt->execute([$delId]);
            header("Location: service_orders.php?msg=" . urlencode("Service order deleted successfully."));
            exit;
        } catch (PDOException $e) {
            $err = "Database error: " . $e->getMessage();
        }
    }
}

// Handle Add or Update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id               = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
    $customer_id      = (int)($_POST["customer_id"] ?? 0);
    $request_id       = (int)($_POST["request_id"] ?? 0);
    $technician_name  = trim($_POST["technician_name"] ?? "");
    $final_cost       = (float)($_POST["final_cost"] ?? -1);
    $discount_percent = (float)($_POST["discount_percent"] ?? 0);
    $status           = $_POST["status"] ?? "Pending";

    if (!in_array($status, ["Pending", "In Progress", "Completed"], true)) {
        $status = "Pending";
    }

    if ($customer_id <= 0 || $request_id <= 0 || $technician_name === "") {
        $err = "Customer, Service Request, and Technician Name are required.";
    } elseif ($final_cost < 0) {
        $err = "Final Cost cannot be negative.";
    } elseif ($discount_percent < 0 || $discount_percent > 100) {
        $err = "Discount (%) must be between 0 and 100.";
    } else {
        try {
            if ($id > 0) {
                $stmt = $pdo->prepare("
                    UPDATE Service_Orders
                    SET customer_id = ?, request_id = ?, technician_name = ?, final_cost = ?, discount_percent = ?, status = ?
                    WHERE id = ?
                ");
                $stmt->execute([$customer_id, $request_id, $technician_name, $final_cost, $discount_percent, $status, $id]);
                header("Location: service_orders.php?msg=" . urlencode("Service order updated successfully."));
                exit;
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO Service_Orders (customer_id, request_id, technician_name, final_cost, discount_percent, status)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$customer_id, $request_id, $technician_name, $final_cost, $discount_percent, $status]);
                header("Location: service_orders.php?msg=" . urlencode("Service order added successfully."));
                exit;
            }
        } catch (PDOException $e) {
            $err = "Database error: " . $e->getMessage();
        }
    }
}

// Load record if editing
$editOrder = null;
if (isset($_GET["edit"])) {
    $editId = (int)$_GET["edit"];
    if ($editId > 0) {
        $stmt = $pdo->prepare("SELECT * FROM Service_Orders WHERE id = ?");
        $stmt->execute([$editId]);
        $editOrder = $stmt->fetch() ?: null;
    }
}

$customers = $pdo->query("SELECT id, full_name FROM Customer ORDER BY full_name ASC")->fetchAll();
$requests  = $pdo->query("
    SELECT sr.id, sr.vehicle_model, sr.issue_description, c.full_name AS customer_name
    FROM Service_Requests sr
    JOIN Customer c ON sr.customer_id = c.id
    ORDER BY sr.id ASC
")->fetchAll();

$orders = $pdo->query("
    SELECT so.id, c.full_name AS customer_name,
           sr.vehicle_model, sr.issue_description,
           so.technician_name, so.final_cost, so.discount_percent,
           ROUND(so.final_cost * (1 - so.discount_percent / 100), 2) AS net_cost,
           so.status
    FROM Service_Orders so
    JOIN Customer c ON so.customer_id = c.id
    JOIN Service_Requests sr ON so.request_id = sr.id
    ORDER BY so.id ASC
")->fetchAll();

include "header.php";
?>

<?php if ($msg !== ""): ?>
  <div class="alert alert-success"><?php echo h($msg); ?></div>
<?php endif; ?>

<?php if ($err !== ""): ?>
  <div class="alert alert-error"><?php echo h($err); ?></div>
<?php endif; ?>

<h2 class="page-heading">Service Orders</h2>

<section class="card form-card">
  <h3><?php echo $editOrder ? "Edit service order" : "Add new service order"; ?></h3>
  <form method="POST" action="service_orders.php" class="app-form">
    <?php if ($editOrder): ?>
      <input type="hidden" name="id" value="<?php echo (int)$editOrder['id']; ?>">
    <?php endif; ?>

    <div class="form-row">
      <div class="form-group">
        <label for="customer_id">Customer</label>
        <select id="customer_id" name="customer_id" required>
          <option value="">-- Select Customer --</option>
          <?php foreach ($customers as $c): ?>
            <option value="<?php echo (int)$c['id']; ?>"
              <?php echo ((int)($editOrder['customer_id'] ?? 0) === (int)$c['id']) ? 'selected' : ''; ?>>
              <?php echo h($c['full_name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="request_id">Service Request</label>
        <select id="request_id" name="request_id" required>
          <option value="">-- Select Service Request --</option>
          <?php foreach ($requests as $r): ?>
            <option value="<?php echo (int)$r['id']; ?>"
              <?php echo ((int)($editOrder['request_id'] ?? 0) === (int)$r['id']) ? 'selected' : ''; ?>>
              #<?php echo (int)$r['id']; ?> — <?php echo h($r['vehicle_model']); ?> (<?php echo h($r['issue_description']); ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="technician_name">Technician Name</label>
        <input type="text" id="technician_name" name="technician_name" required
               placeholder="e.g. Kamal Hasan"
               value="<?php echo h($editOrder['technician_name'] ?? ''); ?>">
      </div>

      <div class="form-group">
        <label for="status">Status</label>
        <?php $curStatus = $editOrder['status'] ?? 'Pending'; ?>
        <select id="status" name="status" required>
          <option value="Pending"     <?php echo ($curStatus === 'Pending')     ? 'selected' : ''; ?>>Pending</option>
          <option value="In Progress" <?php echo ($curStatus === 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
          <option value="Completed"   <?php echo ($curStatus === 'Completed')   ? 'selected' : ''; ?>>Completed</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="final_cost">Final Cost</label>
        <input type="number" step="0.01" min="0" id="final_cost" name="final_cost" required
               placeholder="0.00"
               value="<?php echo h($editOrder['final_cost'] ?? ''); ?>">
      </div>

      <div class="form-group">
        <label for="discount_percent">Discount (%)</label>
        <input type="number" step="0.01" min="0" max="100" id="discount_percent" name="discount_percent"
               value="<?php echo h($editOrder['discount_percent'] ?? '0'); ?>">
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Save</button>
      <?php if ($editOrder): ?>
        <a href="service_orders.php" class="btn btn-cancel">Cancel</a>
      <?php endif; ?>
    </div>
  </form>
</section>

<section class="card table-card">
  <div class="table-responsive">
    <table class="data-table">
      <thead>
        <tr>
          <th>Order ID</th>
          <th>Customer</th>
          <th>Service Request</th>
          <th>Technician Name</th>
          <th>Final Cost</th>
          <th>Discount</th>
          <th>Net Cost</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($orders)): ?>
          <tr><td colspan="9" class="empty-row">No service orders found.</td></tr>
        <?php else: ?>
          <?php foreach ($orders as $o): ?>
            <?php
              $statusClass = 'status-pending';
              if ($o['status'] === 'Completed') $statusClass = 'status-completed';
              elseif ($o['status'] === 'In Progress') $statusClass = 'status-progress';
            ?>
            <tr>
              <td>#<?php echo (int)$o['id']; ?></td>
              <td><?php echo h($o['customer_name']); ?></td>
              <td><?php echo h($o['vehicle_model']); ?> — <?php echo h($o['issue_description']); ?></td>
              <td><?php echo h($o['technician_name']); ?></td>
              <td><?php echo number_format((float)$o['final_cost'], 2); ?></td>
              <td><?php echo number_format((float)$o['discount_percent'], 0); ?>%</td>
              <td><?php echo number_format((float)$o['net_cost'], 2); ?></td>
              <td><span class="badge <?php echo $statusClass; ?>"><?php echo h($o['status']); ?></span></td>
              <td class="action-cell">
                <a href="service_orders.php?edit=<?php echo (int)$o['id']; ?>" class="action-edit">Edit</a>
                <a href="service_orders.php?delete=<?php echo (int)$o['id']; ?>"
                   class="action-delete"
                   onclick="return confirm('Delete this service order?');">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<?php include "footer.php"; ?>

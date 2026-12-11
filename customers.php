<?php
require_once "config.php";

$msg = $_GET["msg"] ?? "";
$err = "";

// Handle Delete (cascades across Service_Orders and Service_Requests too)
if (isset($_GET["delete"])) {
    $delId = (int)$_GET["delete"];
    if ($delId > 0) {
        try {
            $pdo->beginTransaction();
            $pdo->prepare("DELETE FROM Service_Orders WHERE customer_id = ? OR request_id IN (SELECT id FROM Service_Requests WHERE customer_id = ?)")->execute([$delId, $delId]);
            $pdo->prepare("DELETE FROM Service_Requests WHERE customer_id = ?")->execute([$delId]);
            $pdo->prepare("DELETE FROM Customer WHERE id = ?")->execute([$delId]);
            $pdo->commit();
            header("Location: customers.php?msg=" . urlencode("Customer and all linked requests/orders deleted successfully."));
            exit;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $err = "Database error while deleting customer: " . $e->getMessage();
        }
    }
}

// Handle Add or Update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id         = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
    $full_name  = trim($_POST["full_name"] ?? "");
    $contact_no = trim($_POST["contact_no"] ?? "");
    $location   = trim($_POST["location"] ?? "");
    $dob        = trim($_POST["dob"] ?? "");
    $gender     = $_POST["gender"] ?? "Male";

    if (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $gender = "Male";
    }
    $dobVal = ($dob !== "") ? $dob : null;

    if ($full_name === "" || $contact_no === "") {
        $err = "Full Name and Contact No are required.";
    } else {
        try {
            if ($id > 0) {
                $stmt = $pdo->prepare("
                    UPDATE Customer
                    SET full_name = ?, contact_no = ?, location = ?, dob = ?, gender = ?
                    WHERE id = ?
                ");
                $stmt->execute([$full_name, $contact_no, $location, $dobVal, $gender, $id]);
                header("Location: customers.php?msg=" . urlencode("Customer updated successfully."));
                exit;
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO Customer (full_name, contact_no, location, dob, gender)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$full_name, $contact_no, $location, $dobVal, $gender]);
                header("Location: customers.php?msg=" . urlencode("Customer added successfully."));
                exit;
            }
        } catch (PDOException $e) {
            $err = "Database error: " . $e->getMessage();
        }
    }
}

// Load record if editing
$editCustomer = null;
if (isset($_GET["edit"])) {
    $editId = (int)$_GET["edit"];
    if ($editId > 0) {
        $stmt = $pdo->prepare("SELECT * FROM Customer WHERE id = ?");
        $stmt->execute([$editId]);
        $editCustomer = $stmt->fetch() ?: null;
    }
}

$customers = $pdo->query("SELECT * FROM Customer ORDER BY id ASC")->fetchAll();

include "header.php";
?>

<?php if ($msg !== ""): ?>
  <div class="alert alert-success"><?php echo h($msg); ?></div>
<?php endif; ?>

<?php if ($err !== ""): ?>
  <div class="alert alert-error"><?php echo h($err); ?></div>
<?php endif; ?>

<h2 class="page-heading">Customers</h2>

<section class="card form-card">
  <h3><?php echo $editCustomer ? "Edit customer" : "Add new customer"; ?></h3>
  <form method="POST" action="customers.php" class="app-form">
    <?php if ($editCustomer): ?>
      <input type="hidden" name="id" value="<?php echo (int)$editCustomer['id']; ?>">
    <?php endif; ?>

    <div class="form-group">
      <label for="full_name">Full Name</label>
      <input type="text" id="full_name" name="full_name" required
             placeholder="Enter customer full name"
             value="<?php echo h($editCustomer['full_name'] ?? ''); ?>">
    </div>

    <div class="form-group">
      <label for="contact_no">Contact No</label>
      <input type="text" id="contact_no" name="contact_no" required
             placeholder="e.g. 01711-000000"
             value="<?php echo h($editCustomer['contact_no'] ?? ''); ?>">
    </div>

    <div class="form-group">
      <label for="location">Location</label>
      <input type="text" id="location" name="location"
             placeholder="e.g. Tongi, Gazipur"
             value="<?php echo h($editCustomer['location'] ?? ''); ?>">
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="dob">Date of Birth</label>
        <input type="date" id="dob" name="dob"
               value="<?php echo h($editCustomer['dob'] ?? ''); ?>">
      </div>

      <div class="form-group">
        <label for="gender">Gender</label>
        <?php $curGender = $editCustomer['gender'] ?? 'Male'; ?>
        <select id="gender" name="gender">
          <option value="Male"   <?php echo ($curGender === 'Male')   ? 'selected' : ''; ?>>Male</option>
          <option value="Female" <?php echo ($curGender === 'Female') ? 'selected' : ''; ?>>Female</option>
          <option value="Other"  <?php echo ($curGender === 'Other')  ? 'selected' : ''; ?>>Other</option>
        </select>
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Save</button>
      <?php if ($editCustomer): ?>
        <a href="customers.php" class="btn btn-cancel">Cancel</a>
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
          <th>Full Name</th>
          <th>Contact No</th>
          <th>Location</th>
          <th>Date of Birth</th>
          <th>Gender</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($customers)): ?>
          <tr><td colspan="7" class="empty-row">No customer records found.</td></tr>
        <?php else: ?>
          <?php foreach ($customers as $c): ?>
            <tr>
              <td><?php echo (int)$c['id']; ?></td>
              <td><?php echo h($c['full_name']); ?></td>
              <td><?php echo h($c['contact_no']); ?></td>
              <td><?php echo h($c['location']); ?></td>
              <td><?php echo h($c['dob']); ?></td>
              <td><?php echo h($c['gender']); ?></td>
              <td class="action-cell">
                <a href="customers.php?edit=<?php echo (int)$c['id']; ?>" class="action-edit">Edit</a>
                <a href="customers.php?delete=<?php echo (int)$c['id']; ?>"
                   class="action-delete"
                   onclick="return confirm('Delete this customer and all linked service requests & orders?');">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<?php include "footer.php"; ?>

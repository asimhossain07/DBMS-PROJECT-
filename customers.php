<?php
require "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    try {
        $stmt = $pdo->prepare("INSERT INTO Customer (full_name, contact_no, location, dob, gender) VALUES (:full_name, :contact_no, :location, :dob, :gender)");
        $stmt->execute([
            ':full_name'  => post('full_name'),
            ':contact_no' => post('contact_no'),
            ':location'   => post('location'),
            ':dob'        => post('dob'),
            ':gender'     => post('gender'),
        ]);
        go("customers.php", "Customer added successfully.");
    } catch (PDOException $e) {
        go("customers.php", "Could not add customer: " . $e->getMessage(), "error");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    try {
        $stmt = $pdo->prepare("DELETE FROM Customer WHERE id = :id");
        $stmt->execute([':id' => $_POST['id']]);
        go("customers.php", "Customer deleted.");
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') {
            go("customers.php", "Cannot delete: this customer is linked to Service Requests or Service Orders.", "error");
        }
        go("customers.php", "Delete failed.", "error");
    }
}

$customers = $pdo->query("SELECT * FROM Customer ORDER BY id")->fetchAll();

$pageTitle = "Customer - Garage Service Management";
$active    = "customer";
require "header.php";
?>

<section>
  <h2>Customer</h2>

  <details class="add-box" open>
    <summary>+ Add Customer</summary>
    <form method="post" class="form-grid">
      <input type="hidden" name="action" value="add">
      <label>Full Name <input type="text" name="full_name" placeholder="Rahim Ahmed" required></label>
      <label>Contact No <input type="text" name="contact_no" placeholder="01712345678" required></label>
      <label>Location <input type="text" name="location" placeholder="Mirpur / Uttara / Tongi" required></label>
      <label>Date of Birth <input type="date" name="dob" value="2000-01-15" required></label>
      <label>Gender
        <select name="gender" required>
          <?php foreach ($GENDERS as $g): ?>
            <option><?= e($g) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <button class="btn-save" type="submit">Save Customer</button>
    </form>
  </details>

  <div class="table-box">
    <table>
      <tr><th>ID</th><th>Full Name</th><th>Contact No</th><th>Location</th><th>DOB</th><th>Gender</th><th></th></tr>
      <?php foreach ($customers as $c): ?>
        <tr>
          <td><?= e($c['id']) ?></td>
          <td><strong><?= e($c['full_name']) ?></strong></td>
          <td><?= e($c['contact_no']) ?></td>
          <td><?= e($c['location']) ?></td>
          <td><?= e($c['dob']) ?></td>
          <td><span class="badge"><?= e($c['gender']) ?></span></td>
          <td>
            <form method="post" onsubmit="return confirm('Delete this customer?');">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= e($c['id']) ?>">
              <button class="btn-del" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <div class="workflow-note">
    <strong>Workflow Steps:</strong>
    <ol>
      <li>Add customer details in <b>Customer</b>.</li>
      <li>Log vehicle problem in <b>Service Requests</b>.</li>
      <li>Assign technician, cost, and status in <b>Service Orders</b>.</li>
    </ol>
  </div>
</section>

<?php require "footer.php"; ?>

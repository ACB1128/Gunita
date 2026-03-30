<?php
session_start();
include "connection.php";
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: Login.php");
    exit;
}

$adminEmail = $_SESSION['email'];
if ($conn->connect_error) {
    die("<p class='text-danger text-center mt-3'>Database connection failed: " . $conn->connect_error . "</p>");
}

$error_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    try {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $stmt->close();
        header("Location: " . $_SERVER['PHP_SELF'] . "?deleted=1");
        exit();
    } catch (mysqli_sql_exception $e) {
        if (strpos($e->getMessage(), 'a foreign key constraint fails') !== false) {
            $error_message = "Unable to delete user because they have existing orders in the system.";
        } else {
            $error_message = "Database error: " . $e->getMessage();
        }
        header("Location: " . $_SERVER['PHP_SELF'] . "?error=" . urlencode($error_message));
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_user'])) {
    $id = intval($_POST['edit_id']);
    $first_name = trim($_POST['edit_first_name']);
    $last_name = trim($_POST['edit_last_name']);
    $email = trim($_POST['edit_email']);
    $contact_number = trim($_POST['edit_contact_number']);
    $shipping_address = trim($_POST['edit_shipping_address']);
    $role = trim($_POST['edit_role']);
    $is_verified = isset($_POST['edit_is_verified']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE users SET first_name=?, last_name=?, email=?, contact_number=?, shipping_address=?, role=?, is_verified=? WHERE id=?");
    $stmt->bind_param("ssssssii", $first_name, $last_name, $email, $contact_number, $shipping_address, $role, $is_verified, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF'] . "?updated=1");
    exit();
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_role = isset($_GET['role']) ? trim($_GET['role']) : '';
$where = "WHERE 1=1";
if ($search != '') $where .= " AND (first_name LIKE '%$search%' OR last_name LIKE '%$search%' OR email LIKE '%$search%' OR username LIKE '%$search%')";
if ($filter_role != '') $where .= " AND role = '$filter_role'";
$query = "SELECT * FROM users $where ORDER BY created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Management — Gunita</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="main_css/User_manage.css">
</head>

<body>
<div class="burger-container">
  <h5 class="burger-title"><i class="fa-solid fa-users"></i> Users</h5>
  <button class="burger-menu"><i class="fas fa-bars"></i></button>
</div>

<div class="sidebar">
  <a href="#" class="sidebar-logo"><img src="image/gunitalogo.png" alt="Gunita Logo"></a>
  <ul class="sidebar-links">
    <li><a href="Dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
    <li><a href="Product_Manage.php"><i class="fa-solid fa-boxes-stacked"></i> Product Management</a></li>
    <li><a href="Order_Manage.php"><i class="fa-solid fa-receipt"></i> Orders</a></li>
    <li><a href="admin_inventory.php"><i class="fa-solid fa-warehouse"></i> Inventory</a></li>
    <li><a href="User_Manage.php" class="active"><i class="fa-solid fa-users"></i> Users</a></li>
    <li><a href="Analytics.php"><i class="fa-solid fa-chart-line"></i> Analytics</a></li>
    <li><a href="Audit.php"><i class="fa-solid fa-clipboard-list"></i> Audit</a></li>
  </ul>
  <div class="admin-info">
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
  </div>
</div>

<div class="overlay"></div>

<div class="main-content">
  <h3>User Management</h3>

  <div class="card mb-4">
    <form class="form-inline mb-3">
      <input type="text" name="search" class="form-control mr-2 mb-2" placeholder="Search user name or email..." value="<?= htmlspecialchars($search) ?>">
      <select name="role" class="form-control mr-2 mb-2">
        <option value="">All Roles</option>
        <option value="admin" <?= $filter_role=='admin'?'selected':'' ?>>Admin</option>
        <option value="user" <?= $filter_role=='user'?'selected':'' ?>>User</option>
      </select>
      <button class="btn btn-warning mb-2"><i class="ri-search-line"></i></button>
    </form>

    <div class="table-responsive">
      <table class="table table-bordered text-center">
        <thead>
          <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Contact</th><th>Role</th><th>Verified</th><th>Created</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['first_name'].' '.$row['last_name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['contact_number'] ?? '-') ?></td>
            <td><span class="badge badge-<?= $row['role']=='admin'?'success':'secondary' ?>"><?= ucfirst($row['role']) ?></span></td>
            <td><?= $row['is_verified'] ? '<span class="text-success">Yes</span>' : '<span class="text-danger">No</span>' ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
            <td>
              <button class="btn btn-sm btn-primary editBtn" 
                data-id="<?= $row['id'] ?>"
                data-fn="<?= htmlspecialchars($row['first_name']) ?>"
                data-ln="<?= htmlspecialchars($row['last_name']) ?>"
                data-email="<?= htmlspecialchars($row['email']) ?>"
                data-contact="<?= htmlspecialchars($row['contact_number']) ?>"
                data-address="<?= htmlspecialchars($row['shipping_address']) ?>"
                data-role="<?= htmlspecialchars($row['role']) ?>"
                data-verified="<?= $row['is_verified'] ?>"><i class="ri-edit-line"></i></button>
              <form method="POST" class="d-inline" onsubmit="return confirm('Delete this user?');">
                <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                <button type="submit" class="btn btn-sm btn-danger"><i class="ri-delete-bin-line"></i></button>
              </form>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="8" class="text-muted">No users found.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header" style="background:#012169;color:#f0ba22;">
          <h5 class="modal-title">Edit User</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="edit_id" id="edit_id">
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>First Name</label>
              <input type="text" name="edit_first_name" id="edit_first_name" class="form-control" required>
            </div>
            <div class="form-group col-md-6">
              <label>Last Name</label>
              <input type="text" name="edit_last_name" id="edit_last_name" class="form-control" required>
            </div>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="edit_email" id="edit_email" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Contact Number</label>
            <input type="text" name="edit_contact_number" id="edit_contact_number" class="form-control">
          </div>
          <div class="form-group">
            <label>Shipping Address</label>
            <input type="text" name="edit_shipping_address" id="edit_shipping_address" class="form-control">
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Role</label>
              <select name="edit_role" id="edit_role" class="form-control">
                <option value="admin">Admin</option>
                <option value="user">User</option>
              </select>
            </div>
            <div class="form-group col-md-6">
              <label><input type="checkbox" name="edit_is_verified" id="edit_is_verified"> Verified</label>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update_user" class="btn btn-success">Save Changes</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).on("click", ".editBtn", function() {
  $("#edit_id").val($(this).data("id"));
  $("#edit_first_name").val($(this).data("fn"));
  $("#edit_last_name").val($(this).data("ln"));
  $("#edit_email").val($(this).data("email"));
  $("#edit_contact_number").val($(this).data("contact"));
  $("#edit_shipping_address").val($(this).data("address"));
  $("#edit_role").val($(this).data("role"));
  $("#edit_is_verified").prop("checked", $(this).data("verified") == 1);
  $("#editUserModal").modal("show");
});

const burger = document.querySelector('.burger-menu');
const sidebar = document.querySelector('.sidebar');
const overlay = document.querySelector('.overlay');
burger.addEventListener('click', () => {
  sidebar.classList.toggle('active');
  overlay.classList.toggle('active');
  document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : 'auto';
});
overlay.addEventListener('click', () => {
  sidebar.classList.remove('active');
  overlay.classList.remove('active');
  document.body.style.overflow = 'auto';
});
</script>
</body>
</html>

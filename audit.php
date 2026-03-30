<?php
session_start();
include "connection.php";
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: Login.php");
    exit;
}

$adminEmail = $_SESSION['email'];



$error_message = "";
$audit_result = $conn->query("SELECT * FROM audit_log ORDER BY date_time DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Audit Management</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="main_css/prod_manage.css">
</head>

<body>
<div class="burger-container">
  <h5 class="burger-title"><i class="fa-solid fa-clipboard-list"></i> Audit Logs</h5>
  <button class="burger-menu"><i class="fas fa-bars"></i></button>
</div>

<div class="sidebar">
  <a href="#" class="sidebar-logo">
    <img src="image/gunitalogo.png" alt="logo">
  </a>
  <ul class="sidebar-links">
    <li><a href="Dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
    <li><a href="Product_Manage.php"><i class="fa-solid fa-boxes-stacked"></i> Product Management</a></li>
    <li><a href="Order_Manage.php"><i class="fa-solid fa-receipt"></i> Order Management</a></li>
    <li><a href="admin_inventory.php"><i class="fa-solid fa-warehouse"></i> Inventory</a></li>
    <li><a href="User_Manage.php"><i class="fa-solid fa-users"></i> Users</a></li>
    <li><a href="Analytics.php"><i class="fa-solid fa-chart-line"></i> Sales & Analytics</a></li>
    <li><a href="Audit.php" class="active"><i class="fa-solid fa-clipboard-list"></i> Audit</a></li>
  </ul>
  <div class="admin-info">
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
  </div>
</div>

<div class="overlay"></div>

<div class="main-content">
  <h3 class="mb-5 font-weight-bold" style="color:#012169;">Audit Management</h3>

  <div class="card p-4 mb-4">
    <h5 class="font-weight-bold mb-4" style="color:#012169;">System Audit Logs</h5>
    
    <?php if ($audit_result && $audit_result->num_rows > 0): ?>
      <div class="table-responsive">
        <table class="table table-bordered text-center">
          <thead>
            <tr>
              <th>ID</th>
              <th>User Email</th>
              <th>Action</th>
              <th>Details</th>
              <th>Date / Time</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $audit_result->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['user_email']); ?></td>
                <td><span class="badge badge-warning"><?= htmlspecialchars($row['action']); ?></span></td>
                <td><?= htmlspecialchars($row['details']); ?></td>
                <td><?= date("F j, Y g:i A", strtotime($row['date_time'])); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-center text-muted">No audit records found.</p>
    <?php endif; ?>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
const burger = document.querySelector('.burger-menu');
const sidebar = document.querySelector('.sidebar');
const overlay = document.querySelector('.overlay');
const links = document.querySelectorAll('.sidebar-links a');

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

links.forEach(link => link.addEventListener('click', () => {
  if (window.innerWidth < 992) {
    sidebar.classList.remove('active');
    overlay.classList.remove('active');
    document.body.style.overflow = 'auto';
  }
}));
</script>
</body>
</html>

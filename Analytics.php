<?php
session_start();
include "connection.php";
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: Login.php");
    exit;
}

$adminEmail = $_SESSION['email'];

$totalSales = $conn->query("SELECT IFNULL(SUM(total_amount),0) AS total FROM orders WHERE status IN ('Paid','Completed')")->fetch_assoc()['total'];
$totalOrders = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE status IN ('Paid','Completed')")->fetch_assoc()['total'];
$totalReturns = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE status='Returned'")->fetch_assoc()['total'];
$avgOrderValue = ($totalOrders > 0) ? $totalSales / $totalOrders : 0;
$sqlProfit = "
    SELECT IFNULL(SUM(oi.subtotal - (p.cost_price * oi.quantity)),0) AS net_profit
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status IN ('Paid','Completed')
";
$netProfit = $conn->query($sqlProfit)->fetch_assoc()['net_profit'];
$grossIncome = $totalSales;
$categoryLabels = [];
$categorySales = [];
$resCat = $conn->query("
    SELECT p.Category AS category, SUM(oi.subtotal) AS total_sales
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status IN ('Paid','Completed')
    GROUP BY p.Category
");
while ($r = $resCat->fetch_assoc()) {
    $categoryLabels[] = $r['category'];
    $categorySales[] = $r['total_sales'];
}
$months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
$monthlyRevenue = array_fill(0, 12, 0);
$resMonth = $conn->query("
    SELECT MONTH(date_created) AS m, SUM(total_amount) AS revenue
    FROM orders
    WHERE status IN ('Paid','Completed')
    GROUP BY MONTH(date_created)
");
while ($row = $resMonth->fetch_assoc()) {
    $monthlyRevenue[$row['m'] - 1] = $row['revenue'];
}
$customers = $conn->query("SELECT id FROM users WHERE role='user'");
$totalCustomers = $customers->num_rows;
$repeatBuyers = $conn->query("
    SELECT COUNT(DISTINCT user_id) AS repeaters
    FROM orders
    WHERE user_id IS NOT NULL
    GROUP BY user_id
    HAVING COUNT(id) > 1
");
$repeatCount = $repeatBuyers->num_rows;
$newCustomers = $totalCustomers - $repeatCount;
$topCustomers = $conn->query("
    SELECT u.first_name, u.last_name, COUNT(o.id) AS orders, SUM(o.total_amount) AS total_spent
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.status IN ('Paid','Completed')
    GROUP BY o.user_id
    ORDER BY total_spent DESC
    LIMIT 5
");
$fastProducts = $conn->query("
    SELECT p.productname, SUM(oi.quantity) AS sold_qty
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status IN ('Paid','Completed')
    GROUP BY p.id
    ORDER BY sold_qty DESC
    LIMIT 3
");

$slowProducts = $conn->query("
    SELECT p.productname, SUM(oi.quantity) AS sold_qty
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status IN ('Paid','Completed')
    GROUP BY p.id
    ORDER BY sold_qty ASC
    LIMIT 3
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sales & Analytics — Gunita</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="main_css/Analytics.css">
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
    <li><a href="Analytics.php" class="active"><i class="fa-solid fa-chart-line"></i> Sales & Analytics</a></li>
    <li><a href="Audit.php" ><i class="fa-solid fa-clipboard-list"></i> Audit</a></li>
  </ul>
  <div class="admin-info">
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
  </div>
</div>

<div class="overlay"></div>

<div class="main-content">
  <h3 class="mb-4 font-weight-bold" style="color:#012169;">Sales & Analytics</h3>
  <div class="row mb-4">
    <div class="col-md-3 mb-3">
      <div class="card text-center">
        <i class="fa-solid fa-bag-shopping fa-2x text-success mb-2"></i>
        <h6>Total Sales</h6>
        <h4>₱<?= number_format($totalSales,2) ?></h4>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card text-center">
        <i class="fa-solid fa-coins fa-2x text-warning mb-2"></i>
        <h6>Gross Income</h6>
        <h4>₱<?= number_format($grossIncome,2) ?></h4>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card text-center">
        <i class="fa-solid fa-chart-line fa-2x text-primary mb-2"></i>
        <h6>Net Profit</h6>
        <h4>₱<?= number_format($netProfit,2) ?></h4>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card text-center">
        <i class="fa-solid fa-file-invoice fa-2x text-secondary mb-2"></i>
        <h6>Orders</h6>
        <h4><?= $totalOrders ?></h4>
      </div>
    </div>
  </div>
  <div class="row mb-4">
    <div class="col-lg-6 mb-3">
      <div class="card">
        <h5 class="section-title">Monthly Revenue</h5>
        <div class="chart-container"><canvas id="revenueTrend"></canvas></div>
      </div>
    </div>
    <div class="col-lg-6 mb-3">
      <div class="card">
        <h5 class="section-title">Sales by Category</h5>
        <div class="chart-container"><canvas id="categorySales"></canvas></div>
      </div>
    </div>
  </div>
  <div class="row mb-4">
    <div class="col-lg-6 mb-3">
      <div class="card">
        <h5 class="section-title">Customer Insights</h5>
        <p>Total Customers: <strong><?= $totalCustomers ?></strong></p>
        <p>New Customers: <strong><?= $newCustomers ?></strong></p>
        <p>Returning Customers: <strong><?= $repeatCount ?></strong></p>
      </div>
    </div>
    <div class="col-lg-6 mb-3">
      <div class="card">
        <h5 class="section-title">Top Customers</h5>
        <table class="table table-sm table-bordered text-center">
          <thead class="thead-light">
            <tr><th>Name</th><th>Orders</th><th>Spent (₱)</th></tr>
          </thead>
          <tbody>
            <?php while($c = $topCustomers->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($c['first_name'].' '.$c['last_name']) ?></td>
              <td><?= $c['orders'] ?></td>
              <td><?= number_format($c['total_spent'],2) ?></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-lg-6 mb-3">
      <div class="card">
        <h5 class="section-title">Fast-Moving Products</h5>
        <ul>
          <?php while($f = $fastProducts->fetch_assoc()): ?>
          <li><strong><?= htmlspecialchars($f['productname']) ?></strong> — <?= $f['sold_qty'] ?> sold</li>
          <?php endwhile; ?>
        </ul>
      </div>
    </div>
    <div class="col-lg-6 mb-3">
      <div class="card">
        <h5 class="section-title">Slow-Moving Products</h5>
        <ul>
          <?php while($s = $slowProducts->fetch_assoc()): ?>
          <li><strong><?= htmlspecialchars($s['productname']) ?></strong> — <?= $s['sold_qty'] ?> sold</li>
          <?php endwhile; ?>
        </ul>
      </div>
    </div>
  </div>
</div>
<script>
const months = <?= json_encode($months) ?>;
const revenueData = <?= json_encode($monthlyRevenue) ?>;
new Chart(document.getElementById('revenueTrend'), {
  type: 'bar',
  data: { labels: months, datasets: [{ label: 'Revenue (₱)', data: revenueData, backgroundColor: '#012169' }] },
  options: { responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{ y:{ beginAtZero:true } } }
});
new Chart(document.getElementById('categorySales'), {
  type: 'doughnut',
  data: { labels: <?= json_encode($categoryLabels) ?>, datasets:[{ data: <?= json_encode($categorySales) ?>, backgroundColor: ['#001946','#F0BA22','#2563eb','#10b981','#f97316','#6b7280'] }] },
  options: { cutout:'60%', plugins:{ legend:{ position:'bottom' } } }
});
</script>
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

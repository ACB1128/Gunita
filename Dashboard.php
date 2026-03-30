<?php
session_start();
include "connection.php";
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: Login.php");
    exit;
}

$adminEmail = $_SESSION['email'];

$totalSales = $conn->query("SELECT IFNULL(SUM(total_amount), 0) AS total FROM orders WHERE status IN ('Paid', 'Completed')")->fetch_assoc()['total'];
$totalIncome = $totalSales;
$totalOrdersPaid = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE status IN ('Paid', 'Completed')")->fetch_assoc()['total'];
$totalReturns = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE status = 'Returned'")->fetch_assoc()['total'];
$categoryLabels = [];
$categoryValues = [];

$sqlCategory = "
    SELECT p.Category AS category, SUM(oi.subtotal) AS total_sales
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status IN ('Paid', 'Completed')
    GROUP BY p.Category
";
$resultCategory = $conn->query($sqlCategory);
while ($row = $resultCategory->fetch_assoc()) {
    $categoryLabels[] = $row['category'];
    $categoryValues[] = $row['total_sales'];
}
$months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
$monthlyRevenue = array_fill(0, 12, 0);
$monthlyOrders = array_fill(0, 12, 0);

$sqlMonthly = "
    SELECT MONTH(date_created) AS month, SUM(total_amount) AS total_revenue, COUNT(id) AS total_orders
    FROM orders
    WHERE status IN ('Paid', 'Completed')
    GROUP BY MONTH(date_created)
";
$resultMonthly = $conn->query($sqlMonthly);
while ($row = $resultMonthly->fetch_assoc()) {
    $index = $row['month'] - 1;
    $monthlyRevenue[$index] = $row['total_revenue'];
    $monthlyOrders[$index] = $row['total_orders'];
}
$sqlRecent = "
    SELECT o.id AS order_id, p.productname, p.Category, oi.quantity, oi.subtotal, o.status
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    ORDER BY o.date_created DESC
    LIMIT 5
";
$recentOrders = $conn->query($sqlRecent);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="main_css/dashboard.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
  <div class="burger-container">
    <h5 class="burger-title"><i class="fa-solid fa-gauge-high"></i> Admin Dashboard</h5>
    <button class="burger-menu"><i class="fas fa-bars"></i></button>
  </div>

  <div class="sidebar">
    <a href="#" class="sidebar-logo">
      <img src="image/gunitalogo.png" alt="logo">
    </a>
    <ul class="sidebar-links">
      <li><a href="Dashboard.php" class="active"><i class="fa-solid fa-house"></i> Dashboard</a></li>
      <li><a href="Product_Manage.php"><i class="fa-solid fa-boxes-stacked"></i> Product Management</a></li>
      <li><a href="Order_Manage.php"><i class="fa-solid fa-receipt"></i> Order Management</a></li>
      <li><a href="admin_inventory.php"><i class="fa-solid fa-warehouse"></i> Inventory</a></li>
      <li><a href="User_Manage.php"><i class="fa-solid fa-users"></i> Users</a></li>
      <li><a href="Analytics.php"><i class="fa-solid fa-chart-line"></i> Sales & Analytics</a></li>
      <li><a href="audit.php"><i class="fa-solid fa-clipboard-list"></i> Audit</a></li>
    </ul>
    <div class="admin-info">
      <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
  </div>

  <div class="overlay"></div>

<div class="main-content">
  <h3 class="mb-4 font-weight-bold" style="color: #012169;">Admin Dashboard</h3>
  <div class="row">
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
      <div class="summary-card p-4 d-flex flex-column align-items-start">
        <div class="d-flex align-items-center mb-2">
          <div class="summary-icon bg-success text-white mr-3"><i class="fa-solid fa-bag-shopping"></i></div>
          <div>
            <h6>Total Sales</h6>
            <h3>₱<?= number_format($totalSales, 2) ?></h3>
          </div>
        </div>
        <div class="w-100 mt-auto">
          <canvas id="chartSales"></canvas>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
      <div class="summary-card p-4 d-flex flex-column align-items-start">
        <div class="d-flex align-items-center mb-2">
          <div class="summary-icon bg-warning text-white mr-3"><i class="fa-solid fa-dollar-sign"></i></div>
          <div>
            <h6>Total Income</h6>
            <h3>₱<?= number_format($totalIncome, 2) ?></h3>
          </div>
        </div>
        <div class="w-100 mt-auto">
          <canvas id="chartIncome"></canvas>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
      <div class="summary-card p-4 d-flex flex-column align-items-start">
        <div class="d-flex align-items-center mb-2">
          <div class="summary-icon bg-secondary text-white mr-3"><i class="fa-solid fa-file-invoice"></i></div>
          <div>
            <h6>Orders Paid</h6>
            <h3><?= $totalOrdersPaid ?></h3>
          </div>
        </div>
        <div class="w-100 mt-auto">
          <canvas id="chartOrders"></canvas>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
      <div class="summary-card p-4 d-flex flex-column align-items-start">
        <div class="d-flex align-items-center mb-2">
          <div class="summary-icon bg-primary text-white mr-3"><i class="fa-solid fa-user-group"></i></div>
          <div>
            <h6>Total Return</h6>
            <h3><?= $totalReturns ?></h3>
          </div>
        </div>
        <div class="w-100 mt-auto">
          <canvas id="chartVisitors"></canvas>
        </div>
      </div>
    </div>
  </div>
<div class="row mt-4">
  <div class="col-lg-6 col-md-12 mb-4">
    <div class="section-card chart-card">
      <h5 class="mb-3" style="color:#012169;font-weight:bold;">Sales by Category</h5>
      <div class="chart-container">
        <canvas id="categoryChart"></canvas>
      </div>
    </div>
  </div>

  <div class="col-lg-6 col-md-12 mb-4">
    <div class="section-card chart-card">
      <h5 class="mb-3" style="color:#012169;font-weight:bold;">Earnings Revenue</h5>
      <div class="chart-container">
        <canvas id="revenueChart"></canvas>
      </div>
    </div>
  </div>
</div>


    <div class="section-card mt-4">
      <h5 style="color:#012169;font-weight:bold;">Recent Orders</h5>
      <div class="table-responsive">
        <table class="table table-hover text-center">
          <thead>
            <tr>
              <th>ID</th>
              <th>Product</th>
              <th>Category</th>
              <th>Quantity</th>
              <th>Subtotal</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($recentOrders->num_rows > 0): ?>
              <?php while ($row = $recentOrders->fetch_assoc()): ?>
                <?php
                $statusClass = '';
                switch (strtolower($row['status'])) {
                    case 'paid':
                    case 'completed':
                        $statusClass = 'badge-success';
                        break;
                    case 'pending':
                    case 'processing':
                        $statusClass = 'badge-warning';
                        break;
                    case 'returned':
                    case 'cancelled':
                        $statusClass = 'badge-secondary';
                        break;
                    default:
                        $statusClass = 'badge-info';
                        break;
                }
                ?>
                <tr>
                  <td><?= $row['order_id'] ?></td>
                  <td><?= htmlspecialchars($row['productname']) ?></td>
                  <td><?= htmlspecialchars($row['Category']) ?></td>
                  <td><?= $row['quantity'] ?></td>
                  <td>₱<?= number_format($row['subtotal'], 2) ?></td>
                  <td><span class="badge <?= $statusClass ?>"><?= ucfirst($row['status']) ?></span></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="6">No recent orders found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

<script>
const miniChart = (id, color, data) => {
  new Chart(document.getElementById(id), {
    type: 'line',
    data: {labels:['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
      datasets:[{data:data,borderColor:color,backgroundColor:color+'33',borderWidth:2,fill:true,tension:0.4}]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{x:{display:false},y:{display:false}}}
  });
};

miniChart('chartSales','#22c55e',[10,20,30,40,50,60,70,80,90,100,110,120]);
miniChart('chartIncome','#f97316',[5,10,20,25,40,60,70,80,100,110,115,120]);
miniChart('chartOrders','#94a3b8',[3,6,9,12,15,18,21,24,27,30,33,36]);
miniChart('chartVisitors','#2563eb',[8,16,24,32,40,48,56,64,72,80,88,96]);

new Chart(document.getElementById('categoryChart'), {
  type: 'doughnut',
  data: {
    labels: <?= json_encode($categoryLabels) ?>,
    datasets: [{
      data: <?= json_encode($categoryValues) ?>,
      backgroundColor: ['#001946','#F0BA22','#2563eb','#f97316','#10b981'],
      borderColor: '#fff',
      borderWidth: 2
    }]
  },
  options: {cutout:'60%',plugins:{legend:{position:'bottom'}}}
});

new Chart(document.getElementById('revenueChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($months) ?>,
    datasets: [
      {label:'Revenue',data:<?= json_encode($monthlyRevenue) ?>,backgroundColor:'#001946'},
      {label:'Orders',data:<?= json_encode($monthlyOrders) ?>,backgroundColor:'#F0BA22'}
    ]
  },
  options: {
    maintainAspectRatio:false,
    plugins:{legend:{position:'bottom'}}
  }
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

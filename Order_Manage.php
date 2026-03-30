<?php
session_start();
include "connection.php";
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: Login.php");
    exit;
}

$adminEmail = $_SESSION['email'];

$whereClause = "WHERE 1";

if (isset($_GET['status']) && $_GET['status'] != "All") {
    $status = $conn->real_escape_string($_GET['status']);
    $whereClause .= " AND o.status = '$status'";
} else {
    $whereClause .= " AND o.status != 'Cancelled'";
}

$sqlOrders = "
    SELECT 
        o.id AS order_id,
        CONCAT(u.first_name, ' ', u.last_name) AS customer_name,
        u.email,
        o.total_amount,
        o.status,
        o.delivery_status,
        o.payment_method,
        o.date_created
    FROM orders o
    JOIN users u ON o.user_id = u.id
    $whereClause
    ORDER BY o.date_created DESC
";


$orders = $conn->query($sqlOrders);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Management</title>

 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="main_css/dashboard.css">

  <style>
  body {
    background-color: #f7f8fa;
    font-family: 'Lato', sans-serif;
  }
  .status-badge {
    border-radius: 8px;
    color: #fff;
    font-weight: 600;
    font-size: 0.8rem;
    padding: 6px 10px;
    display: inline-block;
  }
  .status-paid { background-color: #22c55e; }
  .status-pending { background-color: #f97316; }
  .status-returned { background-color: #6b7280; }
  .status-cancelled { background-color: #ef4444; }
  .status-processing { background-color: #2563eb; }
  .action-buttons button {
    border: none;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 0.85rem;
    cursor: pointer;
    color: #fff;
    transition: 0.2s ease-in-out;
    margin: 2px;
  }
  .btn-view { background-color: #012169; }
  .btn-edit { background-color: #fbbf24; color: #012169; }
  .btn-delete { background-color: #dc2626; }
  .btn-view:hover { background-color: #001a57; }
  .btn-edit:hover { background-color: #eab308; }
  .btn-delete:hover { background-color: #b91c1c; }
  .modal-content {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
  }
  .modal-header {
    background-color: #012169;
    color: white;
    border-top-left-radius: 15px;
    border-top-right-radius: 15px;
    border-bottom: 3px solid #f0ba22;
  }
  .modal-title {
    font-weight: 700;
    letter-spacing: 0.5px;
  }
  .modal-body {
    background-color: #fff;
    padding: 25px;
    color: #333;
  }
  .modal-body p {
    font-size: 0.95rem;
    margin-bottom: 10px;
  }
  .modal-footer {
    background-color: #f9fafb;
    border-top: 1px solid #e5e7eb;
    border-bottom-left-radius: 15px;
    border-bottom-right-radius: 15px;
  }
  .btn-primary {
    background-color: #012169;
    border: none;
  }
  .btn-primary:hover {
    background-color: #001a57;
  }
  .btn-secondary {
    background-color: #6b7280;
    border: none;
  }
  .table-responsive {
    overflow-x: auto;
  }

  th, td {
    vertical-align: middle !important;
    white-space: nowrap;
  }
  .form-inline label {
    font-size: 0.9rem;
  }
  .form-inline select {
    font-size: 0.9rem;
  }
  @media (max-width: 992px) {
    .burger-container {
      display: flex;
    }
    .sidebar {
      top: 60px;
      height: calc(100vh - 60px);
      left: -260px;
      transition: all 0.3s ease;
    }
    .sidebar.active {
      left: 0;
    }
    .main-content {
      margin-left: 0;
      padding-top: 90px;
      padding-left: 15px;
      padding-right: 15px;
    }
    table th, table td {
      font-size: 0.8rem;
      padding: 8px;
    }
    .action-buttons button {
      font-size: 0.75rem;
      padding: 5px 8px;
    }
  }

  @media (max-width: 768px) {
    .section-card {
      padding: 15px;
    }
    .form-inline {
      flex-direction: column;
      align-items: flex-start;
    }
    .form-inline select,
    .form-inline button {
      width: 100%;
      margin-top: 5px;
    }
    .modal-dialog {
      margin: 10px;
    }
    .modal-body p {
      font-size: 0.9rem;
    }
    .burger-title {
      font-size: 1rem;
    }
  }

  @media (max-width: 576px) {
    .table thead {
      display: none;
    }
    .table tbody, .table tr, .table td {
      display: block;
      width: 100%;
    }
    .table tr {
      margin-bottom: 15px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      padding: 10px;
    }
    .table td {
      text-align: right;
      position: relative;
      padding-left: 50%;
      font-size: 0.9rem;
      border: none !important;
    }
    .table td::before {
      content: attr(data-label);
      position: absolute;
      left: 10px;
      width: 45%;
      font-weight: 600;
      text-align: left;
      color: #012169;
    }
    .action-buttons {
      text-align: center;
    }
  }
</style>
</head>

<body>
  <div class="burger-container">
    <h5 class="burger-title"><i class="fa-solid fa-receipt"></i> Order Management</h5>
    <button class="burger-menu"><i class="fas fa-bars"></i></button>
  </div>
  <div class="sidebar">
    <a href="#" class="sidebar-logo">
      <img src="image/gunitalogo.png" alt="logo">
    </a>
    <ul class="sidebar-links">
      <li><a href="Dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
      <li><a href="Product_Manage.php"><i class="fa-solid fa-boxes-stacked"></i> Product Management</a></li>
      <li><a href="Order_Manage.php" class="active"><i class="fa-solid fa-receipt"></i> Order Management</a></li>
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
    <h3 class="mb-4 font-weight-bold" style="color:#012169;">Order Management</h3>

    <div class="section-card">
      <div class="d-flex justify-content-end mb-3">
        <form method="GET" class="form-inline">
          <label class="mr-2 font-weight-bold text-muted">Filter by Status:</label>
          <select name="status" class="form-control mr-2">
            <option value="All">All</option>
            <option value="Paid" <?= isset($_GET['status']) && $_GET['status']=='Paid'?'selected':'' ?>>Paid</option>
            <option value="Pending" <?= isset($_GET['status']) && $_GET['status']=='Pending'?'selected':'' ?>>Pending</option>
            <option value="Cancelled" <?= isset($_GET['status']) && $_GET['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
          </select>
          <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Apply</button>
        </form>
      </div>

      <div class="table-responsive">
        <table class="table table-hover text-center">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Email</th>
              <th>Total Amount</th>
              <th>Status</th>
              <th>Date Ordered</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($orders->num_rows > 0): ?>
              <?php while ($row = $orders->fetch_assoc()): ?>
                <?php
                $statusClass = '';
                switch (strtolower($row['status'])) {
                    case 'paid': case 'completed': $statusClass = 'status-paid'; break;
                    case 'pending': $statusClass = 'status-pending'; break;
                    case 'processing': $statusClass = 'status-processing'; break;
                    case 'returned': $statusClass = 'status-returned'; break;
                    case 'cancelled': $statusClass = 'status-cancelled'; break;
                    default: $statusClass = 'status-pending';
                }
                ?>
<tr>
  <td data-label="Order ID"><?= $row['order_id'] ?></td>
  <td data-label="Customer"><?= htmlspecialchars($row['customer_name']) ?></td>
  <td data-label="Email"><?= htmlspecialchars($row['email']) ?></td>
  <td data-label="Total Amount">₱<?= number_format($row['total_amount'], 2) ?></td>
  <td data-label="Status">
    <span class="status-badge <?= $statusClass ?>"><?= ucfirst($row['status']) ?></span>
  </td>
  <td data-label="Date Ordered"><?= date("M d, Y", strtotime($row['date_created'])) ?></td>
  <td data-label="Actions" class="action-buttons">
    <button class="btn-view" data-toggle="modal" data-target="#viewModal"
      data-id="<?= $row['order_id'] ?>"
      data-customer="<?= htmlspecialchars($row['customer_name']) ?>"
      data-email="<?= htmlspecialchars($row['email']) ?>"
      data-status="<?= htmlspecialchars($row['status']) ?>"
      data-delivery="<?= htmlspecialchars($row['delivery_status']) ?>"
      data-payment="<?= htmlspecialchars($row['payment_method']) ?>"
      data-total="₱<?= number_format($row['total_amount'], 2) ?>"
      data-date="<?= date("F j, Y g:i A", strtotime($row['date_created'])) ?>">
      <i class="fa-solid fa-eye"></i>
    </button>

    <button class="btn-edit" data-toggle="modal" data-target="#editModal"
      data-id="<?= $row['order_id'] ?>"
      data-status="<?= htmlspecialchars($row['delivery_status']) ?>">
      <i class="fa-solid fa-truck"></i>
    </button>

    <button class="btn-delete" data-toggle="modal" data-target="#deleteModal"
      data-id="<?= $row['order_id'] ?>">
      <i class="fa-solid fa-trash"></i>
    </button>
  </td>
</tr>

              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="7">No orders found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fa-solid fa-eye"></i> Order Details</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <p><strong>Order ID:</strong> <span id="vOrderId"></span></p>
          <p><strong>Customer:</strong> <span id="vCustomer"></span></p>
          <p><strong>Email:</strong> <span id="vEmail"></span></p>
          <p><strong>Payment Method:</strong> <span id="vPayment"></span></p>
          <p><strong>Payment Status:</strong> <span id="vStatus"></span></p>
          <p><strong>Delivery Status:</strong> <span id="vDelivery"></span></p>
          <p><strong>Total Amount:</strong> <span id="vTotal"></span></p>
          <p><strong>Date Ordered:</strong> <span id="vDate"></span></p>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fa-solid fa-truck"></i> Edit Delivery Status</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <form method="POST" action="update_delivery.php">
          <div class="modal-body">
            <input type="hidden" name="order_id" id="editOrderId">
            <label><strong>Delivery Status:</strong></label>
            <select name="delivery_status" id="editDelivery" class="form-control">
              <option value="Pending">Pending</option>
              <option value="Shipped">Shipped</option>
              <option value="Delivered">Delivered</option>
              <option value="Cancelled">Cancelled</option>
            </select>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content text-center">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fa-solid fa-trash"></i> Delete Order</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <form method="POST" action="delete_order.php">
          <div class="modal-body">
            <input type="hidden" name="order_id" id="deleteOrderId">
            <p>Are you sure you want to delete this order?</p>
          </div>
          <div class="modal-footer justify-content-center">
            <button type="submit" class="btn btn-danger">Yes, Delete</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
  $('#viewModal').on('show.bs.modal', function (event) {
    const btn = $(event.relatedTarget);
    $('#vOrderId').text(btn.data('id'));
    $('#vCustomer').text(btn.data('customer'));
    $('#vEmail').text(btn.data('email'));
    $('#vPayment').text(btn.data('payment'));
    $('#vStatus').text(btn.data('status'));
    $('#vDelivery').text(btn.data('delivery'));
    $('#vTotal').text(btn.data('total'));
    $('#vDate').text(btn.data('date'));
  });

  $('#editModal').on('show.bs.modal', function (event) {
    const btn = $(event.relatedTarget);
    $('#editOrderId').val(btn.data('id'));
    $('#editDelivery').val(btn.data('status'));
  });

  $('#deleteModal').on('show.bs.modal', function (event) {
    const btn = $(event.relatedTarget);
    $('#deleteOrderId').val(btn.data('id'));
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

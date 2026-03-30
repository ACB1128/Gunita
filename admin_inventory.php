<?php
session_start();
include "connection.php";

if (!isset($_SESSION['email']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: Login.php");
    exit;
}

$adminEmail = $_SESSION['email'];
$adminId = intval($_SESSION['user_id'] ?? 0);

$create_history_sql = "
CREATE TABLE IF NOT EXISTS stock_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  admin_id INT NULL,
  change_type ENUM('adjustment','sale','return','restock') NOT NULL,
  reason VARCHAR(255) DEFAULT NULL,
  previous_stock INT NOT NULL,
  new_stock INT NOT NULL,
  change_qty INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";
$conn->query($create_history_sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_action'])) {
    header('Content-Type: application/json; charset=UTF-8');
    $action = $_POST['ajax_action'];

    if ($action === 'update_stock') {
        if (empty($adminId)) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $product_id = intval($_POST['id'] ?? 0);
        $new_stock  = intval($_POST['stock'] ?? 0);
        $change_type = $_POST['change_type'] ?? 'adjustment';
        $reason = trim(substr($_POST['reason'] ?? 'manual adjustment', 0, 255));

        if ($product_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product id']);
            exit;
        }
        $stmt = $conn->prepare("SELECT Quantity FROM products WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
            exit;
        }
        $row = $res->fetch_assoc();
        $previous_stock = intval($row['Quantity']);
        $stmt->close();
        $up = $conn->prepare("UPDATE products SET Quantity = ? WHERE id = ?");
        $up->bind_param("ii", $new_stock, $product_id);
        $ok = $up->execute();
        $up->close();

        if ($ok) {
            $change_qty = $new_stock - $previous_stock;
            $log = $conn->prepare("INSERT INTO stock_history (product_id, admin_id, change_type, reason, previous_stock, new_stock, change_qty) VALUES (?,?,?,?,?,?,?)");
            $log->bind_param("iissiii", $product_id, $adminId, $change_type, $reason, $previous_stock, $new_stock, $change_qty);
            $log->execute();
            $log->close();
            $stmt2 = $conn->prepare("SELECT reorder_level FROM products WHERE id = ?");
            $stmt2->bind_param("i", $product_id);
            $stmt2->execute();
            $r2 = $stmt2->get_result()->fetch_assoc();
            $reorder_level = intval($r2['reorder_level'] ?? 0);
            $stmt2->close();

            echo json_encode(['success' => true, 'message' => 'Stock updated', 'previous' => $previous_stock, 'new' => $new_stock, 'low' => ($new_stock <= $reorder_level)]);
            exit;
        } else {
            echo json_encode(['success' => false, 'message' => 'DB update failed']);
            exit;
        }
    }
    if ($action === 'get_history') {
        $product_id = intval($_POST['id'] ?? 0);
        if ($product_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product id']);
            exit;
        }
        $rows = [];
        $stmt = $conn->prepare("SELECT sh.*, u.email AS admin_email FROM stock_history sh LEFT JOIN users u ON sh.admin_id = u.id WHERE sh.product_id = ? ORDER BY sh.created_at DESC LIMIT 200");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc()) {
            $rows[] = $r;
        }
        $stmt->close();
        echo json_encode(['success' => true, 'history' => $rows]);
        exit;
    }
    if ($action === 'send_low_stock_alerts') {
        $low_sql = "SELECT id, productname, Quantity, reorder_level FROM products WHERE Quantity <= COALESCE(reorder_level, 5) ORDER BY Quantity ASC";
        $res = $conn->query($low_sql);
        $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

        if (count($rows) === 0) {
            echo json_encode(['success' => true, 'message' => 'No low-stock items found.']);
            exit;
        }

        $body  = "<h3>Low stock alert</h3><ul>";
        foreach ($rows as $r) {
            $body .= "<li>" . htmlspecialchars($r['productname']) . " — Stock: {$r['Quantity']} (Reorder: {$r['reorder_level']})</li>";
        }
        $body .= "</ul>";

        $sent = false; $mailError = '';
        if (file_exists(__DIR__ . '/src/PHPMailer.php')) {
            try {
                require_once __DIR__ . '/src/PHPMailer.php';
                require_once __DIR__ . '/src/SMTP.php';
                require_once __DIR__ . '/src/Exception.php';
                $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'beep5gunita@gmail.com'; // replace or keep
                $mail->Password = 'fbohzypcmwvrpdmj';
                $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('beep5gunita@gmail.com', 'Gunita Alerts');
                $mail->addAddress($adminEmail);
                $mail->isHTML(true);
                $mail->Subject = 'Gunita - Low Stock Alert';
                $mail->Body = $body;
                $mail->send();
                $sent = true;
            } catch (Exception $e) {
                $mailError = $mail->ErrorInfo ?? $e->getMessage();
            }
        } else {
            file_put_contents(__DIR__ . '/low_stock_log.html', $body, FILE_APPEND);
            $sent = true;
        }

        if ($sent) {
            echo json_encode(['success' => true, 'message' => 'Low-stock alerts sent or logged.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Mail failed: ' . $mailError]);
        }
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Unknown action']);
    exit;
}
$limit = 2000;
$sql = "
    SELECT p.id, p.productname, p.price, p.Quantity AS stock,
           p.sku, p.description, p.Category, p.subcategory, p.cost_price, p.reorder_level, p.expiry_date, p.Status,
           (SELECT image FROM product_images WHERE product_id = p.id LIMIT 1) AS image
    FROM products p
    ORDER BY p.productname ASC
";
$result = $conn->query($sql);

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Inventory — Gunita</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="main_css/prod_manage.css">
  <style>
    .product-img { width:64px; height:64px; object-fit:cover; border-radius:8px; }
    .btn-download { background: #F0BA22; color: #012169; border-radius:30px; padding:8px 14px; border:none; font-weight:600; }
    .small-muted { color:#6c757d; font-size:13px; }
    .btn-download {
  background: #F0BA22;
  color: #012169;
  border-radius: 30px;
  padding: 8px 16px;
  font-weight: 600;
  border: none;
  transition: all 0.2s ease-in-out;
}
.btn-download:hover {
  background: #d9a800;
  color: #fff;
}

  </style>
</head>
<body>
<div class="burger-container">
  <h5 class="burger-title"><i class="fa-solid fa-warehouse"></i> Inventory</h5>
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
    <li><a href="admin_inventory.php" class="active"><i class="fa-solid fa-warehouse"></i> Inventory</a></li>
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
  <h3 class="mb-4 font-weight-bold" style="color:#012169;">Inventory Management</h3>

<div class="card p-4 mb-4">
  <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
    <div>
      <h5 class="font-weight-bold mb-1" style="color:#012169;">Products</h5>
      <p class="small-muted mb-0">Monitor and manage product stock</p>
    </div>
    <div class="mt-3 mt-sm-0">
      <button id="downloadPDF" class="btn-download">
        <i class="ri-file-download-line"></i> Download Summary (PDF)
      </button>
    </div>
  </div>

  <hr style="border-color: rgba(1,33,105,0.1); margin-bottom: 20px;">

  <div class="filter-bar d-flex flex-wrap align-items-center gap-2 mb-3">
    <input id="qSearch" placeholder="Search product name..." class="form-control mb-2" style="max-width:360px;">
    <select id="filterCat" class="form-control mb-2" style="max-width:220px;">
      <option value="">All categories</option>
      <?php
      $catRes = $conn->query("SELECT DISTINCT Category FROM products WHERE Category IS NOT NULL ORDER BY Category");
      while ($c = $catRes->fetch_assoc()) {
          echo '<option value="'.htmlspecialchars($c['Category']).'">'.htmlspecialchars($c['Category']).'</option>';
      }
      ?>
    </select>
    <select id="filterLow" class="form-control mb-2" style="max-width:180px;">
      <option value="">All stock</option>
      <option value="zero">Out of stock</option>
    </select>
    <div class="ml-auto small-muted mb-2">
      Total products: <strong id="totalCount"><?= $result ? $result->num_rows : 0 ?></strong>
    </div>
  </div>


    <div class="table-responsive">
      <table id="inventoryTable" class="table table-bordered table-hover text-center">
        <thead>
          <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Category</th>
            <th>Price (₱)</th>
            <th>Stock</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()):
                $rowStock = (int)$row['stock'];
                $rowClass = ($rowStock === 0) ? 'table-warning' : '';
            ?>
            <tr class="<?= $rowClass ?>" data-id="<?= $row['id'] ?>">
              <td><img src="<?= htmlspecialchars($row['image'] ?? 'image/placeholder.png') ?>" class="product-img" alt=""></td>
              <td title="<?= htmlspecialchars($row['description'] ?? '') ?>"><?= htmlspecialchars($row['productname']) ?></td>
              <td><?= htmlspecialchars($row['Category'] ?? '') ?> / <?= htmlspecialchars($row['subcategory'] ?? '') ?></td>
              <td><?= number_format($row['price'],2) ?></td>
              <td><span class="stock-val"><?= $rowStock ?></span></td>
              <td><?= htmlspecialchars($row['Status'] ?? '') ?></td>
              <td>
                <div class="btn-group" role="group">
                  <button class="btn btn-sm btn-outline-success add-stock" title="Increase stock"><i class="ri-add-line"></i></button>
                  <button class="btn btn-sm btn-outline-danger remove-stock" title="Decrease stock"><i class="ri-subtract-line"></i></button>
                  <button class="btn btn-sm btn-info view-history" title="View stock history"><i class="ri-history-line"></i></button>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7">No products found.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Stock history modal -->
  <div class="modal fade" id="historyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header" style="background:#012169;color:#F0BA22;">
          <h5 class="modal-title">Stock History</h5>
          <button class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div id="historyContent">Loading...</div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

</div> <!-- end main-content -->

<!-- JS libs -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

<script>
// Sidebar / burger behavior (same as product management)
const burger = document.querySelector('.burger-menu');
const sidebar = document.querySelector('.sidebar');
const overlay = document.querySelector('.overlay');
const links = document.querySelectorAll('.sidebar-links a');

if (burger) {
  burger.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
    document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : 'auto';
  });
}
if (overlay) {
  overlay.addEventListener('click', () => {
    sidebar.classList.remove('active');
    overlay.classList.remove('active');
    document.body.style.overflow = 'auto';
  });
}
links.forEach(link => link.addEventListener('click', () => {
  if (window.innerWidth < 992) {
    sidebar.classList.remove('active');
    overlay.classList.remove('active');
    document.body.style.overflow = 'auto';
  }
}));

$(function() {
  // Update stock via AJAX
  function updateStockAjax(id, newStock, changeType = 'adjustment', reason = 'manual adjustment') {
    $.post('', { ajax_action: 'update_stock', id: id, stock: newStock, change_type: changeType, reason: reason })
      .done(function(resp) {
        if (resp.success) {
          const row = $('tr[data-id="'+id+'"]');
          row.addClass('table-success');
          setTimeout(()=> row.removeClass('table-success'), 700);
        } else {
          alert('Update failed: ' + resp.message);
          location.reload();
        }
      }).fail(function() {
        alert('Server error while updating stock');
        location.reload();
      });
  }

  // plus/minus buttons
  $(document).on('click', '.add-stock', function() {
    const tr = $(this).closest('tr'); const id = tr.data('id');
    let current = parseInt(tr.find('.stock-val').text()) || 0;
    const newStock = current + 1;
    tr.find('.stock-val').text(newStock);
    updateStockAjax(id, newStock, 'adjustment', 'UI increment');
  });

  $(document).on('click', '.remove-stock', function() {
    const tr = $(this).closest('tr'); const id = tr.data('id');
    let current = parseInt(tr.find('.stock-val').text()) || 0;
    if (current <= 0) return;
    const newStock = current - 1;
    tr.find('.stock-val').text(newStock);
    updateStockAjax(id, newStock, 'adjustment', 'UI decrement');
  });

  $(document).on('click', '.view-history', function() {
    const tr = $(this).closest('tr'); const id = tr.data('id');
    $('#historyContent').html('Loading...');
    $('#historyModal').modal('show');
    $.post('', { ajax_action: 'get_history', id: id })
      .done(function(resp) {
        if (!resp.success) {
          $('#historyContent').html('<div class="text-danger">Error loading history</div>');
          return;
        }
        const rows = resp.history;
        if (rows.length === 0) {
          $('#historyContent').html('<p class="text-muted">No history found.</p>');
          return;
        }
        let html = '<table class="table table-sm table-striped"><thead><tr><th>Time</th><th>Type</th><th>Admin</th><th>Change</th><th>Prev</th><th>New</th><th>Reason</th></tr></thead><tbody>';
        rows.forEach(r => {
          html += `<tr>
            <td>${r.created_at}</td>
            <td>${r.change_type}</td>
            <td>${r.admin_email ?? 'SYSTEM'}</td>
            <td>${r.change_qty}</td>
            <td>${r.previous_stock}</td>
            <td>${r.new_stock}</td>
            <td>${r.reason ?? ''}</td>
          </tr>`;
        });
        html += '</tbody></table>';
        $('#historyContent').html(html);
      })
      .fail(function(){ $('#historyContent').html('<div class="text-danger">Server error</div>'); });
  });
  $('#downloadPDF').on('click', function() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('p','pt','a4');
    doc.setFontSize(16);
    doc.text('Gunita Inventory Summary', 40, 40);
    doc.setFontSize(11);
    doc.text('Generated: ' + new Date().toLocaleString(), 40, 60);

    const body = [];
    $('#inventoryTable tbody tr:visible').each(function() {
      const name = $(this).find('td:nth-child(2)').text().trim();
      const cat = $(this).find('td:nth-child(3)').text().trim();
      const price = $(this).find('td:nth-child(4)').text().trim();
      const stock = $(this).find('.stock-val').text().trim();
      body.push([name, cat, price, stock]);
    });

    doc.autoTable({
      head:[['Product','Category','Price','Stock']],
      body: body,
      startY: 80,
      styles: { fontSize: 10 }
    });
    doc.save('Gunita_Inventory_'+(new Date()).toISOString().slice(0,10)+'.pdf');
  });
  $('#qSearch, #filterCat, #filterLow').on('input change', function(){
    const q = $('#qSearch').val().toLowerCase();
    const cat = $('#filterCat').val();
    const low = $('#filterLow').val();
    let total = 0;
    $('#inventoryTable tbody tr').each(function(){
      const $tr = $(this);
      const txt = $tr.text().toLowerCase();
      const category = $tr.find('td:nth-child(3)').text().trim();
      const stock = parseInt($tr.find('.stock-val').text()) || 0;
      let show = true;
      if (q && !txt.includes(q)) show = false;
      if (cat && category.indexOf(cat) === -1) show = false;
      if (low === 'zero' && !(stock === 0)) show = false;
      $tr.toggle(show);
      if (show) total++;
    });
    $('#totalCount').text(total);
  });

});
</script>
</body>
</html>

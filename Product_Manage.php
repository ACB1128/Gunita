<?php
session_start();
include "connection.php";
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: Login.php");
    exit;
}

$adminEmail = $_SESSION['email'];



if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['delete_id']) && !isset($_POST['update_product'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $subcategory = trim($_POST['subcategory']);
    $care_instructions = trim($_POST['care_instructions']);
    $quantity = (int)$_POST['quantity'];
    $price = trim($_POST['price']);
    $status = "Active";

    $stmt = $conn->prepare("INSERT INTO products (productname, description, Category, subcategory, care_instructions, Quantity, price, Status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssdss", $name, $description, $category, $subcategory, $care_instructions, $quantity, $price, $status);

    if ($stmt->execute()) {
        $product_id = $stmt->insert_id;
        $stmt->close();

        $targetDir = "image/products/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        if (isset($_FILES["images"]) && !empty($_FILES["images"]["name"][0])) {
            foreach ($_FILES["images"]["tmp_name"] as $key => $tmp_name) {
                if ($_FILES["images"]["error"][$key] == 0) {
                    $fileName = time() . "_" . $key . "_" . basename($_FILES["images"]["name"][$key]);
                    $targetFile = $targetDir . $fileName;
                    if (move_uploaded_file($tmp_name, $targetFile)) {
                        $stmtImg = $conn->prepare("INSERT INTO product_images (product_id, image) VALUES (?, ?)");
                        $stmtImg->bind_param("is", $product_id, $targetFile);
                        $stmtImg->execute();
                        $stmtImg->close();
                    }
                }
            }
        }

        header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
        exit();
    } else {
        $error_message = "Error: " . $stmt->error;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $result = $conn->query("SELECT image FROM product_images WHERE product_id = $delete_id");
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $imagePath = $row['image'];
            if (file_exists($imagePath)) unlink($imagePath);
        }
    }
    $conn->query("DELETE FROM product_images WHERE product_id = $delete_id");
    $conn->query("DELETE FROM products WHERE id = $delete_id");
    header("Location: " . $_SERVER['PHP_SELF'] . "?deleted=1");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_product'])) {
    $id = intval($_POST['edit_id']);
    $name = trim($_POST['edit_name']);
    $description = trim($_POST['edit_description']);
    $category = trim($_POST['edit_category']);
    $subcategory = trim($_POST['edit_subcategory']);
    $care_instructions = trim($_POST['edit_care_instructions']);
    $quantity = (int)$_POST['edit_quantity'];
    $price = trim($_POST['edit_price']);
    $status = trim($_POST['edit_status']);

    $stmt = $conn->prepare("UPDATE products SET productname=?, description=?, Category=?, subcategory=?, care_instructions=?, Quantity=?, price=?, Status=? WHERE id=?");
    $stmt->bind_param("sssssdssi", $name, $description, $category, $subcategory, $care_instructions, $quantity, $price, $status, $id);
    if ($stmt->execute()) {
        $stmt->close();
        header("Location: " . $_SERVER['PHP_SELF'] . "?updated=1");
        exit();
    } else {
        $error_message = "Error updating product.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Product Management</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="main_css/prod_manage.css">

</head>

<body>
<div class="burger-container">
  <h5 class="burger-title"><i class="fa-solid fa-boxes-stacked"></i> Product Management</h5>
  <button class="burger-menu"><i class="fas fa-bars"></i></button>
</div>
<div class="sidebar">
  <a href="#" class="sidebar-logo">
    <img src="image/gunitalogo.png" alt="logo">
  </a>
   <ul class="sidebar-links">
    <li><a href="Dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
    <li><a href="Product_Manage.php" class="active"><i class="fa-solid fa-boxes-stacked"></i> Product Management</a></li>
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
 <h3 class="mb-5 font-weight-bold" style="color:#012169;">Product Management</h3>
<div class="card p-4 mb-4">
  <form action="" method="POST" enctype="multipart/form-data">
    <h5 class=" font-weight-bold mb-4" style="color:#012169;">Add New Product</h5>
    <div class="row">   
      <div class="col-md-4">
        <div class="form-group"><label>Product Name</label><input type="text" name="name" class="form-control" required></div>

        <div class="form-group">
          <label>Category</label>
          <select name="category" id="category" class="form-control" required>
            <option value="">Select Category</option>
            <option value="HOME AND KITCHEN ITEMS">HOME AND KITCHEN ITEMS</option>
            <option value="FILIPINO HANDICRAFTS">FILIPINO HANDICRAFTS</option>
            <option value="LOCAL GIFTS & SNACKS">LOCAL GIFTS & SNACKS</option>
          </select>
        </div>
        <div class="form-group">
          <label>Subcategory</label>
          <select name="subcategory" id="subcategory" class="form-control" required>
            <option value="">Select Subcategory</option>
          </select>
        </div>

        <div class="form-group"><label>Quantity</label><input type="number" name="quantity" class="form-control" min="0" required></div>
        <div class="form-group"><label>Price (₱)</label><input type="number" step="0.01" name="price" class="form-control" required></div>
        <div class="form-group"><label>Upload Images</label><input type="file" name="images[]" multiple class="form-control-file"></div>
      </div>
      <div class="col-md-8">
        <div class="form-group">
          <label>Description</label>
          <textarea name="description" class="form-control" rows="6" required></textarea>
        </div>
        <div class="form-group">
          <label>Care Instructions</label>
          <textarea name="care_instructions" class="form-control" rows="6"></textarea>
        </div>
      </div>
    </div>

    <div class="text-center mt-3">
      <button type="submit" class="btn btn-primary px-4"><i class="fas fa-plus"></i> Add Product</button>
    </div>
  </form>
</div>
  <div class="card">
    <h5 class="text-center font-weight-bold mb-4" style="color:#F0BA22;">Manage Products</h5>
    <?php
    $limit = 5;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $offset = ($page - 1) * $limit;
    $search_condition = !empty($search) ? "WHERE p.productname LIKE '%$search%'" : "";
    $total_result = $conn->query("SELECT COUNT(*) as total FROM products p $search_condition");
    $total_row = $total_result->fetch_assoc();
    $total_records = $total_row['total'];
    $total_pages = ceil($total_records / $limit);
    $query = "SELECT p.*, (SELECT image FROM product_images WHERE product_id=p.id LIMIT 1) AS first_image FROM products p $search_condition ORDER BY p.id DESC LIMIT $limit OFFSET $offset";
    $result = $conn->query($query);
    ?>

    <form method="GET" class="mb-3 d-flex">
      <input type="text" name="search" class="form-control" placeholder="Search product name..." value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="btn btn-primary ml-2"><i class="fas fa-search"></i></button>
    </form>

    <?php if ($result && $result->num_rows > 0): ?>
      <div class="table-responsive">
        <table class="table table-bordered text-center">
          <thead><tr><th>ID</th><th>Product</th><th>Image</th><th>Category</th><th>Subcategory</th><th>Qty</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['productname']) ?></td>
              <td>
                <?php if ($row['first_image']): ?>
                  <img src="<?= $row['first_image'] ?>" style="width:80px;height:80px;object-fit:cover;border-radius:8px;">
                <?php else: ?><span class="text-muted">No Image</span><?php endif; ?>
              </td>
              <td><?= htmlspecialchars($row['Category']) ?></td>
              <td><?= htmlspecialchars($row['subcategory']) ?></td>
              <td><?= htmlspecialchars($row['Quantity']) ?></td>
              <td>₱<?= number_format($row['price'], 2) ?></td>
              <td><span class="badge <?= $row['Status']=='Active'?'badge-success':'badge-secondary' ?>"><?= $row['Status'] ?></span></td>
              <td>
                <button class="btn btn-sm btn-warning editBtn"
                  data-id="<?= $row['id'] ?>"
                  data-name="<?= htmlspecialchars($row['productname']) ?>"
                  data-description="<?= htmlspecialchars($row['description']) ?>"
                  data-category="<?= htmlspecialchars($row['Category']) ?>"
                  data-subcategory="<?= htmlspecialchars($row['subcategory']) ?>"
                  data-care_instructions="<?= htmlspecialchars($row['care_instructions']) ?>"
                  data-quantity="<?= htmlspecialchars($row['Quantity']) ?>"
                  data-price="<?= htmlspecialchars($row['price']) ?>"
                  data-status="<?= htmlspecialchars($row['Status']) ?>"><i class="fas fa-edit"></i></button>

                <form action="" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?');">
                  <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
          <nav><ul class="pagination justify-content-center">
            <?php for ($i=1; $i<=$total_pages; $i++): ?>
              <li class="page-item <?= ($i==$page)?'active':'' ?>"><a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a></li>
            <?php endfor; ?>
          </ul></nav>
    <?php else: ?>
      <p class="text-center text-muted">No products found.</p>
    <?php endif; ?>
  </div>
</div>
<div class="modal fade" id="editProductModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="" method="POST">
        <div class="modal-header" style="background:#012169;color:#F0BA22;">
          <h5 class="modal-title">Edit Product</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="edit_id" id="edit_id">
          <div class="form-group"><label>Product Name</label><input type="text" name="edit_name" id="edit_name" class="form-control" required></div>
          <div class="form-group"><label>Description</label><textarea name="edit_description" id="edit_description" class="form-control" required></textarea></div>
          <div class="form-group"><label>Category</label>
            <select name="edit_category" id="edit_category" class="form-control">
              <option>HOME AND KITCHEN ITEMS</option>
              <option>FILIPINO HANDICRAFTS</option>
              <option>LOCAL GIFTS & SNACKS</option>
            </select>
          </div>
          <div class="form-group">
  <label>Subcategory</label>
  <select name="edit_subcategory" id="edit_subcategory" class="form-control">
    <option value="">Select Subcategory</option>
  </select>
</div>

          <div class="form-group"><label>Care Instructions</label><textarea name="edit_care_instructions" id="edit_care_instructions" class="form-control"></textarea></div>
          <div class="form-group"><label>Quantity</label><input type="number" name="edit_quantity" id="edit_quantity" class="form-control" min="0" required></div>
          <div class="form-group"><label>Price (₱)</label><input type="number" step="0.01" name="edit_price" id="edit_price" class="form-control" required></div>
          <div class="form-group"><label>Status</label>
            <select name="edit_status" id="edit_status" class="form-control">
              <option value="Active">Active</option>
              <option value="Out of Stock">Out of Stock</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update_product" class="btn btn-success">Save Changes</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).on("click", ".editBtn", function () {
  $("#edit_id").val($(this).data("id"));
  $("#edit_name").val($(this).data("name"));
  $("#edit_description").val($(this).data("description"));
  $("#edit_category").val($(this).data("category"));
  $("#edit_subcategory").val($(this).data("subcategory"));
  $("#edit_care_instructions").val($(this).data("care_instructions"));
  $("#edit_quantity").val($(this).data("quantity"));
  $("#edit_price").val($(this).data("price"));
  $("#edit_status").val($(this).data("status"));
  $("#editProductModal").modal("show");
});

const subcategories = {
  "HOME AND KITCHEN ITEMS": [
    "Living Room Essentials",
    "Dinner Ware",
    "Kitchen Essentials"
  ],
  "FILIPINO HANDICRAFTS": [
    "Figurines",
    "Collectible Heritage",
    "Keychains"
  ],
  "LOCAL GIFTS & SNACKS": [
    "Bags",
    "Snacks",
    "Accessories"
  ]
};

$('#category').on('change', function() {
  const selected = $(this).val();
  const subSelect = $('#subcategory');
  subSelect.empty();
  subSelect.append('<option value="">Select Subcategory</option>');
  if (subcategories[selected]) {
    subcategories[selected].forEach(sub => {
      subSelect.append(`<option value="${sub}">${sub}</option>`);
    });
  }
});
$('#edit_category').on('change', function() {
  const selected = $(this).val();
  const subSelect = $('#edit_subcategory');
  subSelect.empty();
  subSelect.append('<option value="">Select Subcategory</option>');
  if (subcategories[selected]) {
    subcategories[selected].forEach(sub => {
      subSelect.append(`<option value="${sub}">${sub}</option>`);
    });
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

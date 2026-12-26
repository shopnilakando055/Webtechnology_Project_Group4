<?php
// =========================================================
// Admin Dashboard: Full Control (Orders, Products, Employees)
// =========================================================
include "config/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "admin") {
    set_flash("error", "Please sign in as Admin first.");
    header("Location: login.php");
    exit();
}

$user = get_logged_in_user($conn);
$flash = get_flash();
$initials = strtoupper(substr($user["full_name"], 0, 2));

// 1. Load ALL Customer Orders
$all_orders = [];
$order_sql = "SELECT orders.*, users.full_name, users.email, users.phone, users.city, users.address
              FROM orders JOIN users ON orders.user_id = users.id
              ORDER BY orders.created_at DESC";
$order_res = mysqli_query($conn, $order_sql);
while ($row = mysqli_fetch_assoc($order_res)) $all_orders[] = $row;

// 2. Load Employees (Managers & Delivery Men)
$employees = [];
$emp_sql = "SELECT id, full_name, email, phone, role FROM users WHERE role IN ('manager', 'delivery') ORDER BY role ASC";
$emp_res = mysqli_query($conn, $emp_sql);
while ($row = mysqli_fetch_assoc($emp_res)) $employees[] = $row;

// 3. Load Products (for CRUD)
$products = [];
$prod_res = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($prod_res)) $products[] = $row;

// 4. Edit Product Fetch
$edit_product = null;
if (isset($_GET["edit_id"])) {
    $eid = (int)$_GET["edit_id"];
    $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $eid);
    mysqli_stmt_execute($stmt);
    $edit_product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}

// 5. Delivery Men for assignment dropdown
$delivery_men = [];
$dm_res = mysqli_query($conn, "SELECT id, full_name FROM users WHERE role = 'delivery'");
while ($dm = mysqli_fetch_assoc($dm_res)) $delivery_men[] = $dm;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard | COMBO</title>
    <link rel="stylesheet" href="css/dashboard.css" />
</head>
<body>
    <header class="navbar">
        <div class="nav-container">
            <a href="index.php" class="brand-logo"><span class="logo-text">COMBO</span></a>
            <nav><ul class="nav-links"><li><a href="logout.php" class="nav-link" style="color:#DC2626;">Logout</a></li></ul></nav>
        </div>
    </header>

    <main class="dashboard-layout">
        <?php if ($flash): ?>
            <div class="flash-alert <?= $flash['type'] === 'success' ? 'flash-success' : 'flash-error' ?>">
                <?= clean_output($flash['text']) ?>
            </div>
        <?php endif; ?>

        <!-- Welcome Banner -->
        <section class="dash-welcome-card">
            <div class="dash-user-info">
                <div class="dash-avatar"><?= $initials ?></div>
                <div class="dash-greeting">
                    <h1>Admin Panel — <?= clean_output($user['full_name']) ?></h1>
                    <p>Full Control Over Orders, Products & Employees</p>
                    <span class="dash-user-badge">ADMIN DASHBOARD</span>
                </div>
            </div>
        </section>

        <!-- 1. ADD EMPLOYEE FORM -->
        <section class="dash-panel">
            <div class="dash-panel-header">
                <h2 class="dash-panel-title">➕ Add New Employee</h2>
            </div>
            <div style="padding: 20px;">
                <form method="POST" action="actions/add_employee.php" style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <input type="text" name="full_name" class="crud-input" placeholder="Full Name" required style="flex: 1; min-width: 200px;">
                    <input type="email" name="email" class="crud-input" placeholder="Email Address" required style="flex: 1; min-width: 200px;">
                    <input type="password" name="password" class="crud-input" placeholder="Password (min 6 chars)" required minlength="6" style="flex: 1; min-width: 200px;">
                    <select name="role" class="crud-input" required style="width: 150px;">
                        <option value="manager">Manager</option>
                        <option value="delivery">Delivery Man</option>
                    </select>
                    <button type="submit" class="crud-btn-primary" style="padding: 10px 20px;">Add Employee</button>
                </form>
            </div>
        </section>

        <!-- 2. EMPLOYEE DETAILS LIST -->
        <section class="dash-panel">
            <div class="dash-panel-header">
                <h2 class="dash-panel-title">👨‍💼 Employee Details</h2>
            </div>
            <div style="overflow-x:auto;">
                <table class="order-table">
                    <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php if (count($employees) === 0): ?>
                            <tr><td colspan="5" style="text-align:center; padding:20px;">No employees added yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($employees as $emp): ?>
                            <tr>
                                <td><strong><?= clean_output($emp['full_name']) ?></strong></td>
                                <td><?= clean_output($emp['email']) ?></td>
                                <td><?= clean_output($emp['phone'] ?: 'N/A') ?></td>
                                <td>
                                    <span class="status-badge" style="background:<?= $emp['role']=='manager' ? '#E0F2FE;color:#0369A1' : '#FEF9C3;color:#854D0E' ?>;">
                                        <?= ucfirst($emp['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="actions/delete_employee.php" onsubmit="return confirm('Remove this employee?');">
                                        <input type="hidden" name="emp_id" value="<?= $emp['id'] ?>">
                                        <button type="submit" class="btn-crud-delete">Remove</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- 3. PRODUCT CRUD SECTION (ADD/EDIT PRODUCT) -->
        <section class="dash-panel">
            <div class="dash-panel-header">
                <h2 class="dash-panel-title">📦 Product Catalog Management</h2>
            </div>
            
            <div class="product-crud-grid">
                <!-- Product Form -->
                <div class="crud-form-card">
                    <h3 style="color:#6B1426; margin-bottom:15px;">
                        <?= $edit_product ? '✏️ Edit Product' : '➕ Add New Product' ?>
                    </h3>
                    <form method="POST" action="actions/product_save.php" enctype="multipart/form-data">
                        <input type="hidden" name="product_id" value="<?= $edit_product ? $edit_product['id'] : 0 ?>">
                        <input type="hidden" name="existing_image" value="<?= $edit_product ? $edit_product['image_path'] : '' ?>">

                        <div class="form-group-crud">
                            <label class="form-label-crud">Product Name *</label>
                            <input type="text" name="prodName" class="crud-input" required value="<?= $edit_product ? clean_output($edit_product['name']) : '' ?>">
                        </div>
                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
                            <div class="form-group-crud">
                                <label class="form-label-crud">Category *</label>
                                <select name="prodCategory" class="crud-input">
                                    <option value="Shirt" <?= ($edit_product && $edit_product['category']=='Shirt') ? 'selected' : '' ?>>Shirt</option>
                                    <option value="T-shirt" <?= ($edit_product && $edit_product['category']=='T-shirt') ? 'selected' : '' ?>>T-shirt</option>
                                    <option value="Pant" <?= ($edit_product && $edit_product['category']=='Pant') ? 'selected' : '' ?>>Pant</option>
                                </select>
                            </div>
                            <div class="form-group-crud">
                                <label class="form-label-crud">Price *</label>
                                <input type="number" name="prodPrice" class="crud-input" required value="<?= $edit_product ? $edit_product['price'] : '' ?>">
                            </div>
                        </div>
                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
                            <div class="form-group-crud">
                                <label class="form-label-crud">Color Name *</label>
                                <input type="text" name="prodColor" class="crud-input" required value="<?= $edit_product ? clean_output($edit_product['color']) : '' ?>">
                            </div>
                            <div class="form-group-crud">
                                <label class="form-label-crud">Color Hex *</label>
                                <input type="color" name="prodColorHex" class="crud-input" value="<?= $edit_product ? $edit_product['color_hex'] : '#6B1426' ?>" style="height:42px; padding:2px;">
                            </div>
                        </div>
                        <div class="form-group-crud">
                            <label class="form-label-crud">Sizes</label>
                            <input type="text" name="prodSizes[]" class="crud-input" value="S,M,L,XL,XXL" readonly style="background:#f0f0f0;">
                        </div>
                        <div class="form-group-crud">
                            <label class="form-label-crud">Stock Status</label>
                            <select name="prodStock" class="crud-input">
                                <option value="In Stock" <?= ($edit_product && $edit_product['stock_status']=='In Stock') ? 'selected' : '' ?>>In Stock</option>
                                <option value="Low Stock" <?= ($edit_product && $edit_product['stock_status']=='Low Stock') ? 'selected' : '' ?>>Low Stock</option>
                                <option value="Out of Stock" <?= ($edit_product && $edit_product['stock_status']=='Out of Stock') ? 'selected' : '' ?>>Out of Stock</option>
                            </select>
                        </div>
                        <div class="form-group-crud">
                            <label class="form-label-crud">Product Image</label>
                            <input type="file" name="prodImage" class="crud-input" accept="image/*">
                        </div>
                        <button type="submit" class="crud-btn-primary" style="width:100%; margin-top:15px;">
                            <?= $edit_product ? 'Save Changes' : 'Add Product' ?>
                        </button>
                        <?php if ($edit_product): ?>
                            <a href="admin_dashboard.php" style="display:block; text-align:center; margin-top:10px; color:#DC2626;">Cancel</a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Product List -->
                <div style="overflow-x:auto;">
                    <table class="order-table">
                        <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Status</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php foreach ($products as $p): ?>
                            <tr>
                                <td><img src="<?= clean_output($p['image_path']) ?>" style="width:40px; height:40px; border-radius:4px; object-fit:cover;"></td>
                                <td><strong><?= clean_output($p['name']) ?></strong></td>
                                <td><?= clean_output($p['category']) ?></td>
                                <td>৳ <?= number_format($p['price']) ?></td>
                                <td><?= clean_output($p['stock_status']) ?></td>
                                <td>
                                    <a href="admin_dashboard.php?edit_id=<?= $p['id'] ?>" class="btn-crud-edit">Edit</a>
                                    <form method="POST" action="actions/product_delete.php" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                        <button type="submit" class="btn-crud-delete">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- 4. ORDERS SECTION -->
        <section class="dash-panel">
            <div class="dash-panel-header"><h2 class="dash-panel-title">📋 All Customer Orders & Delivery Assignment</h2></div>
            <div style="overflow-x:auto;">
                <table class="order-table">
                    <thead><tr><th>Order</th><th>Customer</th><th>Items</th><th>Total</th><th>Delivery Man</th><th>Assign</th></tr></thead>
                    <tbody>
                        <?php foreach ($all_orders as $ord): ?>
                        <tr>
                            <td>#<?= clean_output($ord['order_code']) ?></td>
                            <td><?= clean_output($ord['full_name']) ?></td>
                            <td><?= clean_output($ord['items_summary']) ?></td>
                            <td>৳ <?= number_format($ord['total_amount']) ?></td>
                            <td>
                                <?php 
                                    $assigned_name = 'Unassigned';
                                    foreach ($delivery_men as $dm) {
                                        if ($dm['id'] == $ord['delivery_man_id']) { $assigned_name = $dm['full_name']; break; }
                                    }
                                ?>
                                <?= $assigned_name ?>
                            </td>
                            <td>
                                <form method="POST" action="actions/assign_delivery.php" style="display:flex; gap:5px;">
                                    <input type="hidden" name="order_id" value="<?= $ord['id'] ?>">
                                    <select name="delivery_man_id" style="padding:5px; font-size:12px;">
                                        <option value="">Select</option>
                                        <?php foreach ($delivery_men as $dm): ?>
                                            <option value="<?= $dm['id'] ?>" <?= ($ord['delivery_man_id'] == $dm['id']) ? 'selected' : '' ?>><?= clean_output($dm['full_name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="crud-btn-primary" style="padding:4px 8px; font-size:12px;">Assign</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
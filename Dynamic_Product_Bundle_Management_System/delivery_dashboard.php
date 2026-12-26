<?php
include "config/db.php";

// Allow only Delivery Man
if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "delivery") {
    header("Location: login.php");
    exit();
}

$user = get_logged_in_user($conn);
$flash = get_flash();
$initials = strtoupper(substr($user["full_name"], 0, 2));
$user_id = (int)$user["id"];

// Fetch ONLY orders assigned to this specific Delivery Man
$orders = [];
$stmt = mysqli_prepare($conn, "SELECT orders.*, users.full_name AS customer_name, users.phone AS customer_phone, users.address AS customer_address
                               FROM orders 
                               JOIN users ON orders.user_id = users.id 
                               WHERE orders.delivery_man_id = ? 
                               ORDER BY orders.id DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
while ($row = mysqli_fetch_assoc($res)) {
    $orders[] = $row;
}
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delivery Dashboard | COMBO</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <header class="navbar">
        <div class="nav-container">
            <a href="index.php" class="brand-logo"><span class="logo-text">COMBO</span></a>
            <nav><ul class="nav-links">
                <li><a href="logout.php" class="nav-link" style="color:#DC2626;">Logout</a></li>
            </ul></nav>
        </div>
    </header>

    <main class="dashboard-layout">
        <?php if ($flash): ?>
            <div class="flash-alert <?= $flash['type'] === 'success' ? 'flash-success' : 'flash-error' ?>">
                <?= clean_output($flash['text']) ?>
            </div>
        <?php endif; ?>

        <section class="dash-welcome-card">
            <div class="dash-user-info">
                <div class="dash-avatar"><?= $initials ?></div>
                <div class="dash-greeting">
                    <h1>Delivery Panel — <?= clean_output($user['full_name']) ?></h1>
                    <p>Your Assigned Orders</p>
                    <span class="dash-user-badge">DELIVERY DASHBOARD</span>
                </div>
            </div>
        </section>

        <!-- Assigned Orders for Delivery Man -->
        <section class="dash-panel">
            <div class="dash-panel-header">
                <h2 class="dash-panel-title">🚚 My Assigned Deliveries</h2>
            </div>
            <div style="overflow-x: auto">
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Delivery Address</th>
                            <th>Current Status</th>
                            <th>Update Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($orders) === 0): ?>
                            <tr><td colspan="5" style="text-align:center; padding:20px; color:#71717A;">You have no assigned deliveries yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($orders as $o): ?>
                            <tr>
                                <td><strong>#<?= clean_output($o['order_code']) ?></strong></td>
                                <td>
                                    <strong><?= clean_output($o['customer_name']) ?></strong><br>
                                    <small><?= clean_output($o['customer_phone']) ?></small>
                                </td>
                                <td><?= clean_output($o['customer_address']) ?></td>
                                <td>
                                    <span class="status-badge" style="background:#FEF9C3; color:#854D0E;">
                                        <?= clean_output($o['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="actions/admin_order_status.php" style="display:flex; gap:5px;">
                                        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                        <select name="status" style="padding:5px; border-radius:4px; font-size:12px;">
                                            <option value="Shipped" <?= $o['status'] == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                                            <option value="Delivered" <?= $o['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                                        </select>
                                        <button type="submit" class="crud-btn-primary" style="padding:5px 10px; font-size:12px;">Update</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
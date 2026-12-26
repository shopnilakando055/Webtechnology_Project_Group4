<?php
// =========================================================
// Customer Dashboard: View Orders, Saved Combos & Address
// =========================================================
include "config/db.php";

// Step 1: Check login
if (!isset($_SESSION["user_id"])) {
    set_flash("error", "Please sign in first to open your Customer Dashboard.");
    header("Location: login.php");
    exit();
}

// Step 2: Load logged-in user (send Admin to Admin Dashboard)
$user = get_logged_in_user($conn);
if (!$user) {
    header("Location: logout.php");
    exit();
}

$_SESSION["user_role"] = $user["role"];

// Redirect Admins, Managers, and Delivery Men to their own dashboards
if ($user["role"] === "admin") {
    header("Location: admin_dashboard.php");
    exit();
} elseif ($user["role"] === "manager") {
    header("Location: manager_dashboard.php");
    exit();
} elseif ($user["role"] === "delivery") {
    header("Location: delivery_dashboard.php");
    exit();
}


$flash = get_flash();
$user_id = (int)$user["id"];
$initials = strtoupper(substr($user["full_name"], 0, 2));

// Step 3: Load this customer's orders
$orders = [];
$total_savings = 0;

$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
while ($row = mysqli_fetch_assoc($res)) {
    $orders[] = $row;
    $total_savings += $row["discount_amount"];
}
mysqli_stmt_close($stmt);

// Step 4: Load this customer's saved combos
$saved_combos = [];
$stmt = mysqli_prepare($conn, "SELECT * FROM saved_combos WHERE user_id = ? ORDER BY created_at DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
while ($row = mysqli_fetch_assoc($res)) {
    $saved_combos[] = $row;
}
mysqli_stmt_close($stmt);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Customer Dashboard | COMBO</title>
    <link rel="stylesheet" href="css/dashboard.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
  </head>

  <body>
    <!-- Header -->
    <header class="navbar">
      <div class="nav-container">
        <a href="index.php" class="brand-logo" aria-label="COMBO Homepage">
          <span class="logo-text">COMBO</span>
        </a>

        <nav class="nav-menu">
          <ul class="nav-links">
            <li><a href="index.php" class="nav-link">Shop</a></li>
            <li><a href="index.php#builder" class="nav-link">Bundle Builder</a></li>
            <li><a href="dashboard.php" class="nav-link active-pill">Customer Dashboard</a></li>
          </ul>
        </nav>

        <div class="nav-actions">
          <a href="index.php" class="icon-btn" title="Back to Store">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            </svg>
          </a>
          <a href="logout.php" class="btn-dash-logout" style="color: #18181b; border: 1px solid #e7e5e4; padding: 8px 16px">
            Sign Out
          </a>
        </div>
      </div>
    </header>

    <!-- Main Customer Dashboard -->
    <main class="dashboard-layout">
      <?php if ($flash): ?>
        <div class="flash-alert <?php echo $flash['type'] === 'success' ? 'flash-success' : 'flash-error'; ?>">
          <?php echo clean_output($flash['text']); ?>
        </div>
      <?php endif; ?>

      <!-- 1. Welcome Banner -->
      <section class="dash-welcome-card">
        <div class="dash-user-info">
          <div class="dash-avatar"><?php echo clean_output($initials); ?></div>
          <div class="dash-greeting">
            <h1>Welcome back, <?php echo clean_output($user['full_name']); ?>!</h1>
            <p>
              <?php echo clean_output($user['email']); ?>
              <?php if (!empty($user['city'])): ?>
                &bull; <?php echo clean_output($user['city']); ?>
              <?php endif; ?>
            </p>
            <span class="dash-user-badge">CUSTOMER DASHBOARD</span>
          </div>
        </div>
      </section>

      <!-- 2. Customer Stats Grid -->
      <section class="dash-stats-grid">
        <div class="stat-card">
          <div class="stat-icon">📦</div>
          <div class="stat-data">
            <h3><?php echo count($orders); ?></h3>
            <p>My Bundle Orders</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">💰</div>
          <div class="stat-data">
            <h3>৳ <?php echo number_format((int)round($total_savings)); ?></h3>
            <p>Total Bundle Savings</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">🎨</div>
          <div class="stat-data">
            <h3><?php echo count($saved_combos); ?></h3>
            <p>Saved Combos</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">🌟</div>
          <div class="stat-data">
            <h3>8% Tier</h3>
            <p>Full Combo Discount</p>
          </div>
        </div>
      </section>

      <!-- 3. Orders & Saved Combos Grid -->
      <div class="dash-content-grid">
        <!-- Left Panel: My Bundle Orders -->
        <section class="dash-panel">
          <div class="dash-panel-header">
            <h2 class="dash-panel-title">My Bundle Orders</h2>
            <span style="font-size: 14px; color: #71717a">Order Status Tracking</span>
          </div>

          <div style="overflow-x: auto">
            <table class="order-table">
              <thead>
                <tr>
                  <th>Review</th>
                  <th>Order ID</th>
                  <th>Bundle Set</th>
                  <th>Details</th>
                  <th>Total</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($orders) === 0): ?>
                  <tr>
                    <td colspan="6" style="text-align: center; padding: 24px; color: #71717a">
                      You have not placed any orders yet. Visit the <a href="index.php#builder" style="color: #6b1426; font-weight: 700">Bundle Builder</a> to place an order.
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($orders as $ord): ?>
                    <?php
                      $st = strtolower($ord['status']);
                      $badge_class = 'processing';
                      if ($st === 'delivered') $badge_class = 'delivered';
                      elseif ($st === 'shipped') $badge_class = 'shipped';
                      elseif ($st === 'cancelled') $badge_class = 'cancelled';
                    ?>
                    <tr>
                      <!-- Review Button Column -->
                      <td>
                        <?php if ($st === 'delivered'): ?>
                            <button type="button" class="btn-reorder" onclick="openReviewModal(<?php echo (int)$ord['id']; ?>, <?php echo (int)$ord['user_id']; ?>)">
                                ⭐ Review
                            </button>
                        <?php else: ?>
                            <span style="font-size: 11px; color: #A1A1AA; display: inline-block; padding: 4px 8px; background: #F4F4F5; border-radius: 6px;">
                                🔒 Locked
                            </span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <span class="order-id-badge">#<?php echo clean_output($ord['order_code']); ?></span>
                      </td>
                      <td>
                        <strong><?php echo clean_output($ord['bundle_tier']); ?></strong>
                      </td>
                      <td>
                        <?php echo clean_output($ord['items_summary']); ?>
                        <br />
                        <span style="font-size: 12px; color: #71717a">
                          Size: <?php echo clean_output($ord['size']); ?> |
                          Qty: <?php echo (int)$ord['quantity']; ?> |
                          Date: <?php echo date('d M Y', strtotime($ord['created_at'])); ?>
                        </span>
                      </td>
                      <td>
                        <strong>৳ <?php echo number_format((int)round((float)$ord['total_amount'])); ?></strong>
                        <?php if ((float)$ord['discount_amount'] > 0): ?>
                          <br />
                          <span style="font-size: 12px; color: #15803d">
                            Saved ৳ <?php echo number_format((int)round((float)$ord['discount_amount'])); ?>
                          </span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <span class="status-badge <?php echo $badge_class; ?>">
                          <?php echo clean_output($ord['status']); ?>
                        </span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Right Panel: Saved Combos & Shipping Address -->
        <section class="dash-panel">
          <div class="dash-panel-header">
            <h2 class="dash-panel-title">Saved Combos</h2>
            <a href="index.php#builder" style="font-size: 14px; color: #6b1426; font-weight: 700">Shop &rarr;</a>
          </div>

          <div style="display: flex; flex-direction: column; gap: 14px">
            <?php if (count($saved_combos) === 0): ?>
              <div class="saved-combo-item">
                <p class="saved-combo-details">
                  No saved combos yet. Place an order from the shop to save your combo here for 1-click reorder.
                </p>
              </div>
            <?php else: ?>
              <?php foreach ($saved_combos as $combo): ?>
                <div class="saved-combo-item">
                  <div class="saved-combo-header">
                    <h4><?php echo clean_output($combo['combo_name']); ?></h4>
                    <span style="font-size: 12px; font-weight: 700; color: #6b1426">
                      <?php echo clean_output($combo['discount_label']); ?>
                    </span>
                  </div>
                  <p class="saved-combo-details"><?php echo clean_output($combo['details']); ?></p>
                  <div class="saved-combo-footer">
                    <span class="saved-combo-price">
                      ৳ <?php echo number_format((int)round((float)$combo['total_price'])); ?>
                    </span>
                    <div style="display: flex; align-items: center; gap: 8px">
                      <form method="POST" action="actions/combo_action.php" style="display: inline" onsubmit="return confirm('Place a new order for this combo?');">
                        <input type="hidden" name="action" value="reorder_combo" />
                        <input type="hidden" name="combo_id" value="<?php echo (int)$combo['id']; ?>" />
                        <button type="submit" class="btn-reorder">Order Again</button>
                      </form>
                      <form method="POST" action="actions/combo_action.php" style="display: inline" onsubmit="return confirm('Remove this saved combo?');">
                        <input type="hidden" name="action" value="delete_combo" />
                        <input type="hidden" name="combo_id" value="<?php echo (int)$combo['id']; ?>" />
                        <button type="submit" class="btn-mini-delete" title="Remove">✕</button>
                      </form>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>

          <!-- Shipping Details Update Form -->
          <div style="padding: 16px; background-color: #fafaf9; border-radius: 10px; border: 1px solid #e7e5e4; margin-top: 10px">
            <h4 style="font-size: 15px; font-weight: 700; margin-bottom: 10px">My Shipping Address</h4>
            <form method="POST" action="actions/profile_update.php" style="display: flex; flex-direction: column; gap: 10px">
              <input type="text" name="phone" class="crud-input" placeholder="Enter your phone number" value="<?php echo clean_output($user['phone']); ?>" required />
              <input type="text" name="city" class="crud-input" placeholder="Enter your city" value="<?php echo clean_output($user['city']); ?>" required />
              <input type="text" name="address" class="crud-input" placeholder="Enter your full delivery address" value="<?php echo clean_output($user['address']); ?>" required />
              <button type="submit" class="crud-btn-primary" style="padding: 9px 14px; font-size: 14px">
                Save Delivery Info
              </button>
            </form>
          </div>
        </section>
      </div>
    </main>

    <!-- Review Modal (Popup) -->
    <div id="reviewModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
        <div style="background:#fff; padding:30px; border-radius:12px; width:400px; max-width:90%;">
            <h2 style="margin-bottom:15px; color:#6B1426;">Give Your Review</h2>
            <form method="POST" action="actions/add_review.php">
                <input type="hidden" name="order_id" id="review_order_id">
                <input type="hidden" name="product_id" id="review_product_id" value="1"> 
                
                <div style="margin-bottom:15px;">
                    <label style="font-weight:700;">Rating (1-5 Stars)</label>
                    <select name="rating" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; margin-top:5px;">
                        <option value="5">⭐⭐⭐⭐⭐ (5 - Excellent)</option>
                        <option value="4">⭐⭐⭐⭐ (4 - Good)</option>
                        <option value="3">⭐⭐⭐ (3 - Average)</option>
                        <option value="2">⭐⭐ (2 - Poor)</option>
                        <option value="1">⭐ (1 - Terrible)</option>
                    </select>
                </div>
                <div style="margin-bottom:15px;">
                    <label style="font-weight:700;">Your Comment</label>
                    <textarea name="comment" rows="3" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; margin-top:5px;"></textarea>
                </div>
                <div style="display:flex; gap:10px;">
                    <button type="submit" class="crud-btn-primary" style="flex:1;">Submit Review</button>
                    <button type="button" class="btn btn-secondary" onclick="closeReviewModal()" style="flex:1; background:#eee; border:1px solid #ccc; border-radius:8px; cursor:pointer;">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openReviewModal(orderId, userId) {
            document.getElementById('review_order_id').value = orderId;
            document.getElementById('reviewModal').style.display = 'flex';
        }
        function closeReviewModal() {
            document.getElementById('reviewModal').style.display = 'none';
        }
    </script>
  </body>
</html>
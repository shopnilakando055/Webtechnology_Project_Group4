<?php
// =========================================================
// Home Page & Interactive Bundle Builder
// =========================================================
include "config/db.php";

// Step 1: Load active Shirt, T-shirt, and Pant variations from MySQL
$shirts = [];
$tshirts = [];
$pants = [];

if ($conn) {
    $res = mysqli_query($conn, "SELECT * FROM products WHERE stock_status != 'Out of Stock' ORDER BY id ASC");
    while ($row = mysqli_fetch_assoc($res)) {
        if ($row["category"] === "Shirt") {
            $shirts[] = $row;
        } elseif ($row["category"] === "T-shirt") {
            $tshirts[] = $row;
        } elseif ($row["category"] === "Pant") {
            $pants[] = $row;
        }
    }
}

// Fallback item if a category has no active products
if (count($shirts) === 0) {
    $shirts[] = ["name" => "Shirt", "price" => 1250, "color" => "Maroon", "color_hex" => "#6B1426", "image_path" => "assets/images/shirt-maroon.jpg"];
}
if (count($tshirts) === 0) {
    $tshirts[] = ["name" => "T-shirt", "price" => 750, "color" => "White", "color_hex" => "#FFFFFF", "image_path" => "assets/images/tshirt-white.jpg"];
}
if (count($pants) === 0) {
    $pants[] = ["name" => "Pant", "price" => 1250, "color" => "Maroon", "color_hex" => "#6B1426", "image_path" => "assets/images/pant-maroon.jpg"];
}

$variants = ["shirt" => $shirts, "tshirt" => $tshirts, "pant" => $pants];
$display_sizes = ["S", "M", "L", "XL", "XXL"];
$default_size = "M";

// Step 2: Calculate default Full Combo price (8% OFF)
$first_shirt = $shirts[0];
$first_tshirt = $tshirts[0];
$first_pant = $pants[0];

$shirt_price = (int)round($first_shirt["price"]);
$tshirt_price = (int)round($first_tshirt["price"]);
$pant_price = (int)round($first_pant["price"]);

$initial_original = $shirt_price + $tshirt_price + $pant_price;
$initial_discount = (int)round(($initial_original * 8) / 100);
$initial_final = $initial_original - $initial_discount;

// Step 3: Cart badge count and Dashboard link based on login role
$cart_count = isset($_SESSION["cart"]) ? count($_SESSION["cart"]) : 0;

$dashboard_url = "login.php";
$dashboard_label = "Dashboard";
if (isset($_SESSION["user_id"])) {
    if ($_SESSION["user_role"] === "admin") {
        $dashboard_url = "admin_dashboard.php";
        $dashboard_label = "Admin Dashboard";
    } else {
        $dashboard_url = "dashboard.php";
        $dashboard_label = "Dashboard";
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dynamic Product Bundle Management System | COMBO</title>
    <link rel="stylesheet" href="css/style.css" />
    <!-- Google Fonts: Open Sans (Sans-Serif) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <!-- Top Announcement Bar -->
    <aside class="announcement-bar" aria-label="Special Offers">
      <p>
        Grand Offer: Build a <strong>Full Combo</strong> &amp; get
        <strong>8% Instant Discount</strong> + Free Shipping!
      </p>
    </aside>

    <!-- 1. Top Navigation Bar -->
    <header class="navbar" id="topNav">
      <div class="nav-container">
        <a href="#home" class="brand-logo" aria-label="COMBO Homepage">
          <span class="logo-text">COMBO</span>
        </a>

        <nav class="nav-menu" aria-label="Main Navigation">
          <ul class="nav-links">
            <li><a href="#home" class="nav-link active-pill">Home</a></li>
            <li><a href="#builder" class="nav-link">Combos</a></li>
            <li>
              <a href="<?php echo $dashboard_url; ?>" class="nav-link" id="navDashboardLink">
                <?php echo $dashboard_label; ?>
              </a>
            </li>
          </ul>
        </nav>

        <!-- Cart Button Only -->
        <div class="nav-actions">
          <button class="icon-btn cart-btn" id="openCartBtn" aria-label="Shopping Cart" title="Cart">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
              <line x1="3" y1="6" x2="21" y2="6"></line>
              <path d="M16 10a4 4 0 0 1-8 0"></path>
            </svg>
            <span class="cart-badge" id="cartCount"><?php echo $cart_count; ?></span>
          </button>
        </div>
      </div>
    </header>

    <!-- Hero Banner -->
    <section class="hero-section" id="home">
      <div class="hero-container">
        <div class="hero-content">
          <span class="hero-eyebrow">Smart Fashion E-Commerce</span>
          <h1 class="hero-title">
            Dynamic Product Bundle <br /><span>Management System</span>
          </h1>
          <p class="hero-description">
            Build your custom clothing combo by selecting your favorite shirt,
            t-shirt, and pants. Personalize your exact size, color swatches, and
            sleeve lengths with automated real-time discount calculations!
          </p>
          <div class="hero-actions">
            <a href="#builder" class="btn-hero-primary">
              <span>Customize Your Combo Now</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <polyline points="19 12 12 19 5 12"></polyline>
              </svg>
            </a>
          </div>
        </div>

        <div class="hero-features-strip">
          <div class="feature-item">
            <div class="feature-icon">✨</div>
            <div class="feature-text">
              <h4>Tiered Discounts</h4>
              <p>Save up to 8% automatically</p>
            </div>
          </div>
          <div class="feature-item">
            <div class="feature-icon">🎨</div>
            <div class="feature-text">
              <h4>Color &amp; Size Custom</h4>
              <p>Live swatches per product</p>
            </div>
          </div>
          <div class="feature-item">
            <div class="feature-icon">⚡</div>
            <div class="feature-text">
              <h4>Instant Calculation</h4>
              <p>Zero delay pricing engine</p>
            </div>
          </div>
          <div class="feature-item">
            <div class="feature-icon">📦</div>
            <div class="feature-text">
              <h4>Express Shipping</h4>
              <p>Fast doorstep delivery</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. Main Product Showcase & Dynamic Bundle Configurator -->
    <main class="main-content" id="builder">
      <div class="section-title-wrap">
        <span class="section-tag">Interactive Bundle Builder</span>
        <h2 class="section-heading">Design Your Perfect Outfit Set</h2>
      </div>

      <div class="bundle-layout-container">
        <!-- LEFT COLUMN: Product Visual Gallery -->
        <section class="gallery-section" aria-label="Product Media Gallery">
          <div class="thumbnails-rail">
            <button class="thumb-btn active" data-img="assets/images/model-main.jpg" aria-label="View Angle 1">
              <img src="assets/images/thumb-1.jpg" alt="Model Seated Angle" />
            </button>
            <button class="thumb-btn" data-img="assets/images/thumb-2.jpg" aria-label="View Angle 2">
              <img src="assets/images/thumb-2.jpg" alt="Model Standing Angle" />
            </button>
            <button class="thumb-btn" data-img="assets/images/thumb-3.jpg" aria-label="View Angle 3">
              <img src="assets/images/thumb-3.jpg" alt="Model Back Angle" />
            </button>
            <button class="thumb-btn" data-img="assets/images/thumb-4.jpg" aria-label="View Angle 4">
              <img src="assets/images/thumb-4.jpg" alt="Items Flatlay Angle" />
            </button>
          </div>

          <div class="featured-image-container">
            <img id="mainFeaturedImg" src="assets/images/model-main.jpg" alt="Men's Outfit Combo featured view" class="featured-img" />
          </div>
        </section>

        <!-- RIGHT COLUMN: Interactive Bundle Configurator (Synced with MySQL Products) -->
        <section class="configurator-section" aria-label="Product Bundle Configurator">
          <div class="bundle-header">
            <h1 class="product-title">Men's Outfit Combo</h1>
            <p class="product-subtitle">Build your perfect set – Shirt, T-shirt &amp; Pant.</p>
          </div>

          <!-- 1. Bundle Package Tiers -->
          <div class="bundle-tiers-group" role="radiogroup" aria-label="Select Bundle Tier">
            <label class="tier-pill active" id="tierFullComboLabel">
              <input type="radio" name="bundleTier" value="fullCombo" checked class="tier-radio" />
              <span class="custom-radio-check">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
              </span>
              <span class="tier-name">Full Combo</span>
              <span class="tier-tag-pill">Best Value</span>
            </label>

            <label class="tier-pill" id="tierAny2Label">
              <input type="radio" name="bundleTier" value="any2" class="tier-radio" />
              <span class="custom-radio-check"></span>
              <span class="tier-name">Any 2 Items</span>
            </label>

            <label class="tier-pill" id="tierSingleLabel">
              <input type="radio" name="bundleTier" value="single" class="tier-radio" />
              <span class="custom-radio-check"></span>
              <span class="tier-name">Single Item</span>
            </label>
          </div>

          <!-- 2. Dynamic Product Items List from MySQL -->
          <div class="bundle-items-list" id="bundleItemsList">
            <!-- ITEM 1: Shirt -->
            <article class="bundle-item-card selected" id="itemCardShirt" data-product-id="shirt">
              <div class="item-card-main">
                <label class="item-checkbox-wrapper" title="Include Shirt in bundle">
                  <input type="checkbox" class="item-checkbox" id="checkShirt" checked />
                  <span class="custom-checkbox"></span>
                </label>

                <div class="item-preview-img-box">
                  <img src="<?php echo clean_output($first_shirt['image_path']); ?>" alt="Shirt preview" id="previewImgShirt" />
                </div>

                <div class="item-meta">
                  <h3 class="item-title">Shirt</h3>
                  <span class="item-price-tag">৳ <span id="priceValShirt"><?php echo number_format($shirt_price); ?></span></span>
                </div>

                <div class="swatches-container" aria-label="Shirt Color Swatches">
                  <?php foreach ($variants['shirt'] as $idx => $v): ?>
                    <?php
                      $hex = !empty($v['color_hex']) ? $v['color_hex'] : '#6B1426';
                      $border_style = (strtolower($hex) === '#ffffff' || strtolower($hex) === '#f5efe6') ? 'border: 1px solid #d1d5db;' : '';
                    ?>
                    <button
                      type="button"
                      class="swatch-btn <?php echo $idx === 0 ? 'active' : ''; ?>"
                      data-product="shirt"
                      data-color="<?php echo clean_output($v['color']); ?>"
                      data-price="<?php echo (int)round((float)$v['price']); ?>"
                      data-img="<?php echo clean_output($v['image_path']); ?>"
                      style="background-color: <?php echo clean_output($hex); ?>; <?php echo $border_style; ?>"
                      title="<?php echo clean_output($v['name']); ?> (৳ <?php echo number_format((int)round((float)$v['price'])); ?>)"
                    ></button>
                  <?php endforeach; ?>
                </div>
              </div>
            </article>

            <!-- ITEM 2: T-shirt -->
            <article class="bundle-item-card selected" id="itemCardTshirt" data-product-id="tshirt">
              <div class="item-card-main">
                <label class="item-checkbox-wrapper" title="Include T-shirt in bundle">
                  <input type="checkbox" class="item-checkbox" id="checkTshirt" checked />
                  <span class="custom-checkbox"></span>
                </label>

                <div class="item-preview-img-box">
                  <img src="<?php echo clean_output($first_tshirt['image_path']); ?>" alt="T-shirt preview" id="previewImgTshirt" />
                </div>

                <div class="item-meta">
                  <h3 class="item-title">T-shirt</h3>
                  <span class="item-price-tag">৳ <span id="priceValTshirt"><?php echo number_format($tshirt_price); ?></span></span>
                </div>

                <div class="swatches-container" aria-label="T-shirt Color Swatches">
                  <?php foreach ($variants['tshirt'] as $idx => $v): ?>
                    <?php
                      $hex = !empty($v['color_hex']) ? $v['color_hex'] : '#FFFFFF';
                      $border_style = (strtolower($hex) === '#ffffff' || strtolower($hex) === '#f5efe6') ? 'border: 1px solid #d1d5db;' : '';
                    ?>
                    <button
                      type="button"
                      class="swatch-btn <?php echo $idx === 0 ? 'active' : ''; ?>"
                      data-product="tshirt"
                      data-color="<?php echo clean_output($v['color']); ?>"
                      data-price="<?php echo (int)round((float)$v['price']); ?>"
                      data-img="<?php echo clean_output($v['image_path']); ?>"
                      style="background-color: <?php echo clean_output($hex); ?>; <?php echo $border_style; ?>"
                      title="<?php echo clean_output($v['name']); ?> (৳ <?php echo number_format((int)round((float)$v['price'])); ?>)"
                    ></button>
                  <?php endforeach; ?>
                </div>
              </div>
            </article>

            <!-- ITEM 3: Pant -->
            <article class="bundle-item-card selected" id="itemCardPant" data-product-id="pant">
              <div class="item-card-main">
                <label class="item-checkbox-wrapper" title="Include Pant in bundle">
                  <input type="checkbox" class="item-checkbox" id="checkPant" checked />
                  <span class="custom-checkbox"></span>
                </label>

                <div class="item-preview-img-box">
                  <img src="<?php echo clean_output($first_pant['image_path']); ?>" alt="Pant preview" id="previewImgPant" />
                </div>

                <div class="item-meta">
                  <h3 class="item-title">Pant</h3>
                  <span class="item-price-tag">৳ <span id="priceValPant"><?php echo number_format($pant_price); ?></span></span>
                </div>

                <div class="swatches-container" aria-label="Pant Color Swatches">
                  <?php foreach ($variants['pant'] as $idx => $v): ?>
                    <?php
                      $hex = !empty($v['color_hex']) ? $v['color_hex'] : '#6B1426';
                      $border_style = (strtolower($hex) === '#ffffff' || strtolower($hex) === '#f5efe6') ? 'border: 1px solid #d1d5db;' : '';
                    ?>
                    <button
                      type="button"
                      class="swatch-btn <?php echo $idx === 0 ? 'active' : ''; ?>"
                      data-product="pant"
                      data-color="<?php echo clean_output($v['color']); ?>"
                      data-price="<?php echo (int)round((float)$v['price']); ?>"
                      data-img="<?php echo clean_output($v['image_path']); ?>"
                      style="background-color: <?php echo clean_output($hex); ?>; <?php echo $border_style; ?>"
                      title="<?php echo clean_output($v['name']); ?> (৳ <?php echo number_format((int)round((float)$v['price'])); ?>)"
                    ></button>
                  <?php endforeach; ?>
                </div>
              </div>
            </article>
          </div>

          <!-- 3. Size Selection Section (Synced from MySQL) -->
          <div class="size-selection-group">
            <div class="size-header">
              <label class="size-label">Select Size</label>
              <a href="#builder" class="size-guide-link" id="sizeGuideBtn">Size Guide</a>
            </div>
            <div class="size-chips-container" role="radiogroup" aria-label="Size Options">
              <?php foreach ($display_sizes as $sz): ?>
                <button
                  type="button"
                  class="size-chip <?php echo $sz === $default_size ? 'active' : ''; ?>"
                  data-size="<?php echo clean_output($sz); ?>"
                >
                  <?php echo clean_output($sz); ?>
                </button>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- 4. Dynamic Pricing & Cart Actions Bar -->
          <div class="bundle-action-bar">
            <div class="pricing-display">
              <div class="price-main">
                <span class="currency-symbol">৳</span>
                <span class="current-price" id="discountedPrice"><?php echo number_format($initial_final); ?></span>
              </div>
              <div class="price-comparison">
                <span class="original-price" id="originalPrice">৳ <?php echo number_format($initial_original); ?></span>
                <span class="badge-discount" id="discountBadge">8% OFF</span>
              </div>
            </div>

            <div class="actions-wrapper">
              <div class="quantity-stepper">
                <button type="button" class="qty-btn" id="qtyMinus" aria-label="Decrease quantity">−</button>
                <span class="qty-value" id="qtyVal">1</span>
                <button type="button" class="qty-btn" id="qtyPlus" aria-label="Increase quantity">+</button>
              </div>

              <button type="button" class="btn-add-to-cart" id="addToCartBtn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                  <line x1="3" y1="6" x2="21" y2="6"></line>
                  <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
                <span>Add to Cart</span>
              </button>
            </div>
          </div>
        </section>
      </div>
    </main>

    <!-- 3. Why Choose Us -->
    <section class="features-section" id="why-us">
      <div class="section-container">
        <div class="features-grid">
          <div class="feature-box">
            <div class="feature-box-icon">🎯</div>
            <h3>Precision Bundling</h3>
            <p>Mix and match shirt, tee, and pant variants freely without size or color lock-in.</p>
          </div>
          <div class="feature-box">
            <div class="feature-box-icon">💸</div>
            <h3>Automatic Discounts</h3>
            <p>Predefined discount rules apply instantly to your cart when bundles are formed.</p>
          </div>
          <div class="feature-box">
            <div class="feature-box-icon">🌿</div>
            <h3>100% Premium Cotton</h3>
            <p>Breathable, durable, and crafted for maximum everyday comfort in all seasons.</p>
          </div>
          <div class="feature-box">
            <div class="feature-box-icon">🔄</div>
            <h3>7-Day Free Returns</h3>
            <p>Hassle-free size exchange and easy returns if the fit isn't 100% perfect.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. Footer -->
    <footer class="footer">
      <div class="footer-container">
        <span class="footer-logo">COMBO</span>
        <ul class="footer-links">
          <li><a href="#home">Home</a></li>
          <li><a href="#builder">Combos</a></li>
          <li><a href="#why-us">Features</a></li>
          <li><a href="<?php echo $dashboard_url; ?>"><?php echo $dashboard_label; ?></a></li>
        </ul>
        <p class="footer-copy">&copy; 2026 COMBO - Dynamic Product Bundle Management System. All rights reserved.</p>
      </div>
    </footer>

    <!-- 5. Cart Drawer -->
    <div class="cart-drawer-overlay" id="cartOverlay"></div>
    <aside class="cart-drawer" id="cartDrawer" aria-label="Shopping Cart Drawer">
      <div class="cart-drawer-header">
        <h2 class="cart-title">Your Bundle Cart</h2>
        <button type="button" class="cart-close-btn" id="closeCartBtn" aria-label="Close cart drawer">✕</button>
      </div>

      <div class="cart-drawer-body" id="cartItemsContainer">
        <div class="cart-empty-message" id="cartEmptyMsg">
          <p>Your bundle cart is currently empty.</p>
          <p class="empty-sub">Configure your custom combo and click "Add to Cart".</p>
        </div>
      </div>

      <div class="cart-drawer-footer" id="cartDrawerFooter">
        <div class="cart-summary-line">
          <span>Subtotal:</span>
          <span id="cartSubtotal">৳ 0</span>
        </div>
        <div class="cart-summary-line discount-line">
          <span>Bundle Savings:</span>
          <span id="cartDiscount">- ৳ 0</span>
        </div>
        <div class="cart-summary-line grand-total-line">
          <span>Total Amount:</span>
          <span id="cartGrandTotal">৳ 0</span>
        </div>
        <button type="button" class="btn-checkout" id="checkoutBtn">Proceed to Checkout</button>
      </div>
    </aside>

    <!-- Pass Initial MySQL Product Config to JS -->
    <script>
      window.BUNDLE_CONFIG = {
        shirtPrice: <?php echo (int)$shirt_price; ?>,
        tshirtPrice: <?php echo (int)$tshirt_price; ?>,
        pantPrice: <?php echo (int)$pant_price; ?>,
        shirtColor: <?php echo json_encode($first_shirt['color']); ?>,
        tshirtColor: <?php echo json_encode($first_tshirt['color']); ?>,
        pantColor: <?php echo json_encode($first_pant['color']); ?>,
        defaultSize: <?php echo json_encode($default_size); ?>
      };
    </script>
    <script src="js/script.js"></script>
  </body>
</html>

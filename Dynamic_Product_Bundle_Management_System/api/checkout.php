<?php
// =========================================================
// Checkout API: Save Customer Cart Orders into MySQL
// =========================================================
include "../config/db.php";

header("Content-Type: application/json");

// Step 1: Must be logged in
if (!isset($_SESSION["user_id"])) {
    echo json_encode([
        "success" => false,
        "requireLogin" => true,
        "message" => "Please sign in as a Customer first to place an order."
    ]);
    exit();
}

// Step 2: Only Customer accounts can place orders
if ($_SESSION["user_role"] === "admin") {
    echo json_encode([
        "success" => false,
        "message" => "Admin account cannot place orders. Please sign in as a Customer."
    ]);
    exit();
}

// Step 3: Check cart is not empty
if (!isset($_SESSION["cart"]) || count($_SESSION["cart"]) === 0) {
    echo json_encode([
        "success" => false,
        "message" => "Your cart is empty! Build a combo first."
    ]);
    exit();
}

$user_id = (int)$_SESSION["user_id"];
$order_codes = [];

// Step 4: Prepare SQL statements for orders and saved_combos
$order_sql = "INSERT INTO orders (order_code, user_id, bundle_tier, items_summary, size, quantity, subtotal, discount_amount, total_amount, status)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Processing')";
$order_stmt = mysqli_prepare($conn, $order_sql);

$combo_sql = "INSERT INTO saved_combos (user_id, combo_name, discount_label, details, total_price)
              VALUES (?, ?, ?, ?, ?)";
$combo_stmt = mysqli_prepare($conn, $combo_sql);

// Step 5: Save every bundle from cart into MySQL
foreach ($_SESSION["cart"] as $item) {
    $order_code = "ORD-" . rand(1000, 9999);
    $tier_name = $item["tierName"];
    $items_summary = $item["itemsSummary"];
    $size = $item["size"];
    $quantity = (int)$item["quantity"];
    $subtotal = (float)$item["originalTotal"];
    $discount_amount = (float)$item["discountAmount"];
    $final_price = (float)$item["finalPrice"];
    $discount_label = $item["discountLabel"];

    mysqli_stmt_bind_param($order_stmt, "sisssiddd", $order_code, $user_id, $tier_name, $items_summary, $size, $quantity, $subtotal, $discount_amount, $final_price);
    mysqli_stmt_execute($order_stmt);
    $order_codes[] = $order_code;

    // Also save into customer's Saved Combos
    $combo_name = "Custom Combo (" . $size . ")";
    $combo_details = $items_summary . " • Size: " . $size;
    mysqli_stmt_bind_param($combo_stmt, "isssd", $user_id, $combo_name, $discount_label, $combo_details, $final_price);
    mysqli_stmt_execute($combo_stmt);
}

mysqli_stmt_close($order_stmt);
mysqli_stmt_close($combo_stmt);

// Step 6: Clear cart and reply success
$_SESSION["cart"] = [];

echo json_encode([
    "success" => true,
    "message" => "Order placed successfully! Order ID: " . implode(", ", $order_codes)
]);

<?php
// =========================================================
// Cart API: Add, Remove, and Show Bundle Cart (PHP Session)
// =========================================================
include "../config/db.php";

header("Content-Type: application/json");

// Make sure session cart array exists
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

// Helper: Find a product's price from MySQL by category & color
function get_product_price($conn, $category, $color, $default_price)
{
    if (!$conn) return $default_price;

    $stmt = mysqli_prepare($conn, "SELECT price FROM products WHERE category = ? AND color = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "ss", $category, $color);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($row) {
        return (int)round($row["price"]);
    }
    return $default_price;
}

// Helper: Calculate cart totals and return JSON response
function send_cart_json()
{
    $items = array_values($_SESSION["cart"]);
    $subtotal = 0;
    $discount_total = 0;
    $grand_total = 0;

    foreach ($items as $item) {
        $subtotal += $item["originalTotal"];
        $discount_total += $item["discountAmount"];
        $grand_total += $item["finalPrice"];
    }

    echo json_encode([
        "success" => true,
        "items" => $items,
        "count" => count($items),
        "subtotal" => $subtotal,
        "discountTotal" => $discount_total,
        "grandTotal" => $grand_total
    ]);
    exit();
}

// 1. GET request -> return current cart
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    send_cart_json();
}

// 2. Read JSON data sent from JavaScript fetch()
$data = json_decode(file_get_contents("php://input"), true);
$action = isset($data["action"]) ? $data["action"] : "";

// 3. ADD item to cart
if ($action === "add") {
    $chosen_items = [];
    $unit_price = 0;
    $item_count = 0;

    if (!empty($data["shirt"])) {
        $color = $data["shirtColor"];
        $chosen_items[] = "Shirt (" . $color . ")";
        $unit_price += get_product_price($conn, "Shirt", $color, 1250);
        $item_count++;
    }

    if (!empty($data["tshirt"])) {
        $color = $data["tshirtColor"];
        $chosen_items[] = "T-shirt (" . $color . ")";
        $unit_price += get_product_price($conn, "T-shirt", $color, 750);
        $item_count++;
    }

    if (!empty($data["pant"])) {
        $color = $data["pantColor"];
        $chosen_items[] = "Pant (" . $color . ")";
        $unit_price += get_product_price($conn, "Pant", $color, 1250);
        $item_count++;
    }

    if ($item_count === 0) {
        echo json_encode(["success" => false, "message" => "Please select at least one item."]);
        exit();
    }

    // Tiered Discount: 3 items = 8%, 2 items = 5%, 1 item = 0%
    if ($item_count === 3) {
        $discount_percent = 8;
        $tier_name = "Full Combo (8% OFF)";
        $discount_label = "8% OFF";
    } elseif ($item_count === 2) {
        $discount_percent = 5;
        $tier_name = "Any 2 Items (5% OFF)";
        $discount_label = "5% OFF";
    } else {
        $discount_percent = 0;
        $tier_name = "Single Item";
        $discount_label = "0% OFF";
    }

    $size = isset($data["size"]) ? $data["size"] : "M";
    $quantity = isset($data["quantity"]) ? (int)$data["quantity"] : 1;
    if ($quantity < 1) $quantity = 1;

    $original_total = $unit_price * $quantity;
    $discount_amount = (int)round(($original_total * $discount_percent) / 100);
    $final_price = $original_total - $discount_amount;

    $_SESSION["cart"][] = [
        "tierName" => $tier_name,
        "discountLabel" => $discount_label,
        "itemsSummary" => implode(", ", $chosen_items),
        "size" => $size,
        "quantity" => $quantity,
        "originalTotal" => $original_total,
        "discountAmount" => $discount_amount,
        "finalPrice" => $final_price
    ];

    send_cart_json();
}

// 4. REMOVE item from cart
if ($action === "remove") {
    $index = isset($data["index"]) ? (int)$data["index"] : -1;
    if (isset($_SESSION["cart"][$index])) {
        array_splice($_SESSION["cart"], $index, 1);
    }
    send_cart_json();
}

echo json_encode(["success" => false, "message" => "Invalid action."]);

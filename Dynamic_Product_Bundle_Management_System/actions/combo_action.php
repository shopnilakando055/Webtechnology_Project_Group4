<?php
// =========================================================
// Customer Action: Reorder OR Remove a Saved Combo
// =========================================================
include "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = (int)$_SESSION["user_id"];
    $action = $_POST["action"];
    $combo_id = (int)$_POST["combo_id"];

    // Option 1: Remove saved combo
    if ($action === "delete_combo" && $combo_id > 0) {
        $stmt = mysqli_prepare($conn, "DELETE FROM saved_combos WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $combo_id, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        set_flash("success", "Saved combo removed.");
    }

    // Option 2: Place a new order from saved combo
    if ($action === "reorder_combo" && $combo_id > 0) {
        $find = mysqli_prepare($conn, "SELECT * FROM saved_combos WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($find, "ii", $combo_id, $user_id);
        mysqli_stmt_execute($find);
        $combo = mysqli_fetch_assoc(mysqli_stmt_get_result($find));
        mysqli_stmt_close($find);

        if ($combo) {
            $order_code = "ORD-" . rand(1000, 9999);
            $tier = $combo["combo_name"] . " (" . $combo["discount_label"] . ")";
            $details = $combo["details"];
            $size = "M";
            $qty = 1;
            $total = (float)$combo["total_price"];
            $discount_amt = 0;

            if (strpos($combo["discount_label"], "8%") !== false) {
                $subtotal = round($total / 0.92);
                $discount_amt = $subtotal - $total;
            } elseif (strpos($combo["discount_label"], "5%") !== false) {
                $subtotal = round($total / 0.95);
                $discount_amt = $subtotal - $total;
            } else {
                $subtotal = $total;
            }

            $sql = "INSERT INTO orders (order_code, user_id, bundle_tier, items_summary, size, quantity, subtotal, discount_amount, total_amount, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Processing')";
            $ins = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($ins, "sisssiddd", $order_code, $user_id, $tier, $details, $size, $qty, $subtotal, $discount_amt, $total);
            mysqli_stmt_execute($ins);
            mysqli_stmt_close($ins);

            set_flash("success", "Reorder placed! Order #" . $order_code . " sent to Admin.");
        }
    }
}

header("Location: ../dashboard.php");
exit();

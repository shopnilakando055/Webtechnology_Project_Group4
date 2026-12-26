<?php
// =========================================================
// Action: Update Customer Order Status
// =========================================================
include "../config/db.php";

// Allow Admin, Manager, and Delivery Man
if (!isset($_SESSION["user_id"]) || !in_array($_SESSION["user_role"], ['admin', 'manager', 'delivery'])) {
    set_flash("error", "Unauthorized access.");
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $order_id = (int)$_POST["order_id"];
    $status = trim($_POST["status"]);
    $user_role = $_SESSION["user_role"];

    if ($order_id > 0 && $status !== "") {
        // If delivery man is updating, verify the order is actually assigned to them
        if ($user_role === "delivery") {
            $check_stmt = mysqli_prepare($conn, "SELECT id FROM orders WHERE id = ? AND delivery_man_id = ?");
            mysqli_stmt_bind_param($check_stmt, "ii", $order_id, $_SESSION["user_id"]);
            mysqli_stmt_execute($check_stmt);
            mysqli_stmt_store_result($check_stmt);
            
            if (mysqli_stmt_num_rows($check_stmt) === 0) {
                set_flash("error", "You can only update orders assigned to you.");
                mysqli_stmt_close($check_stmt);
                header("Location: ../delivery_dashboard.php");
                exit();
            }
            mysqli_stmt_close($check_stmt);
        }

        // Update status
        $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $order_id);
        if (mysqli_stmt_execute($stmt)) {
            set_flash("success", "Order status changed to " . $status . ".");
        } else {
            set_flash("error", "Failed to update order status.");
        }
        mysqli_stmt_close($stmt);
    }
}

// Redirect back to the correct dashboard based on role
if ($_SESSION["user_role"] === "admin") {
    header("Location: ../admin_dashboard.php");
} elseif ($_SESSION["user_role"] === "manager") {
    header("Location: ../manager_dashboard.php");
} else {
    header("Location: ../delivery_dashboard.php");
}
exit();
?>
<?php
include "../config/db.php";

// Allow only Admin and Manager
if (!isset($_SESSION["user_id"]) || !in_array($_SESSION["user_role"], ['admin', 'manager'])) {
    set_flash("error", "Unauthorized access.");
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $order_id = (int)$_POST["order_id"];
    $delivery_man_id = $_POST["delivery_man_id"];

    // If empty string is passed, set to NULL (unassigned)
    if ($delivery_man_id === "") {
        $delivery_man_id = null;
    } else {
        $delivery_man_id = (int)$delivery_man_id;
    }

    // Update the order with the assigned delivery man
    $stmt = mysqli_prepare($conn, "UPDATE orders SET delivery_man_id = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $delivery_man_id, $order_id);
    
    if (mysqli_stmt_execute($stmt)) {
        set_flash("success", "Delivery man assigned successfully.");
    } else {
        set_flash("error", "Failed to assign delivery man.");
    }
    mysqli_stmt_close($stmt);
}

// Redirect back to the correct dashboard
if ($_SESSION["user_role"] === "admin") {
    header("Location: ../admin_dashboard.php");
} else {
    header("Location: ../manager_dashboard.php");
}
exit();
?>
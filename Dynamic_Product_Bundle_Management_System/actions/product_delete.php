<?php
// =========================================================
// Admin Action: Delete a Product
// =========================================================
include "../config/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "admin") {
    set_flash("error", "Only Admin can delete products.");
    header("Location: ../dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product_id = (int)$_POST["product_id"];

    if ($product_id > 0) {
        $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $product_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        set_flash("success", "Product deleted successfully.");
    }
}

header("Location: ../admin_dashboard.php#productFormSection");
exit();

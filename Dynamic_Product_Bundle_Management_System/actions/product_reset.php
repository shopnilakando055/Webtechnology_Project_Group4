<?php
// =========================================================
// Admin Action: Reset Product Catalog to 15 Default Items
// =========================================================
include "../config/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "admin") {
    set_flash("error", "Only Admin can reset products.");
    header("Location: ../dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Clear table and re-insert the 15 default products
    mysqli_query($conn, "DELETE FROM products");

    $sql = "INSERT INTO products (name, category, price, color, color_hex, sizes, stock_status, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    $defaults = get_default_products_list();
    foreach ($defaults as $item) {
        mysqli_stmt_bind_param($stmt, "ssdsssss", $item[0], $item[1], $item[2], $item[3], $item[4], $item[5], $item[6], $item[7]);
        mysqli_stmt_execute($stmt);
    }
    mysqli_stmt_close($stmt);

    set_flash("success", "Catalog reset to all 15 default variations.");
}

header("Location: ../admin_dashboard.php#productFormSection");
exit();

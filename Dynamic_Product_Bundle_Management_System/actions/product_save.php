<?php
// =========================================================
// Admin Action: Add New Product OR Update Existing Product
// =========================================================
include "../config/db.php";

// Step 1: Allow only logged-in Admin
if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "admin") {
    set_flash("error", "Only Admin can manage products.");
    header("Location: ../dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../admin_dashboard.php");
    exit();
}

// Step 2: Read form values
$product_id = (int)$_POST["product_id"];
$name = trim($_POST["prodName"]);
$category = trim($_POST["prodCategory"]);
$price = (float)$_POST["prodPrice"];
$color = trim($_POST["prodColor"]);
$color_hex = trim($_POST["prodColorHex"]);
$stock_status = trim($_POST["prodStock"]);
$existing_image = trim($_POST["existing_image"]);

// Join checked sizes into text like "S,M,L,XL,XXL"
if (isset($_POST["prodSizes"]) && is_array($_POST["prodSizes"])) {
    $sizes = implode(",", $_POST["prodSizes"]);
} else {
    $sizes = "S,M,L,XL,XXL";
}

if ($name === "" || $color === "" || $price <= 0) {
    set_flash("error", "Please enter valid Product Name, Color, and Price.");
    header("Location: ../admin_dashboard.php#productFormSection");
    exit();
}

// Step 3: Decide product photo (keep old image or use default image)
if ($existing_image !== "") {
    $image_path = $existing_image;
} else {
    $image_path = get_default_product_image($category, $color);
}

// If admin selected a new image file, validate and save it in assets/uploads/
if (isset($_FILES["prodImage"]) && $_FILES["prodImage"]["error"] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES["prodImage"]["error"] !== UPLOAD_ERR_OK) {
        set_flash("error", "Image upload failed. Please try a smaller JPG or PNG photo.");
        header("Location: ../admin_dashboard.php#productFormSection");
        exit();
    }

    $ext = strtolower(pathinfo($_FILES["prodImage"]["name"], PATHINFO_EXTENSION));
    $allowed = ["jpg", "jpeg", "png", "webp"];

    if (!in_array($ext, $allowed) || @getimagesize($_FILES["prodImage"]["tmp_name"]) === false) {
        set_flash("error", "Only JPG, PNG, or WEBP image files are allowed.");
        header("Location: ../admin_dashboard.php#productFormSection");
        exit();
    }

    $upload_folder = "../assets/uploads/";
    if (!is_dir($upload_folder)) {
        mkdir($upload_folder, 0755, true);
    }

    $new_file = "prod_" . time() . "_" . rand(100, 999) . "." . $ext;
    if (move_uploaded_file($_FILES["prodImage"]["tmp_name"], $upload_folder . $new_file)) {
        $image_path = "assets/uploads/" . $new_file;
    }
}

// Step 4: Save to MySQL (UPDATE if editing, INSERT if adding new)
if ($product_id > 0) {
    $sql = "UPDATE products SET name=?, category=?, price=?, color=?, color_hex=?, sizes=?, stock_status=?, image_path=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssdsssssi", $name, $category, $price, $color, $color_hex, $sizes, $stock_status, $image_path, $product_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    set_flash("success", "Product '" . $name . "' updated successfully!");
} else {
    $sql = "INSERT INTO products (name, category, price, color, color_hex, sizes, stock_status, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssdsssss", $name, $category, $price, $color, $color_hex, $sizes, $stock_status, $image_path);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    set_flash("success", "Product '" . $name . "' uploaded successfully!");
}

header("Location: ../admin_dashboard.php#productFormSection");
exit();

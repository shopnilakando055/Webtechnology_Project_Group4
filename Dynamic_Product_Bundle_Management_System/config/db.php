<?php
// =========================================================
// Database Connection & Simple Helper Functions
// =========================================================

// 1. Start session so login & cart work across all pages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Connect to MySQL database
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "combo_bundle_db";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
$db_error = "";

if (!$conn) {
    $db_error = mysqli_connect_error();
} else {
    mysqli_set_charset($conn, "utf8mb4");
}

// 3. Escape text safely before printing in HTML
function clean_output($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}

// 4. Save a one-time alert message (success or error)
function set_flash($type, $message)
{
    $_SESSION["flash_type"] = $type;
    $_SESSION["flash_text"] = $message;
}

// 5. Read and clear the one-time alert message
function get_flash()
{
    if (isset($_SESSION["flash_text"])) {
        $flash = [
            "type" => $_SESSION["flash_type"],
            "text" => $_SESSION["flash_text"]
        ];
        unset($_SESSION["flash_type"], $_SESSION["flash_text"]);
        return $flash;
    }
    return null;
}

// 6. Get logged-in user details from MySQL
function get_logged_in_user($conn)
{
    if (!$conn || !isset($_SESSION["user_id"])) {
        return null;
    }

    $id = (int)$_SESSION["user_id"];
    $stmt = mysqli_prepare($conn, "SELECT id, full_name, email, phone, city, address, role FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    return $user;
}

// 7. Pick a default photo if admin did not upload a new image
function get_default_product_image($category, $color)
{
    $prefix = "shirt";
    if ($category === "T-shirt") {
        $prefix = "tshirt";
    } elseif ($category === "Pant") {
        $prefix = "pant";
    }

    $color_file = strtolower(str_replace(" ", "", $color));
    $path = "assets/images/" . $prefix . "-" . $color_file . ".jpg";

    if (file_exists(__DIR__ . "/../" . $path)) {
        return $path;
    }

    if ($prefix === "tshirt") return "assets/images/tshirt-white.jpg";
    if ($prefix === "pant") return "assets/images/pant-maroon.jpg";
    return "assets/images/shirt-maroon.jpg";
}

// 8. Default 15 product variations (used by Reset Defaults button)
function get_default_products_list()
{
    return [
        // Shirts
        ["Oxford Shirt - Maroon", "Shirt", 1250, "Maroon", "#6B1426", "S,M,L,XL,XXL", "In Stock", "assets/images/shirt-maroon.jpg"],
        ["Oxford Shirt - Navy", "Shirt", 1250, "Navy", "#1C274C", "S,M,L,XL,XXL", "In Stock", "assets/images/shirt-navy.jpg"],
        ["Oxford Shirt - Olive", "Shirt", 1250, "Olive", "#4A533E", "S,M,L,XL,XXL", "In Stock", "assets/images/shirt-olive.jpg"],
        ["Oxford Shirt - Black", "Shirt", 1250, "Black", "#1F1F1F", "S,M,L,XL,XXL", "In Stock", "assets/images/shirt-black.jpg"],
        ["Oxford Shirt - Beige", "Shirt", 1250, "Beige", "#D9C9B6", "S,M,L,XL,XXL", "In Stock", "assets/images/shirt-beige.jpg"],
        // T-shirts
        ["Crewneck T-Shirt - White", "T-shirt", 750, "White", "#FFFFFF", "S,M,L,XL,XXL", "In Stock", "assets/images/tshirt-white.jpg"],
        ["Crewneck T-Shirt - Black", "T-shirt", 750, "Black", "#181818", "S,M,L,XL,XXL", "In Stock", "assets/images/tshirt-black.jpg"],
        ["Crewneck T-Shirt - Slate Gray", "T-shirt", 750, "Slate Gray", "#71717A", "S,M,L,XL,XXL", "In Stock", "assets/images/tshirt-slategray.jpg"],
        ["Crewneck T-Shirt - Navy", "T-shirt", 750, "Navy", "#1C274C", "S,M,L,XL,XXL", "In Stock", "assets/images/tshirt-navy.jpg"],
        ["Crewneck T-Shirt - Cream", "T-shirt", 750, "Cream", "#F5EFE6", "S,M,L,XL,XXL", "In Stock", "assets/images/tshirt-cream.jpg"],
        // Pants
        ["Chino Pant - Maroon", "Pant", 1250, "Maroon", "#6B1426", "S,M,L,XL,XXL", "In Stock", "assets/images/pant-maroon.jpg"],
        ["Chino Pant - Navy", "Pant", 1250, "Navy", "#1C274C", "S,M,L,XL,XXL", "In Stock", "assets/images/pant-navy.jpg"],
        ["Chino Pant - Black", "Pant", 1250, "Black", "#1F1F1F", "S,M,L,XL,XXL", "In Stock", "assets/images/pant-black.jpg"],
        ["Chino Pant - Olive", "Pant", 1250, "Olive", "#4A533E", "S,M,L,XL,XXL", "In Stock", "assets/images/pant-olive.jpg"],
        ["Chino Pant - Khaki", "Pant", 1250, "Khaki", "#C8B89E", "S,M,L,XL,XXL", "In Stock", "assets/images/pant-khaki.jpg"]
    ];
}

<?php
// =========================================================
// Customer Action: Save Shipping Info (Phone, City, Address)
// =========================================================
include "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = (int)$_SESSION["user_id"];
    $phone = trim($_POST["phone"]);
    $city = trim($_POST["city"]);
    $address = trim($_POST["address"]);

    if ($phone !== "" && $city !== "" && $address !== "") {
        $stmt = mysqli_prepare($conn, "UPDATE users SET phone = ?, city = ?, address = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $phone, $city, $address, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        set_flash("success", "Shipping address saved!");
    } else {
        set_flash("error", "Please fill in phone, city, and address.");
    }
}

header("Location: ../dashboard.php");
exit();

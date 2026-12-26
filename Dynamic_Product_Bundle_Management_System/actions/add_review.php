<?php
include "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id    = (int)$_SESSION["user_id"];
    $order_id   = (int)$_POST["order_id"];
    $product_id = (int)$_POST["product_id"];
    $rating     = (int)$_POST["rating"];
    $comment    = trim($_POST["comment"]);

    // Check if the order is actually Delivered
    $orderCheck = mysqli_prepare($conn, "SELECT status FROM orders WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($orderCheck, "ii", $order_id, $user_id);
    mysqli_stmt_execute($orderCheck);
    $orderData = mysqli_fetch_assoc(mysqli_stmt_get_result($orderCheck));
    mysqli_stmt_close($orderCheck);

    if (!$orderData || strtolower($orderData['status']) !== 'delivered') {
        set_flash("error", "You can only review products after the order is delivered.");
        header("Location: ../dashboard.php");
        exit();
    }

    // Check if already reviewed
    $checkReview = mysqli_prepare($conn, "SELECT id FROM reviews WHERE order_id = ? AND user_id = ?");
    mysqli_stmt_bind_param($checkReview, "ii", $order_id, $user_id);
    mysqli_stmt_execute($checkReview);
    $alreadyReviewed = mysqli_fetch_assoc(mysqli_stmt_get_result($checkReview));
    mysqli_stmt_close($checkReview);

    if ($alreadyReviewed) {
        set_flash("error", "You have already reviewed this order.");
        header("Location: ../dashboard.php");
        exit();
    }

    // Insert Review
    if ($rating >= 1 && $rating <= 5 && $comment !== "") {
        $stmt = mysqli_prepare($conn, "INSERT INTO reviews (product_id, user_id, order_id, rating, comment) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiiis", $product_id, $user_id, $order_id, $rating, $comment);
        if (mysqli_stmt_execute($stmt)) {
            set_flash("success", "Thank you! Your review has been submitted.");
        } else {
            set_flash("error", "Failed to submit review.");
        }
        mysqli_stmt_close($stmt);
    } else {
        set_flash("error", "Please provide a valid rating and comment.");
    }
}

header("Location: ../dashboard.php");
exit();
?>
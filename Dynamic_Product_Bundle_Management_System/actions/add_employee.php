<?php
// =========================================================
// Admin Action: Add New Employee (Manager or Delivery Man)
// =========================================================
include "../config/db.php";

// Allow only Admin
if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "admin") {
    set_flash("error", "Only Admin can add employees.");
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $role = $_POST["role"];

    if ($full_name === "" || $email === "" || strlen($password) < 6 || !in_array($role, ['manager', 'delivery'])) {
        set_flash("error", "Please provide valid details. Password must be at least 6 characters.");
        header("Location: ../admin_dashboard.php");
        exit();
    }

    // Check if email already exists
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    $found = mysqli_fetch_assoc(mysqli_stmt_get_result($check));
    mysqli_stmt_close($check);

    if ($found) {
        set_flash("error", "This email is already registered.");
        header("Location: ../admin_dashboard.php");
        exit();
    }

    // Hash password and insert
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $full_name, $email, $hashed_password, $role);
    
    if (mysqli_stmt_execute($stmt)) {
        set_flash("success", "New " . ucfirst($role) . " added successfully.");
    } else {
        set_flash("error", "Failed to add employee.");
    }
    mysqli_stmt_close($stmt);
}

header("Location: ../admin_dashboard.php");
exit();
?>
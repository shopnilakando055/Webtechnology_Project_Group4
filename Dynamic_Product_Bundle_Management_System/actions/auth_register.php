<?php
// =========================================================
// Handle New Customer Account Registration
// =========================================================
include "../config/db.php";

// Step 1: Allow only POST form submission
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit();
}

// Step 2: Read form inputs
$full_name = trim($_POST["full_name"]);
$email = trim($_POST["email"]);
$password = $_POST["password"];

if ($full_name === "" || $email === "" || strlen($password) < 6) {
    set_flash("error", "Please enter name, email, and a password of at least 6 characters.");
    header("Location: ../login.php?tab=register");
    exit();
}

// Step 3: Check if email already exists
$check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
mysqli_stmt_bind_param($check, "s", $email);
mysqli_stmt_execute($check);
$found = mysqli_fetch_assoc(mysqli_stmt_get_result($check));
mysqli_stmt_close($check);

if ($found) {
    set_flash("error", "This email is already registered. Please sign in.");
    header("Location: ../login.php");
    exit();
}

// Step 4: Hash password and save new customer in MySQL
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$role = "customer";

$stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $full_name, $email, $hashed_password, $role);
mysqli_stmt_execute($stmt);
$new_user_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

// Step 5: Auto-login the new customer
$_SESSION["user_id"] = $new_user_id;
$_SESSION["user_name"] = $full_name;
$_SESSION["user_email"] = $email;
$_SESSION["user_role"] = "customer";

set_flash("success", "Account created successfully! Welcome, " . $full_name . ".");
header("Location: ../dashboard.php");
exit();

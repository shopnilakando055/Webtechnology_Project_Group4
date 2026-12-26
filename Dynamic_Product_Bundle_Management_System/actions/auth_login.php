<?php
// =========================================================
// Handle User Sign In (Admin & Customer)
// =========================================================
include "../config/db.php";

// Step 1: Allow only POST form submission
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit();
}

// Step 2: Read form inputs
$email = trim($_POST["email"]);
$password = $_POST["password"];
$redirect = isset($_POST["redirect"]) ? $_POST["redirect"] : "";

if ($email === "" || $password === "") {
    set_flash("error", "Please enter both email and password.");
    header("Location: ../login.php");
    exit();
}

// Step 3: Search user in MySQL by email
$stmt = mysqli_prepare($conn, "SELECT id, full_name, email, password, role FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Step 4: Verify password
if (!$user || !password_verify($password, $user["password"])) {
    set_flash("error", "Wrong email or password. Please try again.");
    header("Location: ../login.php");
    exit();
}

// Step 5: Save user data into PHP session
$_SESSION["user_id"] = $user["id"];
$_SESSION["user_name"] = $user["full_name"];
$_SESSION["user_email"] = $user["email"];
$_SESSION["user_role"] = $user["role"];

set_flash("success", "Welcome back, " . $user["full_name"] . "!");

// Step 6: Send Admin to Admin Dashboard, Customer to Customer Dashboard
// Step 6: Redirect based on role
if ($user["role"] === "admin") {
    header("Location: ../admin_dashboard.php");
} elseif ($user["role"] === "manager") {
    header("Location: ../manager_dashboard.php");
} elseif ($user["role"] === "delivery") {
    header("Location: ../delivery_dashboard.php");
} elseif ($redirect === "shop") {
    header("Location: ../index.php#builder");
} else {
    header("Location: ../dashboard.php");
}
exit();

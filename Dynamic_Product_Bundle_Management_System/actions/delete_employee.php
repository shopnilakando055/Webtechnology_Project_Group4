<?php
// =========================================================
// Admin Action: Remove Employee (Manager or Delivery Man)
// =========================================================
include "../config/db.php";

// Allow only Admin
if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "admin") {
    set_flash("error", "Only Admin can remove employees.");
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $emp_id = (int)$_POST["emp_id"];

    if ($emp_id > 0) {
        // Ensure we are ONLY deleting managers or delivery men, not customers or admins
        $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ? AND role IN ('manager', 'delivery')");
        mysqli_stmt_bind_param($stmt, "i", $emp_id);
        
        if (mysqli_stmt_execute($stmt)) {
            set_flash("success", "Employee removed from the system successfully.");
        } else {
            set_flash("error", "Failed to remove employee.");
        }
        mysqli_stmt_close($stmt);
    }
}

header("Location: ../admin_dashboard.php");
exit();
?>
<?php
include "config/db.php";

unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email'], $_SESSION['user_role']);
session_regenerate_id(true);

set_flash('success', 'You have signed out successfully.');
header('Location: login.php');
exit();

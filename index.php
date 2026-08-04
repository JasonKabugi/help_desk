<?php
//Redirect to login or dashboard

require_once 'includes/session.php';

if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role_id'];
    if ($role == 1) header("Location: admin/dashboard.php");
    elseif ($role == 2) header("Location: technician/dashboard.php");
    elseif ($role == 3) header("Location: employee/dashboard.php");
    exit();
} else {
    header("Location: login.php");
    exit();
}
?>
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_URL', '/ict_helpdesk/');

// Redirect if not logged in
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "login.php");
        exit();
    }
}
// Redirect if role does not match
function checkRole($allowedRoles = []) {
    if (!in_array($_SESSION['role_id'], $allowedRoles)) {
        header("Location: " . BASE_URL . "index.php");
        exit();
    }
}

// Get current user data 
function getCurrentUser() {
    if (isset($_SESSION['user_id'])) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.role_id WHERE u.user_id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
    }
    return null;
}
?>
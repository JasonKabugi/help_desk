<?php

require_once 'includes/session.php';
require_once 'includes/functions.php'; 

if (isset($_SESSION['user_id'])) {
    logActivity($_SESSION['user_id'], 'Logged out');
}
session_destroy();
header("Location: /ict_helpdesk/login.php");
exit();
?>
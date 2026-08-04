<?php

require_once __DIR__ . '/../config/db.php';
function getCategories() {
    $db = Database::getInstance()->getConnection();
    $result = $db->query("SELECT * FROM categories ORDER BY category_name");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get all technicians (users with role_id = 2)
function getTechnicians() {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT u.*, t.department, t.technician_id FROM users u JOIN technicians t ON u.user_id = t.user_id WHERE u.role_id = 2 AND u.status = 'active'");
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get all employees (users with role_id = 3)
function getEmployees() {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM users WHERE role_id = 3 AND status = 'active'");
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get ticket status counts for a user (employee or technician)
function getTicketCounts($userId, $roleId) {
    $db = Database::getInstance()->getConnection();
    $counts = [
        'total' => 0,
        'pending' => 0,
        'assigned' => 0,
        'in_progress' => 0,
        'resolved' => 0,
        'closed' => 0
    ];
    $field = ($roleId == 3) ? 'user_id' : 'technician_id';
    $stmt = $db->prepare("SELECT status, COUNT(*) as cnt FROM tickets WHERE $field = ? GROUP BY status");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $counts['total'] += $row['cnt'];
        $status = strtolower(str_replace(' ', '_', $row['status']));
        $counts[$status] = $row['cnt'];
    }
    return $counts;
}

// Get ticket details 
function getTicketDetails($ticketId) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT t.*, u.fullname as employee_name, cat.category_name, 
                          tech.user_id as tech_user_id, tech.technician_id, 
                          tu.fullname as technician_name
                          FROM tickets t
                          LEFT JOIN users u ON t.user_id = u.user_id
                          LEFT JOIN categories cat ON t.category_id = cat.category_id
                          LEFT JOIN technicians tech ON t.technician_id = tech.technician_id
                          LEFT JOIN users tu ON tech.user_id = tu.user_id
                          WHERE t.ticket_id = ?");
    $stmt->bind_param("i", $ticketId);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Get updates for a ticket
function getTicketUpdates($ticketId) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT tu.*, u.fullname as updater_name 
                          FROM ticket_updates tu
                          LEFT JOIN users u ON tu.updated_by = u.user_id
                          WHERE tu.ticket_id = ? ORDER BY tu.updated_at DESC");
    $stmt->bind_param("i", $ticketId);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Log activity
function logActivity($userId, $activity) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("INSERT INTO activity_logs (user_id, activity) VALUES (?, ?)");
    $stmt->bind_param("is", $userId, $activity);
    $stmt->execute();
}

// Create notification
function createNotification($userId, $message) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    $stmt->bind_param("is", $userId, $message);
    $stmt->execute();
}

// Get unread notifications count
function getUnreadNotifications($userId) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['cnt'];
}

// Get notifications (latest 10)
function getRecentNotifications($userId, $limit = 10) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?");
    $stmt->bind_param("ii", $userId, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Mark notification as read
function markNotificationRead($notificationId) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("UPDATE notifications SET is_read = 1 WHERE notification_id = ?");
    $stmt->bind_param("i", $notificationId);
    $stmt->execute();
}

// Get priority badge class
function getPriorityBadge($priority) {
    $map = [
        'Low' => 'bg-success',
        'Medium' => 'bg-warning',
        'High' => 'bg-danger',
        'Critical' => 'bg-dark'
    ];
    return $map[$priority] ?? 'bg-secondary';
}

// Get status badge class
function getStatusBadge($status) {
    $map = [
        'Pending' => 'bg-secondary',
        'Assigned' => 'bg-info',
        'In Progress' => 'bg-primary',
        'Resolved' => 'bg-success',
        'Closed' => 'bg-dark'
    ];
    return $map[$status] ?? 'bg-secondary';
}

// Pagination helper
function paginate($total, $perPage, $currentPage) {
    $totalPages = ceil($total / $perPage);
    $offset = ($currentPage - 1) * $perPage;
    return ['totalPages' => $totalPages, 'offset' => $offset, 'perPage' => $perPage];
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1;
}

// Check if user is technician
function isTechnician() {
    return isset($_SESSION['role_id']) && $_SESSION['role_id'] == 2;
}

// Check if user is employee
function isEmployee() {
    return isset($_SESSION['role_id']) && $_SESSION['role_id'] == 3;
}
?>
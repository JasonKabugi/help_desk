<?php
$current_page = basename($_SERVER['PHP_SELF']);
$role_id = $_SESSION['role_id'] ?? 0;
?>
<div class="bg-dark text-white sidebar" id="sidebar-wrapper">
    <div class="sidebar-heading text-center py-4 primary-text fs-4 fw-bold text-uppercase border-bottom border-secondary">
        <i class="bi bi-headset me-2"></i>Helpdesk
    </div>
    <div class="list-group list-group-flush my-3">
        <?php if ($role_id == 1): ?>
            <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'dashboard.php' && strpos($_SERVER['REQUEST_URI'], 'admin/') !== false) ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a href="<?php echo BASE_URL; ?>admin/manage_users.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'manage_users.php') ? 'active' : ''; ?>">
                <i class="bi bi-people me-2"></i>Users
            </a>
            
            <a href="<?php echo BASE_URL; ?>admin/manage_technicians.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'manage_technicians.php') ? 'active' : ''; ?>">
                <i class="bi bi-tools me-2"></i>Technicians
            </a>
            <a href="<?php echo BASE_URL; ?>admin/assign_ticket.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'assign_ticket.php') ? 'active' : ''; ?>">
                <i class="bi bi-shuffle me-2"></i>Assign Tickets
            </a>
            <a href="<?php echo BASE_URL; ?>admin/reports.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>">
                <i class="bi bi-bar-chart-line me-2"></i>Reports
            </a>
            <a href="<?php echo BASE_URL; ?>admin/notifications.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'notifications.php') ? 'active' : ''; ?>">
                <i class="bi bi-bell me-2"></i>Notifications <span class="badge bg-danger float-end"><?php echo getUnreadNotifications($_SESSION['user_id']); ?></span>
            </a>
            <a href="<?php echo BASE_URL; ?>admin/profile.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">
                <i class="bi bi-person-circle me-2"></i>Profile
            </a>
            <a href="<?php echo BASE_URL; ?>admin/settings.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>">
                <i class="bi bi-gear me-2"></i>Settings
            </a>
        <?php elseif ($role_id == 2): ?>
            <a href="<?php echo BASE_URL; ?>technician/dashboard.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'dashboard.php' && strpos($_SERVER['REQUEST_URI'], 'technician/') !== false) ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a href="<?php echo BASE_URL; ?>technician/assigned_tickets.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'assigned_tickets.php') ? 'active' : ''; ?>">
                <i class="bi bi-clipboard-check me-2"></i>Assigned Tickets
            </a>
            <a href="<?php echo BASE_URL; ?>technician/completed_tickets.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'completed_tickets.php') ? 'active' : ''; ?>">
                <i class="bi bi-check2-circle me-2"></i>Completed
            </a>
            <a href="<?php echo BASE_URL; ?>technician/notifications.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'notifications.php') ? 'active' : ''; ?>">
                <i class="bi bi-bell me-2"></i>Notifications <span class="badge bg-danger float-end"><?php echo getUnreadNotifications($_SESSION['user_id']); ?></span>
            </a>
            <a href="<?php echo BASE_URL; ?>technician/profile.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">
                <i class="bi bi-person-circle me-2"></i>Profile
            </a>
        <?php elseif ($role_id == 3): ?>
            <a href="<?php echo BASE_URL; ?>employee/dashboard.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'dashboard.php' && strpos($_SERVER['REQUEST_URI'], 'employee/') !== false) ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a href="<?php echo BASE_URL; ?>employee/create_ticket.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'create_ticket.php') ? 'active' : ''; ?>">
                <i class="bi bi-plus-circle me-2"></i>Create Ticket
            </a>
            <a href="<?php echo BASE_URL; ?>employee/my_tickets.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'my_tickets.php') ? 'active' : ''; ?>">
                <i class="bi bi-ticket me-2"></i>My Tickets
            </a>
            <a href="<?php echo BASE_URL; ?>employee/notifications.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'notifications.php') ? 'active' : ''; ?>">
                <i class="bi bi-bell me-2"></i>Notifications <span class="badge bg-danger float-end"><?php echo getUnreadNotifications($_SESSION['user_id']); ?></span>
            </a>
            <a href="<?php echo BASE_URL; ?>employee/profile.php" class="list-group-item list-group-item-action bg-transparent text-white <?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">
                <i class="bi bi-person-circle me-2"></i>Profile
            </a>
        <?php endif; ?>
    </div>
</div>
<?php

$user = getCurrentUser(); // This returns full user data from DB
$notif_count = getUnreadNotifications($_SESSION['user_id']);
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container-fluid">
        <button class="btn btn-outline-secondary" id="menu-toggle"><i class="bi bi-list"></i></button>
        <span class="ms-3 fw-bold"><?php echo ucfirst(strtolower($user['role_name'] ?? '')); ?> Dashboard</span>
        <div class="ms-auto d-flex align-items-center">
            <a href="<?php echo BASE_URL; ?>notifications.php" class="btn btn-outline-primary me-3 position-relative">
                <i class="bi bi-bell"></i>
                <?php if ($notif_count > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?php echo $notif_count; ?>
                    </span>
                <?php endif; ?>
            </a>
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($user['fullname'] ?? 'User'); ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>
<?php
// admin/settings.php - System settings (placeholders)

require_once __DIR__ . '/../includes/session.php';
checkLogin();
checkRole([1]);

require_once __DIR__ . '/../includes/functions.php';

include_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mt-4">Settings</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
    <li class="breadcrumb-item active">Settings</li>
</ol>

<div class="card mb-4">
    <div class="card-body">
        <p class="text-muted">System settings will be implemented here (e.g., site name, email configuration, etc.).</p>
        <p>Currently no configurable settings.</p>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
<?php
// admin/notifications.php - View notifications

require_once __DIR__ . '/../includes/session.php';
checkLogin();
checkRole([1]);

require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance()->getConnection();
$user_id = $_SESSION['user_id'];

// Mark all as read
if (isset($_GET['mark_all'])) {
    $stmt = $db->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    header("Location: notifications.php");
    exit();
}

// Mark single as read
if (isset($_GET['read']) && intval($_GET['read']) > 0) {
    markNotificationRead(intval($_GET['read']));
    header("Location: notifications.php");
    exit();
}

$notifications = $db->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$notifications->bind_param("i", $user_id);
$notifications->execute();
$notifs = $notifications->get_result()->fetch_all(MYSQLI_ASSOC);

include_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mt-4">Notifications</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
    <li class="breadcrumb-item active">Notifications</li>
</ol>

<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-bell me-1"></i> All Notifications
        <a href="?mark_all=1" class="btn btn-sm btn-success float-end">Mark All Read</a>
    </div>
    <div class="card-body">
        <ul class="list-group">
            <?php foreach ($notifs as $notif): ?>
                <li class="list-group-item d-flex justify-content-between align-items-start <?php echo $notif['is_read'] ? '' : 'fw-bold'; ?>">
                    <div>
                        <?php echo htmlspecialchars($notif['message']); ?>
                        <br><small class="text-muted"><?php echo date('d M Y H:i', strtotime($notif['created_at'])); ?></small>
                    </div>
                    <div>
                        <?php if (!$notif['is_read']): ?>
                            <a href="?read=<?php echo $notif['notification_id']; ?>" class="btn btn-sm btn-primary">Mark Read</a>
                        <?php else: ?>
                            <span class="badge bg-secondary">Read</span>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
            <?php if (empty($notifs)): ?>
                <li class="list-group-item text-center">No notifications.</li>
            <?php endif; ?>
        </ul>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
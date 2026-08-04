<?php
// technician/dashboard.php - Technician dashboard

require_once __DIR__ . '/../includes/session.php';
checkLogin();
checkRole([2]);

require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance()->getConnection();
$user_id = $_SESSION['user_id'];

// Get technician_id
$techStmt = $db->prepare("SELECT technician_id FROM technicians WHERE user_id = ?");
$techStmt->bind_param("i", $user_id);
$techStmt->execute();
$techResult = $techStmt->get_result();
$techRow = $techResult->fetch_assoc();
$technician_id = $techRow['technician_id'] ?? 0;

if ($technician_id == 0) {
    $_SESSION['message'] = "You are not assigned as a technician. Contact admin.";
    $_SESSION['msg_type'] = 'danger';
    header("Location: ../logout.php");
    exit();
}

$counts = getTicketCounts($technician_id, 2);

// Resolved today
$today = date('Y-m-d');
$resolvedToday = $db->prepare("SELECT COUNT(*) as cnt FROM tickets WHERE technician_id = ? AND status = 'Resolved' AND DATE(created_at) = ?");
$resolvedToday->bind_param("is", $technician_id, $today);
$resolvedToday->execute();
$resolvedTodayCount = $resolvedToday->get_result()->fetch_assoc()['cnt'];

// Recent assigned tickets
$stmt = $db->prepare("SELECT * FROM tickets WHERE technician_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->bind_param("i", $technician_id);
$stmt->execute();
$recentTickets = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mt-4">Technician Dashboard</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Overview</li>
</ol>

<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">Assigned Tickets <span class="badge bg-light text-dark float-end"><?php echo $counts['total']; ?></span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-secondary text-white mb-4">
            <div class="card-body">Pending <span class="badge bg-light text-dark float-end"><?php echo $counts['pending']; ?></span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">Completed (Resolved) <span class="badge bg-light text-dark float-end"><?php echo $counts['resolved']; ?></span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-info text-white mb-4">
            <div class="card-body">Resolved Today <span class="badge bg-light text-dark float-end"><?php echo $resolvedTodayCount; ?></span></div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-table me-1"></i> Recent Assigned Tickets</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentTickets as $ticket): ?>
                        <tr>
                            <td><?php echo $ticket['ticket_id']; ?></td>
                            <td><?php echo htmlspecialchars($ticket['title']); ?></td>
                            <td><span class="badge <?php echo getPriorityBadge($ticket['priority']); ?>"><?php echo $ticket['priority']; ?></span></td>
                            <td><span class="badge <?php echo getStatusBadge($ticket['status']); ?>"><?php echo $ticket['status']; ?></span></td>
                            <td><?php echo date('d M Y', strtotime($ticket['created_at'])); ?></td>
                            <td><a href="update_ticket.php?id=<?php echo $ticket['ticket_id']; ?>" class="btn btn-sm btn-info">Update</a></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recentTickets)): ?>
                        <tr><td colspan="6" class="text-center">No tickets assigned.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
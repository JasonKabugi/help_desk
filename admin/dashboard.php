<?php
// admin/dashboard.php - Admin dashboard

require_once __DIR__ . '/../includes/session.php';
checkLogin();
checkRole([1]);

require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance()->getConnection();

// Counts
$stats = [];
$queries = [
    'total_users' => "SELECT COUNT(*) as cnt FROM users",
    'total_employees' => "SELECT COUNT(*) as cnt FROM users WHERE role_id = 3",
    'total_technicians' => "SELECT COUNT(*) as cnt FROM users WHERE role_id = 2",
    'total_tickets' => "SELECT COUNT(*) as cnt FROM tickets",
    'pending_tickets' => "SELECT COUNT(*) as cnt FROM tickets WHERE status = 'Pending'",
    'assigned_tickets' => "SELECT COUNT(*) as cnt FROM tickets WHERE status = 'Assigned'",
    'resolved_tickets' => "SELECT COUNT(*) as cnt FROM tickets WHERE status = 'Resolved'",
    'closed_tickets' => "SELECT COUNT(*) as cnt FROM tickets WHERE status = 'Closed'",
];
foreach ($queries as $key => $sql) {
    $result = $db->query($sql);
    $row = $result->fetch_assoc();
    $stats[$key] = $row['cnt'] ?? 0;
}

// Latest 10 tickets
$latestTickets = $db->query("SELECT t.*, u.fullname as employee
                             FROM tickets t 
                             LEFT JOIN users u ON t.user_id = u.user_id 
                             ORDER BY t.created_at DESC LIMIT 10")->fetch_all(MYSQLI_ASSOC);

// Recent activities - FIXED: order by log_id instead of created_at
$activities = $db->query("SELECT al.*, u.fullname FROM activity_logs al 
                          LEFT JOIN users u ON al.user_id = u.user_id 
                          ORDER BY al.log_id DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

include_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mt-4">Dashboard</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Overview</li>
</ol>

<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body"><i class="bi bi-people me-2"></i> Total Users <span class="badge bg-light text-dark float-end"><?php echo $stats['total_users']; ?></span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-info text-white mb-4">
            <div class="card-body"><i class="bi bi-person-badge me-2"></i> Employees <span class="badge bg-light text-dark float-end"><?php echo $stats['total_employees']; ?></span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-secondary text-white mb-4">
            <div class="card-body"><i class="bi bi-tools me-2"></i> Technicians <span class="badge bg-light text-dark float-end"><?php echo $stats['total_technicians']; ?></span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body"><i class="bi bi-ticket me-2"></i> Total Tickets <span class="badge bg-light text-dark float-end"><?php echo $stats['total_tickets']; ?></span></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-secondary text-white mb-4">
            <div class="card-body">Pending <span class="badge bg-light text-dark float-end"><?php echo $stats['pending_tickets']; ?></span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-info text-white mb-4">
            <div class="card-body">Assigned <span class="badge bg-light text-dark float-end"><?php echo $stats['assigned_tickets']; ?></span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">Resolved <span class="badge bg-light text-dark float-end"><?php echo $stats['resolved_tickets']; ?></span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-dark text-white mb-4">
            <div class="card-body">Closed <span class="badge bg-light text-dark float-end"><?php echo $stats['closed_tickets']; ?></span></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-table me-1"></i> Latest Tickets</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Employee</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($latestTickets) > 0): ?>
                                <?php foreach ($latestTickets as $ticket): ?>
                                    <tr>
                                        <td><?php echo $ticket['ticket_id']; ?></td>
                                        <td><?php echo htmlspecialchars($ticket['title']); ?></td>
                                        <td><?php echo htmlspecialchars($ticket['employee']); ?></td>
                                        <td><span class="badge <?php echo getStatusBadge($ticket['status']); ?>"><?php echo $ticket['status']; ?></span></td>
                                        <td><span class="badge <?php echo getPriorityBadge($ticket['priority']); ?>"><?php echo $ticket['priority']; ?></span></td>
                                        <td><?php echo date('d M Y H:i', strtotime($ticket['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center">No tickets found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-clock-history me-1"></i> Recent Activities</div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <?php foreach ($activities as $act): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-start">
                            <div>
                                <strong><?php echo htmlspecialchars($act['fullname']); ?></strong><br>
                                <small><?php echo htmlspecialchars($act['activity']); ?></small>
                            </div>
                            <span class="badge bg-secondary rounded-pill"><?php echo date('H:i', strtotime($act['created_at'] ?? $act['log_id'])); ?></span>
                        </li>
                    <?php endforeach; ?>
                    <?php if (empty($activities)): ?>
                        <li class="list-group-item text-center">No recent activity.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
<?php
// admin/reports.php - Generate reports

require_once __DIR__ . '/../includes/session.php';
checkLogin();
checkRole([1]);

require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance()->getConnection();

// Get statistics
$ticketsByMonth = $db->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count FROM tickets GROUP BY month ORDER BY month DESC LIMIT 12")->fetch_all(MYSQLI_ASSOC);
$ticketsByPriority = $db->query("SELECT priority, COUNT(*) as count FROM tickets GROUP BY priority ORDER BY FIELD(priority, 'Critical','High','Medium','Low')")->fetch_all(MYSQLI_ASSOC);
$ticketsByTechnician = $db->query("SELECT u.fullname, COUNT(t.ticket_id) as count FROM tickets t LEFT JOIN technicians tech ON t.technician_id = tech.technician_id LEFT JOIN users u ON tech.user_id = u.user_id GROUP BY tech.technician_id")->fetch_all(MYSQLI_ASSOC);
$resolvedCount = $db->query("SELECT COUNT(*) as cnt FROM tickets WHERE status = 'Resolved'")->fetch_assoc()['cnt'];
$pendingCount = $db->query("SELECT COUNT(*) as cnt FROM tickets WHERE status = 'Pending'")->fetch_assoc()['cnt'];
$userStats = $db->query("SELECT role_name, COUNT(*) as count FROM users u JOIN roles r ON u.role_id = r.role_id GROUP BY u.role_id")->fetch_all(MYSQLI_ASSOC);

include_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mt-4">Reports</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
    <li class="breadcrumb-item active">Reports</li>
</ol>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-calendar3 me-1"></i> Tickets by Month</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead><tr><th>Month</th><th>Count</th></tr></thead>
                    <tbody>
                        <?php foreach ($ticketsByMonth as $row): ?>
                            <tr><td><?php echo $row['month']; ?></td><td><?php echo $row['count']; ?></td></tr>
                        <?php endforeach; ?>
                        <?php if (empty($ticketsByMonth)): ?><tr><td colspan="2">No data</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-exclamation-triangle me-1"></i> Tickets by Priority</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead><tr><th>Priority</th><th>Count</th></tr></thead>
                    <tbody>
                        <?php foreach ($ticketsByPriority as $row): ?>
                            <tr><td><?php echo htmlspecialchars($row['priority']); ?></td><td><?php echo $row['count']; ?></td></tr>
                        <?php endforeach; ?>
                        <?php if (empty($ticketsByPriority)): ?><tr><td colspan="2">No data</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-person-badge me-1"></i> Tickets by Technician</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead><tr><th>Technician</th><th>Count</th></tr></thead>
                    <tbody>
                        <?php foreach ($ticketsByTechnician as $row): ?>
                            <tr><td><?php echo htmlspecialchars($row['fullname'] ?? 'Unassigned'); ?></td><td><?php echo $row['count']; ?></td></tr>
                        <?php endforeach; ?>
                        <?php if (empty($ticketsByTechnician)): ?><tr><td colspan="2">No data</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-people me-1"></i> User Statistics</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead><tr><th>Role</th><th>Count</th></tr></thead>
                    <tbody>
                        <?php foreach ($userStats as $row): ?>
                            <tr><td><?php echo $row['role_name']; ?></td><td><?php echo $row['count']; ?></td></tr>
                        <?php endforeach; ?>
                        <?php if (empty($userStats)): ?><tr><td colspan="2">No data</td></tr><?php endif; ?>
                    </tbody>
                </table>
                <div class="mt-2">
                    <span>Resolved Tickets: <?php echo $resolvedCount; ?></span><br>
                    <span>Pending Tickets: <?php echo $pendingCount; ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
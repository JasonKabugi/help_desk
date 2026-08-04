<?php

require_once __DIR__ . '/../includes/session.php';
checkLogin();
checkRole([3]);

require_once __DIR__ . '/../includes/functions.php';

$user_id = $_SESSION['user_id'];
$counts = getTicketCounts($user_id, 3);

// Latest tickets
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM tickets WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$latestTickets = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mt-4">Employee Dashboard</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Overview</li>
</ol>

<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body"><i class="bi bi-ticket me-2"></i> My Tickets <span class="badge bg-light text-dark float-end"><?php echo $counts['total']; ?></span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-secondary text-white mb-4">
            <div class="card-body">Pending <span class="badge bg-light text-dark float-end"><?php echo $counts['pending']; ?></span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-info text-white mb-4">
            <div class="card-body">Assigned <span class="badge bg-light text-dark float-end"><?php echo $counts['assigned']; ?></span></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">Resolved <span class="badge bg-light text-dark float-end"><?php echo $counts['resolved']; ?></span></div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-table me-1"></i> Latest Tickets</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($latestTickets as $ticket): ?>
                        <tr>
                            <td><?php echo $ticket['ticket_id']; ?></td>
                            <td><?php echo htmlspecialchars($ticket['title']); ?></td>
                            <td><span class="badge <?php echo getStatusBadge($ticket['status']); ?>"><?php echo $ticket['status']; ?></span></td>
                            <td><span class="badge <?php echo getPriorityBadge($ticket['priority']); ?>"><?php echo $ticket['priority']; ?></span></td>
                            <td><?php echo date('d M Y', strtotime($ticket['created_at'])); ?></td>
                            <td><a href="ticket_details.php?id=<?php echo $ticket['ticket_id']; ?>" class="btn btn-sm btn-info">View</a></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($latestTickets)): ?>
                        <tr><td colspan="6" class="text-center">No tickets found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
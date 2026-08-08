<?php

require_once __DIR__ . '/../includes/session.php';
checkLogin();
checkRole([3]);

require_once __DIR__ . '/../includes/functions.php';

$ticket_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($ticket_id == 0) {
    header("Location: my_tickets.php");
    exit();
}

$db = Database::getInstance()->getConnection();

// Ensure ticket belongs to this employee
$check = $db->prepare("SELECT user_id FROM tickets WHERE ticket_id = ?");
$check->bind_param("i", $ticket_id);
$check->execute();
$check->bind_result($owner_id);
$check->fetch();
$check->close();
if ($owner_id != $_SESSION['user_id']) {
    $_SESSION['message'] = "You are not authorized to view this ticket.";
    $_SESSION['msg_type'] = 'danger';
    header("Location: my_tickets.php");
    exit();
}

$ticket = getTicketDetails($ticket_id);
$updates = getTicketUpdates($ticket_id);

include_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mt-4">Ticket #<?php echo $ticket_id; ?></h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="my_tickets.php">My Tickets</a></li>
    <li class="breadcrumb-item active">Details</li>
</ol>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-info-circle me-1"></i> Ticket Information</div>
            <div class="card-body">
                <h3><?php echo htmlspecialchars($ticket['title']); ?></h3>
                <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($ticket['description'])); ?></p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($ticket['location'] ?? 'N/A'); ?></p>
                <p><strong>Priority:</strong> <span class="badge <?php echo getPriorityBadge($ticket['priority']); ?>"><?php echo $ticket['priority']; ?></span></p>
                <p><strong>Status:</strong> <span class="badge <?php echo getStatusBadge($ticket['status']); ?>"><?php echo $ticket['status']; ?></span></p>
                <p><strong>Date Issued:</strong> <?php echo !empty($ticket['date_issued']) ? date('d M Y', strtotime($ticket['date_issued'])) : 'N/A'; ?></p>
                <p><strong>Deadline:</strong> <?php echo !empty($ticket['deadline']) ? date('d M Y', strtotime($ticket['deadline'])) : 'Not set'; ?></p>
                <p><strong>Created:</strong> <?php echo date('d M Y H:i', strtotime($ticket['created_at'])); ?></p>
                <p><strong>Technician:</strong> <?php echo htmlspecialchars($ticket['technician_name'] ?? 'Not Assigned'); ?></p>
                <?php if ($ticket['status'] == 'Resolved' || $ticket['status'] == 'Closed'): ?>
                    <p><strong>Resolved/Closed at:</strong> <?php // Could add a resolved_at field if needed ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-clock-history me-1"></i> Updates</div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                <?php foreach ($updates as $update): ?>
                    <div class="border-bottom pb-2 mb-2">
                        <small class="text-muted"><?php echo date('d M H:i', strtotime($update['updated_at'])); ?> by <?php echo htmlspecialchars($update['updater_name']); ?></small>
                        <p class="mb-1"><?php echo nl2br(htmlspecialchars($update['remarks'])); ?></p>
                        <span class="badge <?php echo getStatusBadge($update['status']); ?>"><?php echo $update['status']; ?></span>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($updates)): ?>
                    <p class="text-muted">No updates yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
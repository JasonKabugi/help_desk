<?php
// admin/assign_ticket.php - Assign technician to ticket

require_once __DIR__ . '/../includes/session.php';
checkLogin();
checkRole([1]);

require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance()->getConnection();

// Process assignment
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['assign'])) {
    $ticket_id = intval($_POST['ticket_id']);
    $technician_id = intval($_POST['technician_id']);
    if ($ticket_id > 0 && $technician_id > 0) {
        // Update ticket
        $stmt = $db->prepare("UPDATE tickets SET technician_id = ?, status = 'Assigned' WHERE ticket_id = ?");
        $stmt->bind_param("ii", $technician_id, $ticket_id);
        if ($stmt->execute()) {
            // Add update record
            $remarks = "Ticket assigned to technician ID $technician_id";
            $status = 'Assigned';
            $stmt2 = $db->prepare("INSERT INTO ticket_updates (ticket_id, updated_by, remarks, status) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("iiss", $ticket_id, $_SESSION['user_id'], $remarks, $status);
            $stmt2->execute();
            // Notify technician
            $techUser = $db->query("SELECT user_id FROM technicians WHERE technician_id = $technician_id")->fetch_assoc();
            if ($techUser) {
                createNotification($techUser['user_id'], "New ticket #$ticket_id assigned to you.");
            }
            logActivity($_SESSION['user_id'], "Assigned ticket #$ticket_id to technician ID $technician_id");
            $_SESSION['message'] = "Ticket assigned successfully.";
            $_SESSION['msg_type'] = 'success';
        } else {
            $_SESSION['message'] = "Assignment failed.";
            $_SESSION['msg_type'] = 'danger';
        }
    } else {
        $_SESSION['message'] = "Invalid selection.";
        $_SESSION['msg_type'] = 'danger';
    }
    header("Location: assign_ticket.php");
    exit();
}

// Get tickets that are not yet assigned (Pending)
$tickets = $db->query("SELECT t.*, u.fullname as employee
                       FROM tickets t 
                       LEFT JOIN users u ON t.user_id = u.user_id 
                       WHERE t.status = 'Pending' OR t.status = 'Assigned' 
                       ORDER BY t.created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Get technicians list
$technicians = getTechnicians();

include_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mt-4">Assign Tickets</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
    <li class="breadcrumb-item active">Assign</li>
</ol>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-shuffle me-1"></i> Assign Technician to Ticket</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Employee</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Assign</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td><?php echo $ticket['ticket_id']; ?></td>
                            <td><?php echo htmlspecialchars($ticket['title']); ?></td>
                            <td><?php echo htmlspecialchars($ticket['employee']); ?></td>
                            <td><span class="badge <?php echo getPriorityBadge($ticket['priority']); ?>"><?php echo $ticket['priority']; ?></span></td>
                            <td><span class="badge <?php echo getStatusBadge($ticket['status']); ?>"><?php echo $ticket['status']; ?></span></td>
                            <td>
                                <form method="POST" class="row g-3 align-items-center">
                                    <input type="hidden" name="ticket_id" value="<?php echo $ticket['ticket_id']; ?>">
                                    <div class="col-auto">
                                        <select name="technician_id" class="form-select form-select-sm" required>
                                            <option value="">Select Tech</option>
                                            <?php foreach ($technicians as $tech): ?>
                                                <option value="<?php echo $tech['technician_id']; ?>"><?php echo htmlspecialchars($tech['fullname']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-auto">
                                        <button type="submit" name="assign" class="btn btn-sm btn-primary">Assign</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($tickets)): ?>
                        <tr><td colspan="6" class="text-center">No tickets pending assignment.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
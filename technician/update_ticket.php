<?php
// technician/update_ticket.php - Update ticket status, add remarks

require_once __DIR__ . '/../includes/session.php';
checkLogin();
checkRole([2]);

require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance()->getConnection();
$user_id = $_SESSION['user_id'];

$techStmt = $db->prepare("SELECT technician_id FROM technicians WHERE user_id = ?");
$techStmt->bind_param("i", $user_id);
$techStmt->execute();
$techRow = $techStmt->get_result()->fetch_assoc();
$technician_id = $techRow['technician_id'] ?? 0;

$ticket_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($ticket_id == 0) {
    header("Location: assigned_tickets.php");
    exit();
}

// Verify ticket is assigned to this technician
$check = $db->prepare("SELECT * FROM tickets WHERE ticket_id = ? AND technician_id = ?");
$check->bind_param("ii", $ticket_id, $technician_id);
$check->execute();
$ticket = $check->get_result()->fetch_assoc();
if (!$ticket) {
    $_SESSION['message'] = "Ticket not found or not assigned to you.";
    $_SESSION['msg_type'] = 'danger';
    header("Location: assigned_tickets.php");
    exit();
}

// Process update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_status = $_POST['status'] ?? '';
    $remarks = trim($_POST['remarks']);

    if (empty($new_status) || empty($remarks)) {
        $error = "Status and remarks are required.";
    } else {
        // Update ticket status
        $stmt = $db->prepare("UPDATE tickets SET status = ? WHERE ticket_id = ?");
        $stmt->bind_param("si", $new_status, $ticket_id);
        if ($stmt->execute()) {
            // Insert update record
            $stmt2 = $db->prepare("INSERT INTO ticket_updates (ticket_id, updated_by, remarks, status) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("iiss", $ticket_id, $user_id, $remarks, $new_status);
            $stmt2->execute();

            // If resolved, notify employee
            if ($new_status == 'Resolved') {
                // Get employee user_id
                $empStmt = $db->prepare("SELECT user_id FROM tickets WHERE ticket_id = ?");
                $empStmt->bind_param("i", $ticket_id);
                $empStmt->execute();
                $emp = $empStmt->get_result()->fetch_assoc();
                if ($emp) {
                    createNotification($emp['user_id'], "Your ticket #$ticket_id has been marked as Resolved.");
                }
            }
            logActivity($user_id, "Updated ticket #$ticket_id to status $new_status");
            $_SESSION['message'] = "Ticket updated successfully.";
            $_SESSION['msg_type'] = 'success';
            header("Location: assigned_tickets.php");
            exit();
        } else {
            $error = "Update failed.";
        }
    }
}

include_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mt-4">Update Ticket #<?php echo $ticket_id; ?></h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="assigned_tickets.php">Assigned Tickets</a></li>
    <li class="breadcrumb-item active">Update</li>
</ol>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-pencil-square me-1"></i> Update Status</div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="status" class="form-label">New Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Assigned" <?php echo ($ticket['status'] == 'Assigned') ? 'selected' : ''; ?>>Assigned</option>
                            <option value="In Progress" <?php echo ($ticket['status'] == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                            <option value="Resolved" <?php echo ($ticket['status'] == 'Resolved') ? 'selected' : ''; ?>>Resolved</option>
                            <option value="Closed" <?php echo ($ticket['status'] == 'Closed') ? 'selected' : ''; ?>>Closed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="remarks" class="form-label">Remarks / Update Notes</label>
                        <textarea class="form-control" id="remarks" name="remarks" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
                    <a href="assigned_tickets.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-info-circle me-1"></i> Ticket Details</div>
            <div class="card-body">
                <p><strong>Title:</strong> <?php echo htmlspecialchars($ticket['title']); ?></p>
                <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($ticket['description'])); ?></p>
                <p><strong>Priority:</strong> <span class="badge <?php echo getPriorityBadge($ticket['priority']); ?>"><?php echo $ticket['priority']; ?></span></p>
                <p><strong>Current Status:</strong> <span class="badge <?php echo getStatusBadge($ticket['status']); ?>"><?php echo $ticket['status']; ?></span></p>
                <p><strong>Created:</strong> <?php echo date('d M Y H:i', strtotime($ticket['created_at'])); ?></p>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
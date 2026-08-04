<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../includes/session.php';
checkLogin();
checkRole([3]);

require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance()->getConnection();
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location']);
    $priority = $_POST['priority'] ?? 'Medium';
    $deadline = !empty($_POST['deadline']) ? $_POST['deadline'] : null;
    $date_issued = !empty($_POST['date_issued']) ? $_POST['date_issued'] : date('Y-m-d');

    if (empty($title) || empty($description)) {
        $error = "Title and description are required.";
    } elseif ($deadline && strtotime($deadline) < strtotime($date_issued)) {
        $error = "Deadline cannot be before the date issued.";
    } else {

        $user_id = $_SESSION['user_id'];
        $status = 'Pending';
        $stmt = $db->prepare("INSERT INTO tickets (user_id, title, description, location, priority, deadline, date_issued, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssss", $user_id, $title, $description, $location, $priority, $deadline, $date_issued, $status);
        if ($stmt->execute()) {
            $ticket_id = $db->insert_id;
            $remarks = "Ticket created.";
            $stmt2 = $db->prepare("INSERT INTO ticket_updates (ticket_id, updated_by, remarks, status) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("iiss", $ticket_id, $user_id, $remarks, $status);
            $stmt2->execute();
            logActivity($user_id, "Created ticket #$ticket_id");
            $_SESSION['message'] = "Ticket created successfully! ID: #$ticket_id";
            $_SESSION['msg_type'] = 'success';
            header("Location: my_tickets.php");
            exit();

        } else {

            $error = "Failed to create ticket: " . $stmt->error;
        }
    }
}

include_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mt-4">Create Ticket</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
    <li class="breadcrumb-item active">New Ticket</li>
</ol>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-plus-circle me-1"></i> Ticket Details</div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location" placeholder="e.g., Office 3B">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date_issued" class="form-label">Date Issued</label>
                            <input type="date" class="form-control" id="date_issued" name="date_issued" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="deadline" class="form-label">Deadline</label>
                            <input type="date" class="form-control" id="deadline" name="deadline">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="priority" class="form-label">Priority</label>
                        <select class="form-select" id="priority" name="priority">
                            <option value="Low">Low</option>
                            <option value="Medium" selected>Medium</option>
                            <option value="High">High</option>
                            <option value="Critical">Critical</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Submit Ticket</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
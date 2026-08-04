<?php
// admin/manage_technicians.php - Manage technicians (assign department)

require_once __DIR__ . '/../includes/session.php';
checkLogin();
checkRole([1]);

require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance()->getConnection();

// Handle assignment
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['assign_technician'])) {
    $user_id = intval($_POST['user_id']);
    $department = trim($_POST['department']);
    if ($user_id > 0 && !empty($department)) {
        // Check if already technician entry exists
        $check = $db->prepare("SELECT technician_id FROM technicians WHERE user_id = ?");
        $check->bind_param("i", $user_id);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            // Update
            $stmt = $db->prepare("UPDATE technicians SET department = ? WHERE user_id = ?");
            $stmt->bind_param("si", $department, $user_id);
        } else {
            // Insert
            $stmt = $db->prepare("INSERT INTO technicians (user_id, department) VALUES (?, ?)");
            $stmt->bind_param("is", $user_id, $department);
        }
        if ($stmt->execute()) {
            $_SESSION['message'] = "Technician assigned/updated.";
            $_SESSION['msg_type'] = 'success';
            logActivity($_SESSION['user_id'], "Assigned technician user ID $user_id to department $department");
        } else {
            $_SESSION['message'] = "Failed to assign.";
            $_SESSION['msg_type'] = 'danger';
        }
    } else {
        $_SESSION['message'] = "Please select a user and enter department.";
        $_SESSION['msg_type'] = 'danger';
    }
    header("Location: manage_technicians.php");
    exit();
}

// Remove technician (delete from technicians table)
if (isset($_GET['remove']) && intval($_GET['remove']) > 0) {
    $id = intval($_GET['remove']);
    $stmt = $db->prepare("DELETE FROM technicians WHERE technician_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Technician removed.";
        $_SESSION['msg_type'] = 'success';
        logActivity($_SESSION['user_id'], "Removed technician ID $id");
    } else {
        $_SESSION['message'] = "Failed to remove.";
        $_SESSION['msg_type'] = 'danger';
    }
    header("Location: manage_technicians.php");
    exit();
}

// Get all technicians with user info
$technicians = $db->query("SELECT t.*, u.fullname, u.email, u.phone FROM technicians t JOIN users u ON t.user_id = u.user_id ORDER BY u.fullname")->fetch_all(MYSQLI_ASSOC);

// Get all users with role_id = 2 (Technicians) but not yet in technicians table? We can allow assigning any user to technician.
// Actually we want to show users with role_id=2 who are not yet in technicians, plus those already in.
// But the spec says "Manage Technicians: Assign Department" so we can assign department to any user with role_id=2.
$availableUsers = $db->query("SELECT user_id, fullname, email FROM users WHERE role_id = 2 AND status = 'active' ORDER BY fullname")->fetch_all(MYSQLI_ASSOC);

include_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mt-4">Manage Technicians</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
    <li class="breadcrumb-item active">Technicians</li>
</ol>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-tools me-1"></i> Assign / Update Technician</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Select User (Role: Technician)</label>
                        <select class="form-select" id="user_id" name="user_id" required>
                            <option value="">-- Choose --</option>
                            <?php foreach ($availableUsers as $u): ?>
                                <option value="<?php echo $u['user_id']; ?>"><?php echo htmlspecialchars($u['fullname'] . ' (' . $u['email'] . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="department" class="form-label">Department</label>
                        <input type="text" class="form-control" id="department" name="department" required placeholder="e.g. IT Support, Networking">
                    </div>
                    <button type="submit" name="assign_technician" class="btn btn-primary"><i class="bi bi-save"></i> Assign/Update</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-list me-1"></i> Current Technicians</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($technicians as $tech): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($tech['fullname']); ?></td>
                                    <td><?php echo htmlspecialchars($tech['department']); ?></td>
                                    <td><?php echo htmlspecialchars($tech['email']); ?></td>
                                    <td>
                                        <a href="manage_technicians.php?remove=<?php echo $tech['technician_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Remove this technician?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($technicians)): ?>
                                <tr><td colspan="4" class="text-center">No technicians assigned yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
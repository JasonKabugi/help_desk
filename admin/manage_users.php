<?php
// admin/manage_users.php - Manage users

require_once __DIR__ . '/../includes/session.php';
checkLogin();
checkRole([1]);

require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance()->getConnection();

// Handle Add/Edit/Delete/Activate/Deactivate
$action = $_GET['action'] ?? '';
$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Delete user
if ($action == 'delete' && $user_id > 0) {
    $stmt = $db->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    if ($stmt->execute()) {
        $_SESSION['message'] = 'User deleted successfully.';
        $_SESSION['msg_type'] = 'success';
        logActivity($_SESSION['user_id'], "Deleted user ID $user_id");
    } else {
        $_SESSION['message'] = 'Failed to delete user.';
        $_SESSION['msg_type'] = 'danger';
    }
    header("Location: manage_users.php");
    exit();
}

// Toggle status (activate/deactivate)
if (($action == 'activate' || $action == 'deactivate') && $user_id > 0) {
    $status = ($action == 'activate') ? 'active' : 'inactive';
    $stmt = $db->prepare("UPDATE users SET status = ? WHERE user_id = ?");
    $stmt->bind_param("si", $status, $user_id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "User " . ucfirst($status) . "d successfully.";
        $_SESSION['msg_type'] = 'success';
        logActivity($_SESSION['user_id'], ucfirst($status) . " user ID $user_id");
    } else {
        $_SESSION['message'] = "Failed to update status.";
        $_SESSION['msg_type'] = 'danger';
    }
    header("Location: manage_users.php");
    exit();
}

// Handle Add/Edit form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_user'])) {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $role_id = intval($_POST['role_id']);
    $password = $_POST['password'] ?? '';
    $edit_id = intval($_POST['edit_id'] ?? 0);

    // Validate
    $errors = [];
    if (empty($fullname)) $errors[] = "Full name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if ($edit_id == 0 && empty($password)) $errors[] = "Password is required for new user.";
    if ($edit_id == 0 && strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";

    if (empty($errors)) {
        // Check email uniqueness
        $check = $db->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
        $check->bind_param("si", $email, $edit_id);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $errors[] = "Email already exists.";
        }
    }

    if (empty($errors)) {
        if ($edit_id > 0) {
            // Update
            if (!empty($password)) {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("UPDATE users SET fullname=?, email=?, phone=?, role_id=?, password=? WHERE user_id=?");
                $stmt->bind_param("sssisi", $fullname, $email, $phone, $role_id, $hashed, $edit_id);
            } else {
                $stmt = $db->prepare("UPDATE users SET fullname=?, email=?, phone=?, role_id=? WHERE user_id=?");
                $stmt->bind_param("sssii", $fullname, $email, $phone, $role_id, $edit_id);
            }
            if ($stmt->execute()) {
                $_SESSION['message'] = "User updated successfully.";
                $_SESSION['msg_type'] = 'success';
                logActivity($_SESSION['user_id'], "Updated user ID $edit_id");
            } else {
                $_SESSION['message'] = "Update failed.";
                $_SESSION['msg_type'] = 'danger';
            }
        } else {
            // Insert new
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (fullname, email, phone, role_id, password) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssis", $fullname, $email, $phone, $role_id, $hashed);
            if ($stmt->execute()) {
                $newId = $db->insert_id;
                $_SESSION['message'] = "User created successfully.";
                $_SESSION['msg_type'] = 'success';
                logActivity($_SESSION['user_id'], "Created user ID $newId");
            } else {
                $_SESSION['message'] = "Creation failed.";
                $_SESSION['msg_type'] = 'danger';
            }
        }
        header("Location: manage_users.php");
        exit();
    } else {
        $error_msg = implode("<br>", $errors);
        $_SESSION['message'] = $error_msg;
        $_SESSION['msg_type'] = 'danger';
        // We'll display the form with errors
    }
}

// Get users list
$users = $db->query("SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.role_id ORDER BY u.created_at DESC")->fetch_all(MYSQLI_ASSOC);

// For edit: get user data
$editUser = null;
if (isset($_GET['edit']) && intval($_GET['edit']) > 0) {
    $editId = intval($_GET['edit']);
    $stmt = $db->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $result = $stmt->get_result();
    $editUser = $result->fetch_assoc();
}

include_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mt-4">Manage Users</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
    <li class="breadcrumb-item active">Users</li>
</ol>

<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-people me-1"></i>
                <?php echo $editUser ? 'Edit User' : 'Add New User'; ?>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="edit_id" value="<?php echo $editUser['user_id'] ?? 0; ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fullname" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="fullname" name="fullname" required value="<?php echo htmlspecialchars($editUser['fullname'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required value="<?php echo htmlspecialchars($editUser['email'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($editUser['phone'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="role_id" class="form-label">Role</label>
                            <select class="form-select" id="role_id" name="role_id" required>
                                <option value="">Select Role</option>
                                <?php
                                $roles = $db->query("SELECT * FROM roles");
                                while ($row = $roles->fetch_assoc()) {
                                    $selected = ($editUser && $editUser['role_id'] == $row['role_id']) ? 'selected' : '';
                                    echo "<option value='{$row['role_id']}' $selected>{$row['role_name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label"><?php echo $editUser ? 'New Password (leave blank to keep)' : 'Password'; ?></label>
                            <input type="password" class="form-control" id="password" name="password" <?php echo $editUser ? '' : 'required'; ?>>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" name="save_user" class="btn btn-primary"><i class="bi bi-save"></i> <?php echo $editUser ? 'Update' : 'Create'; ?></button>
                            <a href="manage_users.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-table me-1"></i> All Users</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="usersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fullname</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['user_id']; ?></td>
                            <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone']); ?></td>
                            <td><?php echo $user['role_name']; ?></td>
                            <td>
                                <span class="badge <?php echo ($user['status'] == 'active') ? 'bg-success' : 'bg-danger'; ?>">
                                    <?php echo ucfirst($user['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <a href="manage_users.php?edit=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                                <?php if ($user['status'] == 'active'): ?>
                                    <a href="manage_users.php?action=deactivate&id=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-warning" onclick="return confirm('Deactivate this user?')"><i class="bi bi-pause-circle"></i></a>
                                <?php else: ?>
                                    <a href="manage_users.php?action=activate&id=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Activate this user?')"><i class="bi bi-play-circle"></i></a>
                                <?php endif; ?>
                                <a href="manage_users.php?action=delete&id=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
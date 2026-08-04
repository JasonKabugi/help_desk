<?php
// admin/profile.php - Update profile

require_once __DIR__ . '/../includes/session.php';
checkLogin();
checkRole([1]);

require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance()->getConnection();
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'] ?? '';

    if (empty($fullname) || empty($email)) {
        $_SESSION['message'] = "Name and email are required.";
        $_SESSION['msg_type'] = 'danger';
    } else {
        // Check email uniqueness
        $check = $db->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
        $check->bind_param("si", $email, $user_id);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $_SESSION['message'] = "Email already in use.";
            $_SESSION['msg_type'] = 'danger';
        } else {
            if (!empty($password)) {
                if (strlen($password) < 6) {
                    $_SESSION['message'] = "Password must be at least 6 characters.";
                    $_SESSION['msg_type'] = 'danger';
                    header("Location: profile.php");
                    exit();
                }
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("UPDATE users SET fullname = ?, email = ?, phone = ?, password = ? WHERE user_id = ?");
                $stmt->bind_param("ssssi", $fullname, $email, $phone, $hashed, $user_id);
            } else {
                $stmt = $db->prepare("UPDATE users SET fullname = ?, email = ?, phone = ? WHERE user_id = ?");
                $stmt->bind_param("sssi", $fullname, $email, $phone, $user_id);
            }
            if ($stmt->execute()) {
                $_SESSION['fullname'] = $fullname;
                $_SESSION['message'] = "Profile updated.";
                $_SESSION['msg_type'] = 'success';
                logActivity($user_id, "Updated profile");
            } else {
                $_SESSION['message'] = "Update failed.";
                $_SESSION['msg_type'] = 'danger';
            }
        }
    }
    header("Location: profile.php");
    exit();
}

$user = getCurrentUser();

include_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mt-4">My Profile</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
    <li class="breadcrumb-item active">Profile</li>
</ol>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-person-circle me-1"></i> Edit Profile</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label for="fullname" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="fullname" name="fullname" required value="<?php echo htmlspecialchars($user['fullname']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required value="<?php echo htmlspecialchars($user['email']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password (leave blank to keep current)</label>
                        <input type="password" class="form-control" id="password" name="password">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-info-circle me-1"></i> Account Info</div>
            <div class="card-body">
                <p><strong>Role:</strong> <?php echo $user['role_name']; ?></p>
                <p><strong>Status:</strong> <?php echo ucfirst($user['status']); ?></p>
                <p><strong>Registered:</strong> <?php echo date('d M Y H:i', strtotime($user['created_at'])); ?></p>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
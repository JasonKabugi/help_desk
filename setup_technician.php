<?php
// setup_technician.php - Create a technician user with correct hash

require_once 'config/db.php';

$db = Database::getInstance()->getConnection();

// 1. Check if 'status' column exists (just in case)
$check = $db->query("SHOW COLUMNS FROM users LIKE 'status'");
if ($check->num_rows == 0) {
    $db->query("ALTER TABLE users ADD COLUMN status ENUM('active','inactive') NOT NULL DEFAULT 'active'");
    echo "✅ Added 'status' column.<br>";
}

// Delete any existing user with email tech@ict.com
$email = 'tech@ict.com';
$del = $db->prepare("DELETE FROM users WHERE email = ?");
$del->bind_param("s", $email);
$del->execute();
echo "✅ Removed old tech@ict.com (if existed).<br>";

// Generate hash for password 'tech123'
$plain = 'tech123';
$hashed = password_hash($plain, PASSWORD_DEFAULT);

// Insert technician user (role_id = 2)
$role_id = 2;
$fullname = 'Technician User';
$phone = '0711111111';
$status = 'active';

$stmt = $db->prepare("INSERT INTO users (role_id, fullname, email, phone, password, status) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isssss", $role_id, $fullname, $email, $phone, $hashed, $status);
if ($stmt->execute()) {
    $user_id = $db->insert_id;
    echo "✅ Technician user created with ID: $user_id<br>";
} else {
    echo "❌ Insert failed: " . $stmt->error . "<br>";
    exit;
}

// Insert into technicians table (link user to a department)
$department = 'IT Support';
$tech_stmt = $db->prepare("INSERT INTO technicians (user_id, department) VALUES (?, ?)");
$tech_stmt->bind_param("is", $user_id, $department);
if ($tech_stmt->execute()) {
    echo "✅ Technician linked to department '$department'<br>";
} else {
    echo "❌ Failed to link technician: " . $tech_stmt->error . "<br>";
}

// 6. Verify password
$verify = password_verify($plain, $hashed);
echo "Verification test: " . ($verify ? "✅ Password matches!" : "❌ Password mismatch!") . "<br>";

echo "<br>Email: tech@ict.com<br>Password: tech123<br>";
echo "<a href='login.php'>Go to Login</a>";
?>
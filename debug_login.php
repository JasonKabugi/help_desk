<?php

require_once 'config/db.php';

$db = Database::getInstance()->getConnection();

// CHANGE THIS TO THE EMAIL YOU ARE TRYING TO LOGIN WITH
$email = 'john@ict.com'; // <-- change if different

$stmt = $db->prepare("SELECT user_id, fullname, email, password, role_id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo "<h3>User found:</h3>";
    echo "ID: " . $row['user_id'] . "<br>";
    echo "Name: " . $row['fullname'] . "<br>";
    echo "Email: " . $row['email'] . "<br>";
    echo "Role ID: " . $row['role_id'] . "<br>";
    echo "Stored password hash: " . $row['password'] . "<br>";
    echo "Length: " . strlen($row['password']) . "<br>";

    // Try to verify with the plain password you are typing
    $plain = '123'; // <-- change to the password you type
    $verify = password_verify($plain, $row['password']);
    echo "Verification with password '$plain': " . ($verify ? "✅ MATCHES" : "❌ DOES NOT MATCH") . "<br>";

    // Check if the stored hash is valid (starts with $2y$)
    if (substr($row['password'], 0, 4) === '$2y$') {
        echo "✅ Hash format looks correct.<br>";
    } else {
        echo "❌ WARNING: Password is NOT hashed (does not start with \$2y\$).<br>";
    }

    // If technician, check technicians table
    if ($row['role_id'] == 2) {
        $tech = $db->prepare("SELECT * FROM technicians WHERE user_id = ?");
        $tech->bind_param("i", $row['user_id']);
        $tech->execute();
        $t = $tech->get_result()->fetch_assoc();
        if ($t) {
            echo "✅ Technician record found (technician_id: " . $t['technician_id'] . ")<br>";
        } else {
            echo "❌ No technician record – user cannot log in as technician.<br>";
        }
    }
} else {
    echo "❌ User with email '$email' not found.";
}
?>
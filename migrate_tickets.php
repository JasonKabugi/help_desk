<?php
// migrate_tickets.php - Repoint tickets.technician_id at users(user_id) instead of
// technicians(technician_id), so tickets can be assigned to any employee.
// Also adds deadline and date_issued columns.
// Run this once in the browser, then delete it.

require_once 'config/db.php';

$db = Database::getInstance()->getConnection();

function columnExists($db, $table, $column) {
    $result = $db->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
    return $result && $result->num_rows > 0;
}

function fkExists($db, $table, $constraintName) {
    $result = $db->query("
        SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS
        WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = '$table'
        AND CONSTRAINT_NAME = '$constraintName'
        AND CONSTRAINT_TYPE = 'FOREIGN KEY'
    ");
    return $result && $result->num_rows > 0;
}

// 1. Drop the old FK pointing technician_id -> technicians(technician_id)
if (fkExists($db, 'tickets', 'tickets_ibfk_2')) {
    if ($db->query("ALTER TABLE tickets DROP FOREIGN KEY tickets_ibfk_2")) {
        echo "✅ Dropped old FK 'tickets_ibfk_2' (technician_id -> technicians).<br>";
    } else {
        echo "❌ Failed to drop old FK: " . $db->error . "<br>";
    }
} else {
    echo "⚠️ 'tickets_ibfk_2' not found, skipping drop (may already be removed).<br>";
}

// 2. Add new FK pointing technician_id -> users(user_id)
$newFkExists = $db->query("
    SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'tickets'
    AND COLUMN_NAME = 'technician_id'
    AND REFERENCED_TABLE_NAME = 'users'
");
if ($newFkExists && $newFkExists->num_rows == 0) {
    if ($db->query("ALTER TABLE tickets ADD CONSTRAINT tickets_technician_user_fk FOREIGN KEY (technician_id) REFERENCES users(user_id) ON DELETE SET NULL")) {
        echo "✅ Added new FK: technician_id -> users(user_id).<br>";
    } else {
        echo "❌ Failed to add new FK: " . $db->error . "<br>";
    }
} else {
    echo "⚠️ technician_id already references users, skipping.<br>";
}

// 3. Add deadline
if (!columnExists($db, 'tickets', 'deadline')) {
    $db->query("ALTER TABLE tickets ADD COLUMN deadline DATE NULL AFTER priority");
    echo "✅ Added 'deadline' column.<br>";
} else {
    echo "⚠️ 'deadline' already exists, skipping.<br>";
}

// 4. Add date_issued
if (!columnExists($db, 'tickets', 'date_issued')) {
    $db->query("ALTER TABLE tickets ADD COLUMN date_issued DATE NOT NULL DEFAULT (CURRENT_DATE) AFTER deadline");
    echo "✅ Added 'date_issued' column.<br>";
} else {
    echo "⚠️ 'date_issued' already exists, skipping.<br>";
}

echo "<br>Migration complete. <a href='employee/create_ticket.php'>Go create a ticket</a>";

// 5. Optional: the 'technicians' table itself is no longer referenced by tickets.
// Only drop it if nothing else in your app (e.g. a technician dashboard) still uses it.
// $db->query("DROP TABLE technicians");
?>
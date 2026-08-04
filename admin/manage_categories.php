<?php
// admin/manage_categories.php - Manage categories

require_once __DIR__ . '/../includes/session.php';
checkLogin();
checkRole([1]);

require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance()->getConnection();

// Handle Add, Edit, Delete
if (isset($_GET['delete']) && intval($_GET['delete']) > 0) {
    $id = intval($_GET['delete']);
    $stmt = $db->prepare("DELETE FROM categories WHERE category_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Category deleted.";
        $_SESSION['msg_type'] = 'success';
        logActivity($_SESSION['user_id'], "Deleted category ID $id");
    } else {
        $_SESSION['message'] = "Cannot delete category (maybe in use).";
        $_SESSION['msg_type'] = 'danger';
    }
    header("Location: manage_categories.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['category_name']);
    $edit_id = intval($_POST['edit_id'] ?? 0);
    if (empty($name)) {
        $_SESSION['message'] = "Category name is required.";
        $_SESSION['msg_type'] = 'danger';
    } else {
        if ($edit_id > 0) {
            $stmt = $db->prepare("UPDATE categories SET category_name = ? WHERE category_id = ?");
            $stmt->bind_param("si", $name, $edit_id);
            if ($stmt->execute()) {
                $_SESSION['message'] = "Category updated.";
                $_SESSION['msg_type'] = 'success';
                logActivity($_SESSION['user_id'], "Updated category ID $edit_id");
            } else {
                $_SESSION['message'] = "Update failed.";
                $_SESSION['msg_type'] = 'danger';
            }
        } else {
            $stmt = $db->prepare("INSERT INTO categories (category_name) VALUES (?)");
            $stmt->bind_param("s", $name);
            if ($stmt->execute()) {
                $_SESSION['message'] = "Category added.";
                $_SESSION['msg_type'] = 'success';
                logActivity($_SESSION['user_id'], "Added category: $name");
            } else {
                $_SESSION['message'] = "Add failed.";
                $_SESSION['msg_type'] = 'danger';
            }
        }
    }
    header("Location: manage_categories.php");
    exit();
}

$categories = $db->query("SELECT * FROM categories ORDER BY category_name")->fetch_all(MYSQLI_ASSOC);

include_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mt-4">Manage Categories</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
    <li class="breadcrumb-item active">Categories</li>
</ol>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-plus-circle me-1"></i> Add New Category</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label for="category_name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="category_name" name="category_name" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-list me-1"></i> Existing Categories</div>
            <div class="card-body">
                <ul class="list-group">
                    <?php foreach ($categories as $cat): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?php echo htmlspecialchars($cat['category_name']); ?>
                            <div>
                                <a href="manage_categories.php?edit=<?php echo $cat['category_id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                                <a href="manage_categories.php?delete=<?php echo $cat['category_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')"><i class="bi bi-trash"></i></a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                    <?php if (empty($categories)): ?>
                        <li class="list-group-item text-center">No categories yet.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
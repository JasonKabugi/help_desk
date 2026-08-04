<?php

require_once __DIR__ . '/../includes/session.php';
checkLogin();
checkRole([3]);

require_once __DIR__ . '/../includes/functions.php';

$db = Database::getInstance()->getConnection();
$user_id = $_SESSION['user_id'];

// Pagination
$perPage = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $perPage;

$countResult = $db->prepare("SELECT COUNT(*) as total FROM tickets WHERE user_id = ?");
$countResult->bind_param("i", $user_id);
$countResult->execute();
$total = $countResult->get_result()->fetch_assoc()['total'];
$totalPages = ceil($total / $perPage);

$stmt = $db->prepare("SELECT t.*, cat.category_name, u.fullname as technician_name 
                      FROM tickets t 
                      LEFT JOIN categories cat ON t.category_id = cat.category_id 
                      LEFT JOIN technicians tech ON t.technician_id = tech.technician_id 
                      LEFT JOIN users u ON tech.user_id = u.user_id 
                      WHERE t.user_id = ? 
                      ORDER BY t.created_at DESC LIMIT ? OFFSET ?");
$stmt->bind_param("iii", $user_id, $perPage, $offset);
$stmt->execute();
$tickets = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include_once __DIR__ . '/../includes/header.php';
?>

<h1 class="mt-4">My Tickets</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
    <li class="breadcrumb-item active">Tickets</li>
</ol>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-table me-1"></i> Ticket List</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Technician</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td><?php echo $ticket['ticket_id']; ?></td>
                            <td><?php echo htmlspecialchars($ticket['title']); ?></td>
                            <td><?php echo htmlspecialchars($ticket['category_name']); ?></td>
                            <td><span class="badge <?php echo getPriorityBadge($ticket['priority']); ?>"><?php echo $ticket['priority']; ?></span></td>
                            <td><span class="badge <?php echo getStatusBadge($ticket['status']); ?>"><?php echo $ticket['status']; ?></span></td>
                            <td><?php echo htmlspecialchars($ticket['technician_name'] ?? 'Not Assigned'); ?></td>
                            <td><?php echo date('d M Y', strtotime($ticket['created_at'])); ?></td>
                            <td><a href="ticket_details.php?id=<?php echo $ticket['ticket_id']; ?>" class="btn btn-sm btn-info">View</a></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($tickets)): ?>
                        <tr><td colspan="8" class="text-center">No tickets.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if ($totalPages > 1): ?>
            <nav>
                <ul class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
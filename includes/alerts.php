<?php
if (isset($_SESSION['message'])) {
    $msg = $_SESSION['message'];
    $type = $_SESSION['msg_type'] ?? 'info';
    unset($_SESSION['message'], $_SESSION['msg_type']);
    ?>
    <div class="alert alert-<?php echo $type; ?> alert-dismissible fade show my-3" role="alert">
        <?php echo htmlspecialchars($msg); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php
}
?>
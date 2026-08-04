<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICT Helpdesk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS – ABSOLUTE PATH -->
    <link rel="stylesheet" href="/ict_helpdesk/assets/css/style.css">
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <?php include_once __DIR__ . '/sidebar.php'; ?>
        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Topbar -->
            <?php include_once __DIR__ . '/topbar.php'; ?>
            <div class="container-fluid px-4">
                <!-- Alerts -->
                <?php include_once __DIR__ . '/alerts.php'; ?>
                <!-- Page content begins -->
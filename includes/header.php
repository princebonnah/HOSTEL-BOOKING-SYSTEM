<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
$unread_count = 0;
if (isset($_SESSION['user_id']) && isset($pdo)) {
    $stmtNotif = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmtNotif->execute([$_SESSION['user_id']]);
    $unread_count = (int)$stmtNotif->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' | HostelHub Ghana' : 'HostelHub Ghana - Student Accommodation Platform' ?></title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- AOS Scroll Animation Library -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Custom HostelHub CSS -->
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<!-- Preloader -->
<div id="page-loader">
    <div class="loader-spinner"></div>
</div>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center fw-bold fs-4 text-primary-brand" href="<?= BASE_URL ?>/index.php">
            <span class="brand-icon me-2"><i class="bi bi-buildings-fill"></i></span>
            <span>Hostel<span class="text-accent">Hub</span></span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-medium">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'index.php' ? 'active fw-bold' : '' ?>" href="<?= BASE_URL ?>/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'hostels.php' ? 'active fw-bold' : '' ?>" href="<?= BASE_URL ?>/hostels.php">Explore Hostels</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/index.php#locations">Locations</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/index.php#how-it-works">How It Works</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="<?= BASE_URL ?>/admin/dashboard.php" class="btn btn-brand btn-sm px-3 rounded-pill">
                            <i class="bi bi-speedometer2 me-1"></i> Admin Dashboard
                        </a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/student/dashboard.php" class="btn btn-outline-brand btn-sm px-3 rounded-pill position-relative">
                            <i class="bi bi-person-circle me-1"></i> Dashboard
                            <?php if ($unread_count > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?= $unread_count ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>/logout.php" class="btn btn-light btn-sm px-3 rounded-pill text-danger fw-semibold">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login.php" class="btn btn-link text-dark text-decoration-none fw-semibold px-3">Log In</a>
                    <a href="<?= BASE_URL ?>/register.php" class="btn btn-brand px-4 rounded-pill fw-semibold shadow-sm">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

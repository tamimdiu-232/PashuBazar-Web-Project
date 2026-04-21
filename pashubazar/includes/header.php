<?php
// includes/header.php
// Common HTML header, meta tags, Bootstrap CSS, and Navbar
// Included on every page
if (session_status() === PHP_SESSION_NONE) session_start();
$siteUrl = defined('SITE_URL') ? SITE_URL : 'http://localhost/pashubazar';
$role = $_SESSION['role'] ?? '';
$loggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? SITE_NAME ?></title>

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tiro+Bangla&family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= $siteUrl ?>/assets/css/style.css">
</head>
<body>

<!-- ===== TOP ANNOUNCEMENT BAR ===== -->
<div class="announcement-bar text-center py-1">
    <small><i class="bi bi-star-fill text-warning"></i> Eid ul-Adha Special — Qurbani Animals Available Now! &nbsp;|&nbsp; Free Delivery within City</small>
</div>

<!-- ===== MAIN NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNav">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $siteUrl ?>/index.php">
            <span class="brand-icon">🐄</span>
            <div>
                <span class="brand-name">PashuBazar</span>
                <small class="brand-tagline d-block">পশু বাজার</small>
            </div>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <!-- Center Nav Links -->
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $siteUrl ?>/index.php"><i class="bi bi-house-door"></i> Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $siteUrl ?>/pages/listings.php"><i class="bi bi-grid"></i> Browse Animals</a>
                </li>
                <?php if ($loggedIn && $role === 'buyer'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $siteUrl ?>/buyer/dashboard.php"><i class="bi bi-speedometer2"></i> My Dashboard</a>
                </li>
                <?php elseif ($loggedIn && $role === 'seller'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $siteUrl ?>/seller/dashboard.php"><i class="bi bi-speedometer2"></i> My Dashboard</a>
                </li>
                <?php elseif ($loggedIn && $role === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $siteUrl ?>/admin/dashboard.php"><i class="bi bi-shield-check"></i> Admin Panel</a>
                </li>
                <?php endif; ?>
            </ul>

            <!-- Right Auth Buttons -->
            <div class="d-flex align-items-center gap-2">
                <?php if ($loggedIn): ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= clean($_SESSION['name']) ?>
                            <span class="badge ms-1 role-badge role-<?= $role ?>"><?= ucfirst($role) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if ($role === 'seller'): ?>
                            <li><a class="dropdown-item" href="<?= $siteUrl ?>/seller/dashboard.php"><i class="bi bi-grid-3x3-gap"></i> Dashboard</a></li>
                            <li><a class="dropdown-item" href="<?= $siteUrl ?>/seller/add_livestock.php"><i class="bi bi-plus-circle"></i> Add Animal</a></li>
                            <?php elseif ($role === 'buyer'): ?>
                            <li><a class="dropdown-item" href="<?= $siteUrl ?>/buyer/dashboard.php"><i class="bi bi-grid-3x3-gap"></i> My Requests</a></li>
                            <?php elseif ($role === 'admin'): ?>
                            <li><a class="dropdown-item" href="<?= $siteUrl ?>/admin/dashboard.php"><i class="bi bi-shield"></i> Admin Panel</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= $siteUrl ?>/pages/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= $siteUrl ?>/pages/login.php" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                    <a href="<?= $siteUrl ?>/pages/register.php" class="btn btn-warning btn-sm fw-semibold">
                        <i class="bi bi-person-plus"></i> Register
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
<?php if (isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show mb-0 rounded-0 text-center" role="alert">
    <i class="bi bi-check-circle-fill"></i> <?= $_SESSION['success'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['success']); endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show mb-0 rounded-0 text-center" role="alert">
    <i class="bi bi-exclamation-triangle-fill"></i> <?= $_SESSION['error'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['error']); endif; ?>

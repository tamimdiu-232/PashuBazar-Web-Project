<?php
// buyer/dashboard.php — Buyer Dashboard
require_once '../includes/config.php';
requireRole('buyer');

$buyer_id = $_SESSION['user_id'];

// Stats
$totalRequests  = $conn->query("SELECT COUNT(*) FROM requests WHERE buyer_id=$buyer_id")->fetch_row()[0];
$pendingReq     = $conn->query("SELECT COUNT(*) FROM requests WHERE buyer_id=$buyer_id AND status='pending'")->fetch_row()[0];
$acceptedReq    = $conn->query("SELECT COUNT(*) FROM requests WHERE buyer_id=$buyer_id AND status='accepted'")->fetch_row()[0];
$completedReq   = $conn->query("SELECT COUNT(*) FROM requests WHERE buyer_id=$buyer_id AND status='completed'")->fetch_row()[0];

// All requests with livestock details
$reqSQL = "SELECT r.*, l.name as animal_name, l.type, l.price, l.image, l.location, l.weight,
                  u.name as seller_name, u.phone as seller_phone
           FROM requests r
           JOIN livestock l ON r.livestock_id = l.id
           JOIN users u ON l.seller_id = u.id
           WHERE r.buyer_id = ?
           ORDER BY r.created_at DESC";
$stmt = $conn->prepare($reqSQL);
$stmt->bind_param('i', $buyer_id);
$stmt->execute();
$requests = $stmt->get_result();

$typeEmojis = ['cow'=>'🐄','goat'=>'🐐','sheep'=>'🐑','camel'=>'🐪','buffalo'=>'🦬','other'=>'🐾'];
$pageTitle  = 'Buyer Dashboard — PashuBazar';
include '../includes/header.php';
?>

<div class="dashboard-header">
    <div class="container">
        <div class="d-flex align-items-center gap-3">
            <div style="font-size:2.5rem">🛒</div>
            <div>
                <h4 class="mb-0 fw-bold">Buyer Dashboard</h4>
                <p class="mb-0 opacity-75">Welcome back, <?= clean($_SESSION['name']) ?>!</p>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">

        <!-- ── Sidebar ── -->
        <div class="col-lg-3">
            <div class="dashboard-sidebar">
                <div class="sidebar-user">
                    <div class="avatar">👤</div>
                    <div class="fw-bold"><?= clean($_SESSION['name']) ?></div>
                    <small class="opacity-75"><?= clean($_SESSION['email']) ?></small>
                    <div><span class="badge bg-primary mt-1">Buyer</span></div>
                </div>
                <nav class="sidebar-nav">
                    <ul class="nav flex-column py-2">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                <i class="bi bi-grid-3x3-gap"></i> My Requests
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/listings.php">
                                <i class="bi bi-search"></i> Browse Animals
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="../pages/logout.php">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <!-- ── Main Content ── -->
        <div class="col-lg-9">

            <!-- Stats -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card blue text-center">
                        <div class="stat-icon">📋</div>
                        <div class="stat-number"><?= $totalRequests ?></div>
                        <div class="stat-label">Total Requests</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card yellow text-center">
                        <div class="stat-icon">⏳</div>
                        <div class="stat-number"><?= $pendingReq ?></div>
                        <div class="stat-label">Pending</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card green text-center">
                        <div class="stat-icon">✅</div>
                        <div class="stat-number"><?= $acceptedReq ?></div>
                        <div class="stat-label">Accepted</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card blue text-center">
                        <div class="stat-icon">🤝</div>
                        <div class="stat-number"><?= $completedReq ?></div>
                        <div class="stat-label">Completed</div>
                    </div>
                </div>
            </div>

            <!-- Quick Action -->
            <div class="alert alert-success d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                <span><i class="bi bi-search"></i> Looking for an animal to buy for Qurbani?</span>
                <a href="../pages/listings.php" class="btn btn-success btn-sm fw-bold">
                    Browse Animals <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <!-- My Requests Table -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-list-check text-success"></i> My Purchase Requests</h5>
            </div>

            <?php if ($requests->num_rows === 0): ?>
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <h5>No requests yet</h5>
                <p>Browse animals and send a purchase request to get started!</p>
                <a href="../pages/listings.php" class="btn btn-success">Browse Now</a>
            </div>
            <?php else: ?>
            <div class="row g-3">
            <?php while ($req = $requests->fetch_assoc()):
                $emoji = $typeEmojis[$req['type']] ?? '🐾';
            ?>
                <div class="col-12">
                    <div class="livestock-card flex-row" style="flex-direction:row !important;">
                        <div style="width:110px;min-width:110px;overflow:hidden;border-radius:12px 0 0 12px;">
                            <img src="<?= getImageUrl($req['image']) ?>"
                                 style="width:100%;height:100%;object-fit:cover;"
                                 onerror="this.src='https://via.placeholder.com/110x90/e8f5ee/1a6e3c?text=<?= urlencode($emoji) ?>'">
                        </div>
                        <div class="card-body d-flex align-items-center gap-3 flex-wrap" style="flex-direction:row!important;">
                            <div class="flex-fill">
                                <div class="fw-bold"><?= $emoji ?> <?= clean($req['animal_name']) ?></div>
                                <div class="text-success fw-bold"><?= formatPrice($req['price']) ?></div>
                                <small class="text-muted">
                                    <i class="bi bi-person"></i> <?= clean($req['seller_name']) ?>
                                    <?php if ($req['seller_phone']): ?>
                                    &nbsp;|&nbsp; <i class="bi bi-telephone"></i> <?= clean($req['seller_phone']) ?>
                                    <?php endif; ?>
                                </small><br>
                                <small class="text-muted">
                                    <i class="bi bi-geo-alt"></i> <?= clean($req['location']) ?>
                                    &nbsp;|&nbsp; <i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($req['created_at'])) ?>
                                </small>
                            </div>
                            <div class="text-end">
                                <?= statusBadge($req['status']) ?>
                                <div class="mt-2">
                                    <a href="../pages/livestock_detail.php?id=<?= $req['livestock_id'] ?>"
                                       class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

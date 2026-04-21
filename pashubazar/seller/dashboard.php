<?php
// seller/dashboard.php — Seller Dashboard
require_once '../includes/config.php';
requireRole('seller');

$seller_id = $_SESSION['user_id'];

// Stats
$totalListings  = $conn->query("SELECT COUNT(*) FROM livestock WHERE seller_id=$seller_id")->fetch_row()[0];
$approvedL      = $conn->query("SELECT COUNT(*) FROM livestock WHERE seller_id=$seller_id AND status='approved'")->fetch_row()[0];
$pendingL       = $conn->query("SELECT COUNT(*) FROM livestock WHERE seller_id=$seller_id AND status='pending'")->fetch_row()[0];
$totalRequests  = $conn->query("SELECT COUNT(*) FROM requests r JOIN livestock l ON r.livestock_id=l.id WHERE l.seller_id=$seller_id")->fetch_row()[0];
$pendingReqs    = $conn->query("SELECT COUNT(*) FROM requests r JOIN livestock l ON r.livestock_id=l.id WHERE l.seller_id=$seller_id AND r.status='pending'")->fetch_row()[0];

// My Listings
$listSQL = "SELECT * FROM livestock WHERE seller_id=? ORDER BY created_at DESC";
$stmt = $conn->prepare($listSQL);
$stmt->bind_param('i', $seller_id);
$stmt->execute();
$listings = $stmt->get_result();

// Incoming Requests
$reqSQL = "SELECT r.*, l.name as animal_name, l.type, l.price, u.name as buyer_name, u.email as buyer_email, u.phone as buyer_phone
           FROM requests r
           JOIN livestock l ON r.livestock_id = l.id
           JOIN users u ON r.buyer_id = u.id
           WHERE l.seller_id = ?
           ORDER BY r.created_at DESC";
$stmtR = $conn->prepare($reqSQL);
$stmtR->bind_param('i', $seller_id);
$stmtR->execute();
$requests = $stmtR->get_result();

// ── Handle request status update ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_request'])) {
    $req_id    = intval($_POST['req_id'] ?? 0);
    $newStatus = clean($_POST['new_status'] ?? '');
    $allowed   = ['accepted', 'rejected', 'completed'];

    if ($req_id && in_array($newStatus, $allowed)) {
        $upd = $conn->prepare("UPDATE requests r 
                                JOIN livestock l ON r.livestock_id = l.id 
                                SET r.status = ? 
                                WHERE r.id = ? AND l.seller_id = ?");
        $upd->bind_param('sii', $newStatus, $req_id, $seller_id);
        $upd->execute();
        $_SESSION['success'] = 'Request status updated!';
    }
    redirect(SITE_URL . '/seller/dashboard.php');
}

$typeEmojis = ['cow'=>'🐄','goat'=>'🐐','sheep'=>'🐑','camel'=>'🐪','buffalo'=>'🦬','other'=>'🐾'];
$pageTitle  = 'Seller Dashboard — PashuBazar';
include '../includes/header.php';
?>

<div class="dashboard-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div style="font-size:2.5rem">🏪</div>
                <div>
                    <h4 class="mb-0 fw-bold">Seller Dashboard</h4>
                    <p class="mb-0 opacity-75">Manage your livestock listings</p>
                </div>
            </div>
            <a href="add_livestock.php" class="btn btn-warning fw-bold">
                <i class="bi bi-plus-circle-fill"></i> Add New Animal
            </a>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">

        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="dashboard-sidebar">
                <div class="sidebar-user">
                    <div class="avatar">🏪</div>
                    <div class="fw-bold"><?= clean($_SESSION['name']) ?></div>
                    <small class="opacity-75"><?= clean($_SESSION['email']) ?></small>
                    <div><span class="badge role-badge role-seller mt-1">Seller</span></div>
                </div>
                <nav class="sidebar-nav">
                    <ul class="nav flex-column py-2">
                        <li><a class="nav-link active" href="dashboard.php"><i class="bi bi-grid-3x3-gap"></i> My Listings</a></li>
                        <li><a class="nav-link" href="add_livestock.php"><i class="bi bi-plus-circle"></i> Add Animal</a></li>
                        <li><a class="nav-link" href="dashboard.php#requests"><i class="bi bi-inbox"></i> Purchase Requests <span class="badge bg-danger"><?= $pendingReqs ?></span></a></li>
                        <li><a class="nav-link text-danger" href="../pages/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">

            <!-- Stats Row -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card green text-center">
                        <div class="stat-icon">📋</div>
                        <div class="stat-number"><?= $totalListings ?></div>
                        <div class="stat-label">Total Listings</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card green text-center">
                        <div class="stat-icon">✅</div>
                        <div class="stat-number"><?= $approvedL ?></div>
                        <div class="stat-label">Approved</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card yellow text-center">
                        <div class="stat-icon">⏳</div>
                        <div class="stat-number"><?= $pendingL ?></div>
                        <div class="stat-label">Pending</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card red text-center">
                        <div class="stat-icon">📩</div>
                        <div class="stat-number"><?= $pendingReqs ?></div>
                        <div class="stat-label">New Requests</div>
                    </div>
                </div>
            </div>

            <!-- My Listings -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-list-ul text-success"></i> My Livestock Listings</h5>
                <a href="add_livestock.php" class="btn btn-success btn-sm">
                    <i class="bi bi-plus"></i> Add Animal
                </a>
            </div>

            <?php if ($listings->num_rows === 0): ?>
            <div class="empty-state mb-4">
                <div class="empty-icon">🐄</div>
                <h5>No listings yet</h5>
                <p>Add your first animal to start selling!</p>
                <a href="add_livestock.php" class="btn btn-success">Add First Animal</a>
            </div>
            <?php else: ?>
            <div class="table-card mb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Animal</th>
                                <th>Type</th>
                                <th>Price</th>
                                <th>Weight</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $listings->data_seek(0); while ($item = $listings->fetch_assoc()):
                            $emoji = $typeEmojis[$item['type']] ?? '🐾';
                        ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= $emoji ?> <?= clean($item['name']) ?></div>
                                    <small class="text-muted"><i class="bi bi-geo-alt"></i> <?= clean($item['location']) ?></small>
                                </td>
                                <td><span class="badge bg-secondary"><?= ucfirst($item['type']) ?></span></td>
                                <td class="fw-bold text-success"><?= formatPrice($item['price']) ?></td>
                                <td><?= $item['weight'] ?> kg</td>
                                <td><?= statusBadge($item['status']) ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="../pages/livestock_detail.php?id=<?= $item['id'] ?>"
                                           class="btn btn-sm btn-outline-success" title="View"><i class="bi bi-eye"></i></a>
                                        <a href="edit_livestock.php?id=<?= $item['id'] ?>"
                                           class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <a href="delete_livestock.php?id=<?= $item['id'] ?>"
                                           class="btn btn-sm btn-outline-danger btn-confirm-delete" title="Delete"><i class="bi bi-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <!-- Purchase Requests -->
            <h5 class="fw-bold mb-3" id="requests">
                <i class="bi bi-inbox-fill text-success"></i> Purchase Requests
                <?php if ($pendingReqs > 0): ?>
                <span class="badge bg-danger ms-2"><?= $pendingReqs ?> new</span>
                <?php endif; ?>
            </h5>

            <?php if ($requests->num_rows === 0): ?>
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <h5>No requests yet</h5>
                <p>Requests will appear here when buyers are interested in your animals.</p>
            </div>
            <?php else: ?>
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Animal</th>
                                <th>Buyer</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $requests->data_seek(0); while ($req = $requests->fetch_assoc()):
                            $emoji = $typeEmojis[$req['type']] ?? '🐾';
                        ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= $emoji ?> <?= clean($req['animal_name']) ?></div>
                                    <small class="text-success fw-bold"><?= formatPrice($req['price']) ?></small>
                                </td>
                                <td>
                                    <div><?= clean($req['buyer_name']) ?></div>
                                    <small class="text-muted"><?= clean($req['buyer_email']) ?></small>
                                    <?php if ($req['buyer_phone']): ?>
                                    <div><small class="text-success"><i class="bi bi-telephone"></i> <?= clean($req['buyer_phone']) ?></small></div>
                                    <?php endif; ?>
                                </td>
                                <td><small><?= date('d M Y', strtotime($req['created_at'])) ?></small></td>
                                <td><?= statusBadge($req['status']) ?></td>
                                <td>
                                    <?php if ($req['status'] === 'pending'): ?>
                                    <form method="POST" class="d-flex gap-1">
                                        <input type="hidden" name="req_id" value="<?= $req['id'] ?>">
                                        <button name="update_request" type="submit" value="1"
                                                onclick="document.querySelector('[name=new_status]').value='accepted'"
                                                class="btn btn-sm btn-success">✓ Accept</button>
                                        <button name="update_request" type="submit" value="1"
                                                onclick="document.querySelector('[name=new_status]').value='rejected'"
                                                class="btn btn-sm btn-danger">✗ Reject</button>
                                        <input type="hidden" name="new_status" value="accepted">
                                    </form>
                                    <?php elseif ($req['status'] === 'accepted'): ?>
                                    <form method="POST">
                                        <input type="hidden" name="req_id" value="<?= $req['id'] ?>">
                                        <input type="hidden" name="new_status" value="completed">
                                        <button name="update_request" type="submit" class="btn btn-sm btn-info text-white">
                                            🤝 Mark Complete
                                        </button>
                                    </form>
                                    <?php else: ?>
                                    <span class="text-muted small">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<?php
// admin/dashboard.php — Admin Control Panel
require_once '../includes/config.php';
requireRole('admin');

// ── Stats ────────────────────────────────────────────────────
$totalUsers     = $conn->query("SELECT COUNT(*) FROM users WHERE role != 'admin'")->fetch_row()[0];
$totalSellers   = $conn->query("SELECT COUNT(*) FROM users WHERE role='seller'")->fetch_row()[0];
$totalBuyers    = $conn->query("SELECT COUNT(*) FROM users WHERE role='buyer'")->fetch_row()[0];
$totalListings  = $conn->query("SELECT COUNT(*) FROM livestock")->fetch_row()[0];
$pendingL       = $conn->query("SELECT COUNT(*) FROM livestock WHERE status='pending'")->fetch_row()[0];
$approvedL      = $conn->query("SELECT COUNT(*) FROM livestock WHERE status='approved'")->fetch_row()[0];
$totalRequests  = $conn->query("SELECT COUNT(*) FROM requests")->fetch_row()[0];
$blockedUsers   = $conn->query("SELECT COUNT(*) FROM users WHERE is_blocked=1")->fetch_row()[0];

// ── Handle Actions ───────────────────────────────────────────
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = clean($_GET['action']);
    $target = intval($_GET['id']);

    switch ($action) {
        case 'approve_listing':
            $conn->query("UPDATE livestock SET status='approved' WHERE id=$target");
            $_SESSION['success'] = 'Listing approved!';
            break;
        case 'reject_listing':
            $conn->query("UPDATE livestock SET status='rejected' WHERE id=$target");
            $_SESSION['success'] = 'Listing rejected.';
            break;
        case 'delete_listing':
            // Get image first
            $img = $conn->query("SELECT image FROM livestock WHERE id=$target")->fetch_row()[0] ?? '';
            if ($img && $img !== 'default.jpg' && file_exists(UPLOAD_DIR . $img)) {
                @unlink(UPLOAD_DIR . $img);
            }
            $conn->query("DELETE FROM livestock WHERE id=$target");
            $_SESSION['success'] = 'Listing deleted.';
            break;
        case 'block_user':
            $conn->query("UPDATE users SET is_blocked = 1 - is_blocked WHERE id=$target AND role != 'admin'");
            $_SESSION['success'] = 'User block status toggled.';
            break;
        case 'delete_user':
            $conn->query("DELETE FROM users WHERE id=$target AND role != 'admin'");
            $_SESSION['success'] = 'User deleted.';
            break;
    }
    redirect(SITE_URL . '/admin/dashboard.php');
}

// ── Data for tables ───────────────────────────────────────────
// All users
$users = $conn->query("SELECT * FROM users WHERE role != 'admin' ORDER BY created_at DESC");

// All livestock
$livestock = $conn->query("SELECT l.*, u.name as seller_name 
                           FROM livestock l 
                           JOIN users u ON l.seller_id = u.id 
                           ORDER BY l.created_at DESC");

// All requests
$requests = $conn->query("SELECT r.*, 
                           b.name as buyer_name,
                           l.name as animal_name, l.type, l.price,
                           s.name as seller_name
                           FROM requests r
                           JOIN users b ON r.buyer_id = b.id
                           JOIN livestock l ON r.livestock_id = l.id
                           JOIN users s ON l.seller_id = s.id
                           ORDER BY r.created_at DESC LIMIT 50");

$typeEmojis = ['cow'=>'🐄','goat'=>'🐐','sheep'=>'🐑','camel'=>'🐪','buffalo'=>'🦬','other'=>'🐾'];
$pageTitle  = 'Admin Dashboard — PashuBazar';
include '../includes/header.php';
?>

<div class="dashboard-header">
    <div class="container">
        <div class="d-flex align-items-center gap-3">
            <div style="font-size:2.5rem">🛡️</div>
            <div>
                <h4 class="mb-0 fw-bold">Admin Control Panel</h4>
                <p class="mb-0 opacity-75">PashuBazar Management System</p>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">

        <!-- Sidebar -->
        <div class="col-lg-2">
            <div class="dashboard-sidebar sticky-top" style="top:80px;">
                <div class="sidebar-user" style="padding:1rem;">
                    <div class="avatar" style="width:44px;height:44px;font-size:1.2rem;">🛡️</div>
                    <div class="fw-bold small mt-1">Admin</div>
                </div>
                <nav class="sidebar-nav">
                    <ul class="nav flex-column py-2" style="font-size:0.85rem;">
                        <li><a class="nav-link" href="#overview"><i class="bi bi-speedometer2"></i> Overview</a></li>
                        <li><a class="nav-link" href="#listings"><i class="bi bi-grid"></i> Listings</a></li>
                        <li><a class="nav-link" href="#users"><i class="bi bi-people"></i> Users</a></li>
                        <li><a class="nav-link" href="#requests"><i class="bi bi-inbox"></i> Requests</a></li>
                        <li><a class="nav-link text-danger" href="../pages/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-10">

            <!-- Stats Row -->
            <div class="row g-3 mb-4" id="overview">
                <div class="col-6 col-md-3">
                    <div class="stat-card blue text-center">
                        <div class="stat-icon">👥</div>
                        <div class="stat-number"><?= $totalUsers ?></div>
                        <div class="stat-label">Total Users</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card green text-center">
                        <div class="stat-icon">🐄</div>
                        <div class="stat-number"><?= $totalListings ?></div>
                        <div class="stat-label">Total Listings</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card yellow text-center">
                        <div class="stat-icon">⏳</div>
                        <div class="stat-number"><?= $pendingL ?></div>
                        <div class="stat-label">Pending Approval</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card red text-center">
                        <div class="stat-icon">📩</div>
                        <div class="stat-number"><?= $totalRequests ?></div>
                        <div class="stat-label">Total Requests</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card green text-center">
                        <div class="stat-icon">🏪</div>
                        <div class="stat-number"><?= $totalSellers ?></div>
                        <div class="stat-label">Sellers</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card blue text-center">
                        <div class="stat-icon">🛒</div>
                        <div class="stat-number"><?= $totalBuyers ?></div>
                        <div class="stat-label">Buyers</div>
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
                    <div class="stat-card red text-center">
                        <div class="stat-icon">🚫</div>
                        <div class="stat-number"><?= $blockedUsers ?></div>
                        <div class="stat-label">Blocked Users</div>
                    </div>
                </div>
            </div>

            <!-- ── Manage Livestock ── -->
            <h5 class="fw-bold mb-3" id="listings">
                <i class="bi bi-grid text-success"></i> Manage Livestock Listings
            </h5>
            <div class="table-card mb-5">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Animal</th>
                                <th>Seller</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($livestock->num_rows === 0): ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">No listings found.</td></tr>
                        <?php else:
                            while ($item = $livestock->fetch_assoc()):
                                $emoji = $typeEmojis[$item['type']] ?? '🐾';
                        ?>
                            <tr>
                                <td><small class="text-muted">#<?= $item['id'] ?></small></td>
                                <td>
                                    <div class="fw-semibold"><?= $emoji ?> <?= clean($item['name']) ?></div>
                                    <small class="text-muted"><?= ucfirst($item['type']) ?> · <?= $item['weight'] ?>kg · <?= clean($item['location']) ?></small>
                                </td>
                                <td><?= clean($item['seller_name']) ?></td>
                                <td class="fw-bold text-success"><?= formatPrice($item['price']) ?></td>
                                <td><?= statusBadge($item['status']) ?></td>
                                <td><small><?= date('d M Y', strtotime($item['created_at'])) ?></small></td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <a href="../pages/livestock_detail.php?id=<?= $item['id'] ?>"
                                           class="btn btn-sm btn-outline-secondary" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if ($item['status'] === 'pending'): ?>
                                        <a href="dashboard.php?action=approve_listing&id=<?= $item['id'] ?>"
                                           class="btn btn-sm btn-success" title="Approve">
                                            <i class="bi bi-check-lg"></i>
                                        </a>
                                        <a href="dashboard.php?action=reject_listing&id=<?= $item['id'] ?>"
                                           class="btn btn-sm btn-warning" title="Reject">
                                            <i class="bi bi-x-lg"></i>
                                        </a>
                                        <?php elseif ($item['status'] === 'approved'): ?>
                                        <a href="dashboard.php?action=reject_listing&id=<?= $item['id'] ?>"
                                           class="btn btn-sm btn-warning" title="Suspend">
                                            <i class="bi bi-pause-fill"></i>
                                        </a>
                                        <?php elseif ($item['status'] === 'rejected'): ?>
                                        <a href="dashboard.php?action=approve_listing&id=<?= $item['id'] ?>"
                                           class="btn btn-sm btn-success" title="Approve">
                                            <i class="bi bi-check-lg"></i>
                                        </a>
                                        <?php endif; ?>
                                        <a href="dashboard.php?action=delete_listing&id=<?= $item['id'] ?>"
                                           class="btn btn-sm btn-danger btn-confirm-delete" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ── Manage Users ── -->
            <h5 class="fw-bold mb-3" id="users">
                <i class="bi bi-people-fill text-success"></i> Manage Users
            </h5>
            <div class="table-card mb-5">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($users->num_rows === 0): ?>
                            <tr><td colspan="8" class="text-center text-muted py-4">No users found.</td></tr>
                        <?php else:
                            $users->data_seek(0);
                            while ($user = $users->fetch_assoc()):
                        ?>
                            <tr <?= $user['is_blocked'] ? 'class="table-danger opacity-75"' : '' ?>>
                                <td><small class="text-muted">#<?= $user['id'] ?></small></td>
                                <td class="fw-semibold"><?= clean($user['name']) ?></td>
                                <td><small><?= clean($user['email']) ?></small></td>
                                <td><small><?= clean($user['phone'] ?? '—') ?></small></td>
                                <td>
                                    <?php if ($user['role'] === 'seller'): ?>
                                    <span class="badge bg-warning text-dark">Seller</span>
                                    <?php else: ?>
                                    <span class="badge bg-primary">Buyer</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($user['is_blocked']): ?>
                                    <span class="badge bg-danger">Blocked</span>
                                    <?php else: ?>
                                    <span class="badge bg-success">Active</span>
                                    <?php endif; ?>
                                </td>
                                <td><small><?= date('d M Y', strtotime($user['created_at'])) ?></small></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="dashboard.php?action=block_user&id=<?= $user['id'] ?>"
                                           class="btn btn-sm <?= $user['is_blocked'] ? 'btn-success' : 'btn-warning' ?> btn-confirm-block"
                                           title="<?= $user['is_blocked'] ? 'Unblock' : 'Block' ?>">
                                            <i class="bi bi-<?= $user['is_blocked'] ? 'unlock' : 'lock' ?>"></i>
                                        </a>
                                        <a href="dashboard.php?action=delete_user&id=<?= $user['id'] ?>"
                                           class="btn btn-sm btn-danger btn-confirm-delete" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ── All Requests ── -->
            <h5 class="fw-bold mb-3" id="requests">
                <i class="bi bi-inbox-fill text-success"></i> All Purchase Requests
            </h5>
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Animal</th>
                                <th>Buyer</th>
                                <th>Seller</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($requests->num_rows === 0): ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">No requests found.</td></tr>
                        <?php else:
                            while ($req = $requests->fetch_assoc()):
                                $emoji = $typeEmojis[$req['type']] ?? '🐾';
                        ?>
                            <tr>
                                <td><small class="text-muted">#<?= $req['id'] ?></small></td>
                                <td><?= $emoji ?> <?= clean($req['animal_name']) ?></td>
                                <td><?= clean($req['buyer_name']) ?></td>
                                <td><?= clean($req['seller_name']) ?></td>
                                <td class="text-success fw-bold"><?= formatPrice($req['price']) ?></td>
                                <td><?= statusBadge($req['status']) ?></td>
                                <td><small><?= date('d M Y', strtotime($req['created_at'])) ?></small></td>
                            </tr>
                        <?php endwhile; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div><!-- /.col-lg-10 -->
    </div><!-- /.row -->
</div>

<?php include '../includes/footer.php'; ?>

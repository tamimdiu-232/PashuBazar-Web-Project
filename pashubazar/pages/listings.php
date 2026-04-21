<?php
// pages/listings.php — Browse All Livestock Listings
require_once '../includes/config.php';
$pageTitle = 'Browse Animals — PashuBazar';

// ── Build filter conditions ──────────────────────────────────
$type     = clean($_GET['type']     ?? '');
$location = clean($_GET['location'] ?? '');
$minPrice = floatval($_GET['min_price'] ?? 0);
$maxPrice = floatval($_GET['max_price'] ?? 0);
$minWeight = floatval($_GET['min_weight'] ?? 0);
$sort     = clean($_GET['sort'] ?? 'newest');

$where = ["l.status = 'approved'"];
$params = [];
$types  = '';

if ($type) {
    $where[] = 'l.type = ?';
    $params[] = $type;
    $types .= 's';
}
if ($location) {
    $where[] = 'l.location LIKE ?';
    $params[] = "%$location%";
    $types .= 's';
}
if ($minPrice > 0) {
    $where[] = 'l.price >= ?';
    $params[] = $minPrice;
    $types .= 'd';
}
if ($maxPrice > 0) {
    $where[] = 'l.price <= ?';
    $params[] = $maxPrice;
    $types .= 'd';
}
if ($minWeight > 0) {
    $where[] = 'l.weight >= ?';
    $params[] = $minWeight;
    $types .= 'd';
}

$orderBy = match($sort) {
    'price_asc'  => 'l.price ASC',
    'price_desc' => 'l.price DESC',
    'weight'     => 'l.weight DESC',
    default      => 'l.created_at DESC',
};

$whereStr = implode(' AND ', $where);
$sql = "SELECT l.*, u.name as seller_name, u.phone as seller_phone 
        FROM livestock l 
        JOIN users u ON l.seller_id = u.id 
        WHERE $whereStr 
        ORDER BY $orderBy";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$count  = $result->num_rows;

$typeEmojis = ['cow'=>'🐄','goat'=>'🐐','sheep'=>'🐑','camel'=>'🐪','buffalo'=>'🦬','other'=>'🐾'];

include '../includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Browse Animals</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-4">
    <div class="row">
        <!-- ── Sidebar Filters ── -->
        <div class="col-lg-3 mb-4">
            <div class="form-card sticky-top" style="top:80px;">
                <h6 class="fw-bold mb-3"><i class="bi bi-funnel-fill text-success"></i> Filter Animals</h6>
                <form method="GET" action="listings.php">

                    <!-- Animal Type -->
                    <div class="mb-3">
                        <label class="form-label">Animal Type</label>
                        <select name="type" class="form-select form-select-sm">
                            <option value="">All Types</option>
                            <?php foreach ($typeEmojis as $k => $e): ?>
                            <option value="<?= $k ?>" <?= ($type === $k) ? 'selected' : '' ?>>
                                <?= $e ?> <?= ucfirst($k) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Location -->
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control form-control-sm"
                               placeholder="e.g. Dhaka, Chittagong"
                               value="<?= htmlspecialchars($location) ?>">
                    </div>

                    <!-- Price Range -->
                    <div class="mb-3">
                        <label class="form-label">Min Price (৳)</label>
                        <input type="number" name="min_price" class="form-control form-control-sm"
                               placeholder="0" min="0" value="<?= $minPrice ?: '' ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Max Price (৳)</label>
                        <input type="number" name="max_price" class="form-control form-control-sm"
                               placeholder="Any" min="0" value="<?= $maxPrice ?: '' ?>">
                    </div>

                    <!-- Min Weight -->
                    <div class="mb-3">
                        <label class="form-label">Min Weight (kg)</label>
                        <input type="number" name="min_weight" class="form-control form-control-sm"
                               placeholder="0" min="0" value="<?= $minWeight ?: '' ?>">
                    </div>

                    <!-- Sort -->
                    <div class="mb-3">
                        <label class="form-label">Sort By</label>
                        <select name="sort" class="form-select form-select-sm">
                            <option value="newest"     <?= $sort==='newest'     ?'selected':'' ?>>Newest First</option>
                            <option value="price_asc"  <?= $sort==='price_asc'  ?'selected':'' ?>>Price: Low → High</option>
                            <option value="price_desc" <?= $sort==='price_desc' ?'selected':'' ?>>Price: High → Low</option>
                            <option value="weight"     <?= $sort==='weight'     ?'selected':'' ?>>Heaviest First</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="bi bi-search"></i> Apply Filters
                        </button>
                        <a href="listings.php" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-x-circle"></i> Clear All
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- ── Main Listings Grid ── -->
        <div class="col-lg-9">
            <!-- Results count -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">
                    <?php if ($type): ?>
                        <?= $typeEmojis[$type] ?? '' ?> <?= ucfirst($type) ?>s
                    <?php else: ?>
                        All Animals
                    <?php endif; ?>
                    <span class="badge bg-success ms-2"><?= $count ?> found</span>
                </h5>
                <small class="text-muted">Sorted by: <?= htmlspecialchars(ucfirst(str_replace('_', ' ', $sort))) ?></small>
            </div>

            <?php if ($count === 0): ?>
            <div class="empty-state">
                <div class="empty-icon">🔍</div>
                <h5>No animals found</h5>
                <p>Try adjusting your filters or check back later.</p>
                <a href="listings.php" class="btn btn-success">Clear Filters</a>
            </div>
            <?php else: ?>
            <div class="row g-3">
            <?php while ($animal = $result->fetch_assoc()):
                $emoji = $typeEmojis[$animal['type']] ?? '🐾';
            ?>
                <div class="col-sm-6 col-xl-4">
                    <div class="livestock-card h-100">
                        <div class="card-img-wrap">
                            <img src="<?= getImageUrl($animal['image']) ?>"
                                 alt="<?= clean($animal['name']) ?>" loading="lazy"
                                 onerror="this.src='https://via.placeholder.com/400x300/e8f5ee/1a6e3c?text=<?= urlencode($emoji) ?>'">
                            <span class="card-type-badge"><?= $emoji ?> <?= ucfirst($animal['type']) ?></span>
                        </div>
                        <div class="card-body">
                            <div class="animal-name"><?= clean($animal['name']) ?></div>
                            <div class="animal-price"><?= formatPrice($animal['price']) ?></div>
                            <div class="animal-meta">
                                <span><i class="bi bi-speedometer2"></i> <?= $animal['weight'] ?> kg</span>
                                <span><i class="bi bi-clock"></i> <?= formatAge($animal['age']) ?></span>
                            </div>
                            <div class="animal-location text-truncate mb-1">
                                <i class="bi bi-geo-alt-fill text-success"></i> <?= clean($animal['location']) ?>
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-person"></i> <?= clean($animal['seller_name']) ?>
                            </small>
                            <div class="card-footer-btns">
                                <a href="livestock_detail.php?id=<?= $animal['id'] ?>"
                                   class="btn btn-sm btn-success flex-fill">
                                    <i class="bi bi-eye"></i> Details
                                </a>
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'buyer'): ?>
                                <a href="livestock_detail.php?id=<?= $animal['id'] ?>#request"
                                   class="btn btn-sm btn-outline-success flex-fill">
                                    <i class="bi bi-send"></i> Request
                                </a>
                                <?php endif; ?>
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

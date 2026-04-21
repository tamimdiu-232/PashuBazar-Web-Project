<?php
// index.php — PashuBazar Home Page
require_once 'includes/config.php';
$pageTitle = 'PashuBazar — Qurbani Animals | Buy & Sell Livestock Online';

// Get site stats
$totalListings = $conn->query("SELECT COUNT(*) FROM livestock WHERE status='approved'")->fetch_row()[0];
$totalSellers  = $conn->query("SELECT COUNT(*) FROM users WHERE role='seller'")->fetch_row()[0];
$totalBuyers   = $conn->query("SELECT COUNT(*) FROM users WHERE role='buyer'")->fetch_row()[0];

// Get category counts
$catCounts = [];
$res = $conn->query("SELECT type, COUNT(*) as cnt FROM livestock WHERE status='approved' GROUP BY type");
while ($row = $res->fetch_assoc()) $catCounts[$row['type']] = $row['cnt'];

// Get latest approved listings
$latestSQL = "SELECT l.*, u.name as seller_name FROM livestock l 
              JOIN users u ON l.seller_id = u.id 
              WHERE l.status='approved' 
              ORDER BY l.created_at DESC LIMIT 8";
$latest = $conn->query($latestSQL);

include 'includes/header.php';
?>

<!-- ===== HERO SECTION ===== -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <div class="fade-in-up">
                    <span class="badge bg-warning text-dark fw-semibold mb-3 px-3 py-2" style="font-size:0.82rem;">
                        🌙 Eid ul-Adha Special 2025
                    </span>
                    <h1 class="hero-title">Buy &amp; Sell <span style="color:var(--accent)">Qurbani Animals</span><br>Right From Your Home</h1>
                    <p class="hero-subtitle mt-3 mb-4">
                        Find healthy cows, goats, sheep, camels &amp; buffalo from trusted sellers across Bangladesh. 
                        Safe, easy, and affordable.
                    </p>

                    <!-- Search Bar -->
                    <div class="hero-search-box">
                        <form action="pages/listings.php" method="GET" class="d-flex gap-2 flex-wrap w-100">
                            <select name="type" class="form-select flex-fill" style="min-width:130px">
                                <option value="">All Animals</option>
                                <option value="cow">🐄 Cow</option>
                                <option value="goat">🐐 Goat</option>
                                <option value="sheep">🐑 Sheep</option>
                                <option value="camel">🐪 Camel</option>
                                <option value="buffalo">🦬 Buffalo</option>
                                <option value="other">Other</option>
                            </select>
                            <input type="text" name="location" placeholder="📍 Location (e.g. Dhaka)" class="form-control flex-fill" style="min-width:140px">
                            <button type="submit" class="btn btn-success fw-bold px-4">
                                <i class="bi bi-search"></i> Search
                            </button>
                        </form>
                    </div>

                    <!-- Stats Pills -->
                    <div class="hero-stats d-flex flex-wrap gap-2 mt-3">
                        <span class="stat-pill"><i class="bi bi-grid-3x3-gap-fill"></i> <?= $totalListings ?> Active Listings</span>
                        <span class="stat-pill"><i class="bi bi-shop"></i> <?= $totalSellers ?> Sellers</span>
                        <span class="stat-pill"><i class="bi bi-people-fill"></i> <?= $totalBuyers ?> Buyers</span>
                        <span class="stat-pill"><i class="bi bi-shield-check-fill"></i> Verified</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <div class="fade-in-up" style="animation-delay:0.2s">
                    <div class="hero-emoji">🐄</div>
                    <div class="d-flex justify-content-center gap-3 mt-3" style="font-size:2rem;">
                        <span>🐐</span><span>🐑</span><span>🐪</span><span>🦬</span>
                    </div>
                    <div class="mt-4">
                        <a href="pages/register.php" class="btn btn-accent btn-lg px-5 fw-bold">
                            <i class="bi bi-shop-window"></i> Start Selling Free
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== CATEGORIES ===== -->
<section class="category-section">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">Browse by <span>Category</span></h2>
            <div class="section-divider mx-auto"></div>
        </div>
        <div class="row g-3 stagger">
            <?php
            $categories = [
                'cow'     => ['🐄', 'Cow (গরু)'],
                'goat'    => ['🐐', 'Goat (ছাগল)'],
                'sheep'   => ['🐑', 'Sheep (ভেড়া)'],
                'camel'   => ['🐪', 'Camel (উট)'],
                'buffalo' => ['🦬', 'Buffalo (মহিষ)'],
                'other'   => ['🐾', 'Other'],
            ];
            foreach ($categories as $key => [$emoji, $label]):
                $count = $catCounts[$key] ?? 0;
            ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="pages/listings.php?type=<?= $key ?>" class="text-decoration-none">
                    <div class="category-card">
                        <span class="cat-emoji"><?= $emoji ?></span>
                        <div class="cat-name"><?= $label ?></div>
                        <div class="cat-count"><?= $count ?> listings</div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== FEATURED LISTINGS ===== -->
<section class="py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-1">
            <div>
                <h2 class="section-title">Latest <span>Listings</span></h2>
                <div class="section-divider"></div>
            </div>
            <a href="pages/listings.php" class="btn btn-outline-success btn-sm">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <p class="section-subtitle mb-4">Fresh animals listed by verified sellers</p>

        <?php if ($latest->num_rows === 0): ?>
        <div class="empty-state">
            <div class="empty-icon">🐄</div>
            <h5>No listings yet</h5>
            <p>Be the first to list your animal!</p>
            <a href="pages/register.php" class="btn btn-success">Register as Seller</a>
        </div>
        <?php else: ?>
        <div class="row g-3">
        <?php while ($animal = $latest->fetch_assoc()):
            $typeEmojis = ['cow'=>'🐄','goat'=>'🐐','sheep'=>'🐑','camel'=>'🐪','buffalo'=>'🦬','other'=>'🐾'];
            $emoji = $typeEmojis[$animal['type']] ?? '🐾';
        ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="livestock-card">
                    <div class="card-img-wrap">
                        <img src="<?= getImageUrl($animal['image']) ?>" alt="<?= clean($animal['name']) ?>" loading="lazy"
                             onerror="this.src='https://via.placeholder.com/400x300/e8f5ee/1a6e3c?text=<?= urlencode($emoji.' '.$animal['name']) ?>'">
                        <span class="card-type-badge"><?= $emoji ?> <?= ucfirst($animal['type']) ?></span>
                    </div>
                    <div class="card-body">
                        <div class="animal-name"><?= clean($animal['name']) ?></div>
                        <div class="animal-price"><?= formatPrice($animal['price']) ?></div>
                        <div class="animal-meta">
                            <span><i class="bi bi-speedometer2"></i> <?= $animal['weight'] ?> kg</span>
                            <span><i class="bi bi-clock"></i> <?= formatAge($animal['age']) ?></span>
                        </div>
                        <div class="animal-location text-truncate">
                            <i class="bi bi-geo-alt-fill text-success"></i> <?= clean($animal['location']) ?>
                        </div>
                        <div class="card-footer-btns mt-2">
                            <a href="pages/livestock_detail.php?id=<?= $animal['id'] ?>" class="btn btn-sm btn-success flex-fill">
                                <i class="bi bi-eye"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ===== HOW IT WORKS ===== -->
<section class="py-5 mt-3" style="background:var(--primary-lt);">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">How It <span>Works</span></h2>
            <div class="section-divider mx-auto"></div>
            <p class="section-subtitle">Simple steps to buy or sell livestock</p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-3">
                    <div style="font-size:3rem; margin-bottom:1rem;">📝</div>
                    <h5 class="fw-bold">1. Register</h5>
                    <p class="text-muted small">Create a free account as Buyer or Seller in minutes</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div style="font-size:3rem; margin-bottom:1rem;">🔍</div>
                    <h5 class="fw-bold">2. Browse</h5>
                    <p class="text-muted small">Search and filter thousands of verified animal listings</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div style="font-size:3rem; margin-bottom:1rem;">📩</div>
                    <h5 class="fw-bold">3. Request</h5>
                    <p class="text-muted small">Send a purchase request to the seller with a message</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div style="font-size:3rem; margin-bottom:1rem;">🤝</div>
                    <h5 class="fw-bold">4. Deal Done!</h5>
                    <p class="text-muted small">Seller confirms, you pay and get your Qurbani animal</p>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="pages/register.php" class="btn btn-success btn-lg px-5 fw-bold me-2">
                <i class="bi bi-person-plus"></i> Get Started Free
            </a>
            <a href="pages/listings.php" class="btn btn-outline-success btn-lg px-5 fw-bold">
                <i class="bi bi-search"></i> Browse Animals
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<?php
// pages/livestock_detail.php — View full details of a livestock listing
require_once '../includes/config.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) redirect(SITE_URL . '/pages/listings.php');

// Fetch livestock with seller info
$stmt = $conn->prepare("SELECT l.*, u.name as seller_name, u.email as seller_email, u.phone as seller_phone 
                         FROM livestock l 
                         JOIN users u ON l.seller_id = u.id 
                         WHERE l.id = ? AND l.status = 'approved'");
$stmt->bind_param('i', $id);
$stmt->execute();
$animal = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$animal) {
    $_SESSION['error'] = 'Listing not found or not approved yet.';
    redirect(SITE_URL . '/pages/listings.php');
}

$pageTitle = clean($animal['name']) . ' — PashuBazar';
$typeEmojis = ['cow'=>'🐄','goat'=>'🐐','sheep'=>'🐑','camel'=>'🐪','buffalo'=>'🦬','other'=>'🐾'];
$emoji = $typeEmojis[$animal['type']] ?? '🐾';

// Handle purchase request submission
$requestMsg = '';
$requestErr = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_request'])) {
    if (!isset($_SESSION['user_id'])) {
        redirect(SITE_URL . '/pages/login.php');
    }
    if ($_SESSION['role'] !== 'buyer') {
        $requestErr = 'Only buyers can send purchase requests.';
    } else {
        $buyer_id = $_SESSION['user_id'];
        $message  = clean($_POST['message'] ?? '');

        // Check if already requested
        $check = $conn->prepare("SELECT id FROM requests WHERE buyer_id=? AND livestock_id=? AND status IN ('pending','accepted')");
        $check->bind_param('ii', $buyer_id, $id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $requestErr = 'You already have a pending/accepted request for this animal.';
        } else {
            $ins = $conn->prepare("INSERT INTO requests (buyer_id, livestock_id, message) VALUES (?,?,?)");
            $ins->bind_param('iis', $buyer_id, $id, $message);
            if ($ins->execute()) {
                $requestMsg = 'Purchase request sent successfully! The seller will contact you.';
            } else {
                $requestErr = 'Failed to send request. Please try again.';
            }
            $ins->close();
        }
        $check->close();
    }
}

include '../includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="listings.php">Browse Animals</a></li>
                <li class="breadcrumb-item active"><?= clean($animal['name']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">

        <!-- ── Left: Image & Gallery ── -->
        <div class="col-lg-6">
            <div class="detail-image-wrap">
                <img src="<?= getImageUrl($animal['image']) ?>"
                     alt="<?= clean($animal['name']) ?>"
                     onerror="this.src='https://via.placeholder.com/600x450/e8f5ee/1a6e3c?text=<?= urlencode($emoji.' '.$animal['name']) ?>'">
            </div>

            <!-- Seller Card -->
            <div class="form-card mt-3">
                <h6 class="fw-bold mb-3"><i class="bi bi-person-badge text-success"></i> Seller Information</h6>
                <div class="d-flex align-items-center gap-3">
                    <div style="width:48px;height:48px;background:var(--primary-lt);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.4rem;border:2px solid var(--border);">
                        👤
                    </div>
                    <div>
                        <div class="fw-bold"><?= clean($animal['seller_name']) ?></div>
                        <small class="text-muted"><?= clean($animal['seller_email']) ?></small>
                        <?php if ($animal['seller_phone']): ?>
                        <div><small class="text-success"><i class="bi bi-telephone-fill"></i> <?= clean($animal['seller_phone']) ?></small></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Right: Details ── -->
        <div class="col-lg-6">
            <!-- Title & Badge -->
            <div class="mb-2">
                <span class="badge bg-success me-2 px-3 py-2">
                    <?= $emoji ?> <?= ucfirst($animal['type']) ?>
                </span>
                <?= statusBadge($animal['status']) ?>
            </div>

            <h2 class="fw-bold"><?= clean($animal['name']) ?></h2>

            <!-- Price Box -->
            <div class="detail-price-box mb-3">
                <div class="price-amount"><?= formatPrice($animal['price']) ?></div>
                <small class="text-muted">Negotiable — Contact seller</small>
            </div>

            <!-- Meta Grid -->
            <div class="detail-meta-grid mb-3">
                <div class="meta-item">
                    <div class="meta-label">⚖️ Weight</div>
                    <div class="meta-value"><?= $animal['weight'] ?> kg</div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">🗓️ Age</div>
                    <div class="meta-value"><?= formatAge($animal['age']) ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">📍 Location</div>
                    <div class="meta-value" style="font-size:0.9rem;"><?= clean($animal['location']) ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">📅 Listed</div>
                    <div class="meta-value" style="font-size:0.85rem;"><?= date('d M Y', strtotime($animal['created_at'])) ?></div>
                </div>
            </div>

            <!-- Description -->
            <?php if ($animal['description']): ?>
            <div class="form-card mb-3">
                <h6 class="fw-bold mb-2"><i class="bi bi-info-circle text-success"></i> Description</h6>
                <p class="text-muted mb-0" style="white-space:pre-line;"><?= clean($animal['description']) ?></p>
            </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'buyer'): ?>
            <div class="d-flex gap-2 mb-3">
                <a href="#request" class="btn btn-success btn-lg flex-fill fw-bold">
                    <i class="bi bi-send-fill"></i> Send Purchase Request
                </a>
                <?php if ($animal['seller_phone']): ?>
                <a href="tel:<?= $animal['seller_phone'] ?>" class="btn btn-outline-success btn-lg">
                    <i class="bi bi-telephone-fill"></i>
                </a>
                <?php endif; ?>
            </div>
            <?php elseif (!isset($_SESSION['user_id'])): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                <a href="login.php" class="fw-bold">Login as a buyer</a> to send a purchase request.
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ── Purchase Request Form ── -->
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'buyer'): ?>
    <div class="row mt-4" id="request">
        <div class="col-lg-8 mx-auto">
            <div class="form-card">
                <h5 class="fw-bold mb-3"><i class="bi bi-send-fill text-success"></i> Send Purchase Request</h5>

                <?php if ($requestMsg): ?>
                <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> <?= $requestMsg ?></div>
                <?php endif; ?>
                <?php if ($requestErr): ?>
                <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> <?= $requestErr ?></div>
                <?php endif; ?>

                <form method="POST" action="#request">
                    <div class="mb-3">
                        <label class="form-label">Your Message to Seller <span class="text-muted fw-normal">(optional)</span></label>
                        <textarea name="message" class="form-control" rows="4"
                            placeholder="E.g. I'm interested in this animal. Is the price negotiable? Can you deliver to Dhaka?"></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="send_request" class="btn btn-success fw-bold px-5">
                            <i class="bi bi-send-fill"></i> Send Request
                        </button>
                        <a href="listings.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Listings
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

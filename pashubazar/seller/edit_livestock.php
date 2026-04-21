<?php
// seller/edit_livestock.php — Edit an existing livestock listing
require_once '../includes/config.php';
requireRole('seller');

$seller_id = $_SESSION['user_id'];
$id = intval($_GET['id'] ?? 0);
if (!$id) redirect(SITE_URL . '/seller/dashboard.php');

// Fetch listing — ensure it belongs to this seller
$stmt = $conn->prepare("SELECT * FROM livestock WHERE id=? AND seller_id=?");
$stmt->bind_param('ii', $id, $seller_id);
$stmt->execute();
$animal = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$animal) {
    $_SESSION['error'] = 'Listing not found or access denied.';
    redirect(SITE_URL . '/seller/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = clean($_POST['name']        ?? '');
    $type        = clean($_POST['type']        ?? '');
    $price       = floatval($_POST['price']    ?? 0);
    $weight      = floatval($_POST['weight']   ?? 0);
    $age         = intval($_POST['age']        ?? 0);
    $description = clean($_POST['description'] ?? '');
    $location    = clean($_POST['location']    ?? '');
    $types       = ['cow','goat','sheep','camel','buffalo','other'];

    if (!$name || !$type || !$price || !$weight || !$age || !$location) {
        $error = 'All required fields must be filled.';
    } elseif (!in_array($type, $types)) {
        $error = 'Invalid animal type.';
    } else {
        $imageName = $animal['image']; // Keep existing image by default

        if (!empty($_FILES['image']['name'])) {
            $file    = $_FILES['image'];
            $allowed = ['jpg','jpeg','png','gif','webp'];
            $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $error = 'Invalid image format.';
            } elseif ($file['size'] > 3 * 1024 * 1024) {
                $error = 'Image must be under 3MB.';
            } else {
                if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
                $newName = 'animal_' . time() . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $newName)) {
                    // Delete old image if not default
                    if ($imageName !== 'default.jpg' && file_exists(UPLOAD_DIR . $imageName)) {
                        @unlink(UPLOAD_DIR . $imageName);
                    }
                    $imageName = $newName;
                } else {
                    $error = 'Failed to upload image.';
                }
            }
        }

        if (!$error) {
            $upd = $conn->prepare("UPDATE livestock SET name=?,type=?,price=?,weight=?,age=?,description=?,image=?,location=?,status='pending' WHERE id=? AND seller_id=?");
            $upd->bind_param('ssddiissii', $name, $type, $price, $weight, $age, $description, $imageName, $location, $id, $seller_id);
            if ($upd->execute()) {
                $_SESSION['success'] = 'Listing updated! It will be re-reviewed by admin.';
                redirect(SITE_URL . '/seller/dashboard.php');
            } else {
                $error = 'Update failed. Please try again.';
            }
            $upd->close();
        }
    }
}

$pageTitle = 'Edit Animal — PashuBazar';
include '../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Edit Animal</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-card">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span style="font-size:2rem;">✏️</span>
                    <div>
                        <h4 class="fw-bold mb-0">Edit Animal Listing</h4>
                        <small class="text-muted">Changes will require admin re-approval</small>
                    </div>
                </div>

                <?php if ($error): ?>
                <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" id="livestockForm" novalidate>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Animal Name *</label>
                            <input type="text" name="name" class="form-control"
                                   value="<?= clean($_POST['name'] ?? $animal['name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Animal Type *</label>
                            <select name="type" class="form-select" required>
                                <option value="">-- Select Type --</option>
                                <?php foreach (['cow','goat','sheep','camel','buffalo','other'] as $t): ?>
                                <option value="<?= $t ?>"
                                    <?= (($_POST['type'] ?? $animal['type']) === $t) ? 'selected' : '' ?>>
                                    <?= ucfirst($t) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Price (৳) *</label>
                            <div class="input-group">
                                <span class="input-group-text">৳</span>
                                <input type="number" name="price" id="price" class="form-control" min="1"
                                       value="<?= clean($_POST['price'] ?? $animal['price']) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Weight (kg) *</label>
                            <div class="input-group">
                                <input type="number" name="weight" id="weight" class="form-control" min="1" step="0.1"
                                       value="<?= clean($_POST['weight'] ?? $animal['weight']) ?>" required>
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Age (months) *</label>
                            <div class="input-group">
                                <input type="number" name="age" class="form-control" min="1"
                                       value="<?= clean($_POST['age'] ?? $animal['age']) ?>" required>
                                <span class="input-group-text">mo</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Location *</label>
                            <input type="text" name="location" class="form-control"
                                   value="<?= clean($_POST['location'] ?? $animal['location']) ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4"><?= clean($_POST['description'] ?? $animal['description']) ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Update Photo</label>
                            <?php if ($animal['image'] && $animal['image'] !== 'default.jpg'): ?>
                            <div class="mb-2">
                                <small class="text-muted">Current image:</small><br>
                                <img src="<?= getImageUrl($animal['image']) ?>" style="max-height:120px;border-radius:8px;border:1px solid var(--border);">
                            </div>
                            <?php endif; ?>
                            <input type="file" name="image" id="imageInput" accept="image/*" class="form-control"
                                   onchange="previewImage(this)">
                            <img id="imgPreview" src="" alt="New Preview" style="display:none;max-height:160px;margin-top:10px;border-radius:8px;">
                            <div class="form-text">Leave empty to keep current image. Max 3MB.</div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-primary fw-bold px-5">
                            <i class="bi bi-check-circle-fill"></i> Update Listing
                        </button>
                        <a href="dashboard.php" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('imgPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include '../includes/footer.php'; ?>

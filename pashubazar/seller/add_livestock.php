<?php
// seller/add_livestock.php — Add new livestock listing
require_once '../includes/config.php';
requireRole('seller');

$seller_id = $_SESSION['user_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect inputs
    $name        = clean($_POST['name']        ?? '');
    $type        = clean($_POST['type']        ?? '');
    $price       = floatval($_POST['price']    ?? 0);
    $weight      = floatval($_POST['weight']   ?? 0);
    $age         = intval($_POST['age']        ?? 0);
    $description = clean($_POST['description'] ?? '');
    $location    = clean($_POST['location']    ?? '');

    // Validate
    $types = ['cow','goat','sheep','camel','buffalo','other'];
    if (!$name || !$type || !$price || !$weight || !$age || !$location) {
        $error = 'All required fields must be filled.';
    } elseif (!in_array($type, $types)) {
        $error = 'Invalid animal type.';
    } elseif ($price <= 0 || $weight <= 0 || $age <= 0) {
        $error = 'Price, weight, and age must be positive numbers.';
    } else {
        // Handle image upload
        $imageName = 'default.jpg';
        if (!empty($_FILES['image']['name'])) {
            $file     = $_FILES['image'];
            $allowed  = ['jpg','jpeg','png','gif','webp'];
            $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $maxSize  = 3 * 1024 * 1024; // 3MB

            if (!in_array($ext, $allowed)) {
                $error = 'Invalid image format. Use JPG, PNG, GIF, or WebP.';
            } elseif ($file['size'] > $maxSize) {
                $error = 'Image must be under 3MB.';
            } else {
                // Create uploads directory if not exists
                if (!is_dir(UPLOAD_DIR)) {
                    mkdir(UPLOAD_DIR, 0755, true);
                }
                $imageName = 'animal_' . time() . '_' . rand(100,999) . '.' . $ext;
                if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $imageName)) {
                    $error   = 'Failed to upload image. Check folder permissions.';
                    $imageName = 'default.jpg';
                }
            }
        }

        if (!$error) {
            $ins = $conn->prepare("INSERT INTO livestock 
                (seller_id, name, type, price, weight, age, description, image, location, status)
                VALUES (?,?,?,?,?,?,?,?,?,'pending')");
            $ins->bind_param('issddiiss', $seller_id, $name, $type, $price, $weight, $age, $description, $imageName, $location);
            if ($ins->execute()) {
                $_SESSION['success'] = 'Animal listed successfully! Awaiting admin approval.';
                redirect(SITE_URL . '/seller/dashboard.php');
            } else {
                $error = 'Failed to save listing. Please try again.';
            }
            $ins->close();
        }
    }
}

$pageTitle = 'Add Animal — PashuBazar';
include '../includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Add Animal</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-card">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span style="font-size:2rem;">🐄</span>
                    <div>
                        <h4 class="fw-bold mb-0">Add New Animal</h4>
                        <small class="text-muted">Listing will be reviewed by admin before going live</small>
                    </div>
                </div>

                <?php if ($error): ?>
                <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?></div>
                <?php endif; ?>

                <form method="POST" action="" enctype="multipart/form-data" id="livestockForm" novalidate>
                    <div class="row g-3">

                        <!-- Animal Name -->
                        <div class="col-md-6">
                            <label class="form-label">Animal Name *</label>
                            <input type="text" name="name" id="name" class="form-control"
                                   placeholder="e.g. Black Bull, White Goat"
                                   value="<?= clean($_POST['name'] ?? '') ?>" required>
                            <div class="invalid-feedback">Animal name is required.</div>
                        </div>

                        <!-- Type -->
                        <div class="col-md-6">
                            <label class="form-label">Animal Type *</label>
                            <select name="type" class="form-select" required>
                                <option value="">-- Select Type --</option>
                                <option value="cow"     <?= (($_POST['type']??'')==='cow')     ?'selected':'' ?>>🐄 Cow (গরু)</option>
                                <option value="goat"    <?= (($_POST['type']??'')==='goat')    ?'selected':'' ?>>🐐 Goat (ছাগল)</option>
                                <option value="sheep"   <?= (($_POST['type']??'')==='sheep')   ?'selected':'' ?>>🐑 Sheep (ভেড়া)</option>
                                <option value="camel"   <?= (($_POST['type']??'')==='camel')   ?'selected':'' ?>>🐪 Camel (উট)</option>
                                <option value="buffalo" <?= (($_POST['type']??'')==='buffalo') ?'selected':'' ?>>🦬 Buffalo (মহিষ)</option>
                                <option value="other"   <?= (($_POST['type']??'')==='other')   ?'selected':'' ?>>🐾 Other</option>
                            </select>
                        </div>

                        <!-- Price -->
                        <div class="col-md-4">
                            <label class="form-label">Price (৳) *</label>
                            <div class="input-group">
                                <span class="input-group-text">৳</span>
                                <input type="number" name="price" id="price" class="form-control"
                                       placeholder="e.g. 75000" min="1"
                                       value="<?= clean($_POST['price'] ?? '') ?>" required>
                            </div>
                        </div>

                        <!-- Weight -->
                        <div class="col-md-4">
                            <label class="form-label">Weight (kg) *</label>
                            <div class="input-group">
                                <input type="number" name="weight" id="weight" class="form-control"
                                       placeholder="e.g. 280" min="1" step="0.1"
                                       value="<?= clean($_POST['weight'] ?? '') ?>" required>
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>

                        <!-- Age -->
                        <div class="col-md-4">
                            <label class="form-label">Age (months) *</label>
                            <div class="input-group">
                                <input type="number" name="age" class="form-control"
                                       placeholder="e.g. 36" min="1"
                                       value="<?= clean($_POST['age'] ?? '') ?>" required>
                                <span class="input-group-text">mo</span>
                            </div>
                            <div class="form-text">e.g. 24 = 2 years</div>
                        </div>

                        <!-- Location -->
                        <div class="col-12">
                            <label class="form-label">Location *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt-fill text-success"></i></span>
                                <input type="text" name="location" class="form-control"
                                       placeholder="e.g. Dhaka, Mirpur-10 or Chattogram, Hathazari"
                                       value="<?= clean($_POST['location'] ?? '') ?>" required>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4"
                                placeholder="Describe the animal — health, vaccination status, feeding, any special features..."><?= clean($_POST['description'] ?? '') ?></textarea>
                        </div>

                        <!-- Image Upload -->
                        <div class="col-12">
                            <label class="form-label">Animal Photo</label>
                            <div class="img-preview-wrap" onclick="document.getElementById('imageInput').click()">
                                <img id="imgPreview" src="" alt="Preview" style="display:none;max-height:200px;border-radius:8px;">
                                <div id="uploadPlaceholder">
                                    <i class="bi bi-camera-fill text-muted" style="font-size:2rem;"></i>
                                    <p class="text-muted mb-0 mt-2">Click to upload photo (JPG, PNG, WebP — max 3MB)</p>
                                </div>
                            </div>
                            <input type="file" name="image" id="imageInput" accept="image/*" class="d-none"
                                   onchange="previewImage(this)">
                        </div>

                    </div>

                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-success btn-lg fw-bold px-5">
                            <i class="bi bi-plus-circle-fill"></i> Submit Listing
                        </button>
                        <a href="dashboard.php" class="btn btn-outline-secondary btn-lg">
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
    const preview  = document.getElementById('imgPreview');
    const placeholder = document.getElementById('uploadPlaceholder');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include '../includes/footer.php'; ?>

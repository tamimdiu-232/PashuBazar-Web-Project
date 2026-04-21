<?php
// pages/register.php — User Registration Page
require_once '../includes/config.php';

if (isset($_SESSION['user_id'])) redirect(SITE_URL . '/index.php');

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize inputs
    $name     = clean($_POST['name'] ?? '');
    $email    = clean($_POST['email'] ?? '');
    $phone    = clean($_POST['phone'] ?? '');
    $role     = clean($_POST['role'] ?? 'buyer');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // --- Validation ---
    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (!in_array($role, ['buyer', 'seller'])) {
        $error = 'Invalid role selected.';
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'This email is already registered. Please login.';
        } else {
            // Hash password and insert user
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (name, email, password, role, phone) VALUES (?,?,?,?,?)");
            $ins->bind_param('sssss', $name, $email, $hashed, $role, $phone);

            if ($ins->execute()) {
                $_SESSION['success'] = 'Account created successfully! Please login.';
                redirect(SITE_URL . '/pages/login.php');
            } else {
                $error = 'Registration failed. Please try again.';
            }
            $ins->close();
        }
        $stmt->close();
    }
}

$pageTitle = 'Register — PashuBazar';
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="auth-card" style="max-width:540px;">
        <div class="auth-header">
            <div class="auth-icon">🐄</div>
            <h3 class="fw-bold mt-2">Create Your Account</h3>
            <p class="text-muted">Join PashuBazar and start buying or selling livestock</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <form method="POST" action="" id="registerForm" novalidate>

            <!-- Role Selection -->
            <div class="mb-3">
                <label class="form-label fw-bold">I want to…</label>
                <div class="row g-2">
                    <div class="col-6">
                        <input type="radio" class="btn-check" name="role" id="role_buyer" value="buyer"
                               <?= (($_POST['role'] ?? 'buyer') === 'buyer') ? 'checked' : '' ?>>
                        <label class="btn btn-outline-primary w-100 py-3 text-center" for="role_buyer">
                            <i class="bi bi-bag-heart d-block" style="font-size:1.5rem;"></i>
                            <strong>Buy Animals</strong><br>
                            <small class="text-muted">I'm a Buyer</small>
                        </label>
                    </div>
                    <div class="col-6">
                        <input type="radio" class="btn-check" name="role" id="role_seller" value="seller"
                               <?= (($_POST['role'] ?? '') === 'seller') ? 'checked' : '' ?>>
                        <label class="btn btn-outline-success w-100 py-3 text-center" for="role_seller">
                            <i class="bi bi-shop d-block" style="font-size:1.5rem;"></i>
                            <strong>Sell Animals</strong><br>
                            <small class="text-muted">I'm a Seller</small>
                        </label>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="name">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-person text-success"></i></span>
                    <input type="text" name="name" id="name" class="form-control"
                           placeholder="Your full name"
                           value="<?= clean($_POST['name'] ?? '') ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-envelope text-success"></i></span>
                    <input type="email" name="email" id="email" class="form-control"
                           placeholder="your@email.com"
                           value="<?= clean($_POST['email'] ?? '') ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="phone">Phone Number <span class="text-muted fw-normal">(optional)</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-telephone text-success"></i></span>
                    <input type="tel" name="phone" id="phone" class="form-control"
                           placeholder="01XXXXXXXXX"
                           value="<?= clean($_POST['phone'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock text-success"></i></span>
                    <input type="password" name="password" id="password" class="form-control"
                           placeholder="Minimum 6 characters" required>
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePass('password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label" for="confirm_password">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock-fill text-success"></i></span>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control"
                           placeholder="Re-enter password" required>
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-success btn-lg fw-bold">
                    <i class="bi bi-person-check"></i> Create Account
                </button>
            </div>
        </form>

        <hr>
        <p class="text-center text-muted mb-0">
            Already have an account?
            <a href="login.php" class="fw-semibold text-success">Login here</a>
        </p>
    </div>
</div>

<script>
function togglePass(fieldId, btn) {
    const field = document.getElementById(fieldId);
    const icon  = btn.querySelector('i');
    if (field.type === 'password') {
        field.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        field.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>

<?php include '../includes/footer.php'; ?>

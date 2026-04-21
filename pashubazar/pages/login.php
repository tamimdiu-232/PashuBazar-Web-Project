<?php
// pages/login.php — User Login Page
require_once '../includes/config.php';

// If already logged in, redirect to their dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin')  redirect(SITE_URL . '/admin/dashboard.php');
    if ($_SESSION['role'] === 'seller') redirect(SITE_URL . '/seller/dashboard.php');
    redirect(SITE_URL . '/buyer/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate inputs
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        // Fetch user from DB
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['is_blocked']) {
                $error = 'Your account has been blocked. Please contact support.';
            } else {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name']    = $user['name'];
                $_SESSION['email']   = $user['email'];
                $_SESSION['role']    = $user['role'];

                $_SESSION['success'] = 'Welcome back, ' . $user['name'] . '!';

                // Redirect based on role
                if ($user['role'] === 'admin')  redirect(SITE_URL . '/admin/dashboard.php');
                if ($user['role'] === 'seller') redirect(SITE_URL . '/seller/dashboard.php');
                redirect(SITE_URL . '/buyer/dashboard.php');
            }
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}

$pageTitle = 'Login — PashuBazar';
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon">🔐</div>
            <h3 class="fw-bold mt-2">Welcome Back!</h3>
            <p class="text-muted">Login to your PashuBazar account</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <form method="POST" action="" id="loginForm" novalidate>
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
                <label class="form-label" for="password">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock text-success"></i></span>
                    <input type="password" name="password" id="password" class="form-control"
                           placeholder="Enter your password" required>
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePass('password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-success btn-lg fw-bold">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
            </div>
        </form>

        <hr>

        <!-- Demo Credentials -->
        <div class="p-3 rounded-2 mb-3" style="background:var(--primary-lt); border:1px solid var(--border);">
            <small class="fw-bold text-success d-block mb-2"><i class="bi bi-info-circle"></i> Demo Credentials</small>
            <div class="row g-1 text-muted" style="font-size:0.8rem;">
                <div class="col-4"><strong>Admin:</strong></div>
                <div class="col-8">admin@pashubazar.com / password</div>
                <div class="col-4"><strong>Seller:</strong></div>
                <div class="col-8">seller@pashubazar.com / password</div>
                <div class="col-4"><strong>Buyer:</strong></div>
                <div class="col-8">buyer@pashubazar.com / password</div>
            </div>
        </div>

        <p class="text-center text-muted mb-0">
            Don't have an account? 
            <a href="register.php" class="fw-semibold text-success">Register here</a>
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

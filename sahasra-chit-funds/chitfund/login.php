<?php
// ============================================
// login.php - Admin Login Page
// Sahasra Chit Funds
// ============================================

session_start();

// If already logged in, go to dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit();
}

require_once 'config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        // Fetch admin from DB
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_id']   = $user['id'];
            $_SESSION['admin_name'] = $user['name'];
            $_SESSION['admin_email']= $user['email'];
            setFlash('success', 'Welcome back, ' . $user['name'] . '!');
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – Sahasra Chit Funds</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-page">
    <div class="login-card">
        <!-- Logo -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center mb-3" 
                 style="width:60px;height:60px;background:linear-gradient(135deg,var(--primary),var(--secondary));border-radius:16px;font-size:1.6rem;color:white;">
                <i class="fas fa-coins"></i>
            </div>
            <h1 style="font-family:var(--font-display);font-size:1.5rem;color:var(--primary);font-weight:700;">Sahasra Chit Funds</h1>
            <p style="color:var(--text-secondary);font-size:0.88rem;margin-top:4px;">Admin Portal – Sign in to continue</p>
        </div>

        <?php if ($error): ?>
        <div class="alert-custom alert-danger" data-dismiss>
            <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label-custom">Email Address</label>
                <div class="position-relative">
                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-light);">
                        <i class="fas fa-envelope fa-sm"></i>
                    </span>
                    <input type="email" name="email" 
                           class="form-control-custom" 
                           style="padding-left:40px;"
                           placeholder="admin@sahasrachit.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label-custom">Password</label>
                <div class="position-relative">
                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-light);">
                        <i class="fas fa-lock fa-sm"></i>
                    </span>
                    <input type="password" name="password" 
                           class="form-control-custom" 
                           style="padding-left:40px;"
                           placeholder="Enter your password"
                           id="passwordField"
                           required>
                    <button type="button" onclick="togglePass()" 
                            style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-light);cursor:pointer;">
                        <i class="fas fa-eye fa-sm" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-primary-custom w-100 justify-content-center" 
                    style="padding:14px;">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="index.php" style="color:var(--text-secondary);font-size:0.85rem;text-decoration:none;">
                <i class="fas fa-arrow-left fa-xs"></i> Back to Website
            </a>
        </div>

        <div class="mt-4 p-3 rounded" style="background:var(--light-bg);border:1px dashed var(--border);">
            <p class="mb-1" style="font-size:0.78rem;color:var(--text-secondary);font-weight:600;">
                <i class="fas fa-info-circle me-1"></i> Default Credentials
            </p>
            <p class="mb-0" style="font-size:0.78rem;color:var(--text-secondary);">
                Email: <strong>admin@sahasrachit.com</strong><br>
                Password: <strong>password</strong>
            </p>
        </div>
    </div>
</div>

<script>
function togglePass() {
    const field = document.getElementById('passwordField');
    const icon  = document.getElementById('eyeIcon');
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
<script src="assets/js/main.js"></script>
</body>
</html>

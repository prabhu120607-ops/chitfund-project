<?php
// ============================================
// changepass.php - Change Admin Password
// Sahasra Chit Funds
// ============================================

session_start();
require_once 'config/db.php';
requireLogin();

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Fetch current stored hash
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['admin_id']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$user) {
        $error = "User not found. Please log in again.";
    } elseif (!password_verify($current, $user['password'])) {
        $error = "Current password is incorrect.";
    } elseif (strlen($new) < 6) {
        $error = "New password must be at least 6 characters long.";
    } elseif ($new !== $confirm) {
        $error = "New password and confirm password do not match.";
    } else {
        $hash = password_hash($new, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hash, $_SESSION['admin_id']);
        $stmt->execute();
        $stmt->close();
        $success = "Password updated successfully! Please use your new password next time you log in.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password – Sahasra Chit Funds</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <div class="admin-main">
        <div class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button id="sidebarToggle" class="d-md-none btn btn-sm" style="border:none;background:var(--light-bg);">
                    <i class="fas fa-bars"></i>
                </button>
                <h1><i class="fas fa-key me-2" style="color:var(--secondary);font-size:1rem;"></i>Change Password</h1>
            </div>
            <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?></div>
        </div>

        <div class="admin-content">

            <div class="mb-4" style="font-size:0.85rem;color:var(--text-secondary);">
                <a href="dashboard.php" style="color:var(--secondary);text-decoration:none;">Dashboard</a>
                <i class="fas fa-chevron-right mx-2" style="font-size:0.65rem;"></i>
                <span>Change Password</span>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-7 col-lg-5">

                    <!-- Info Banner -->
                    <div class="mb-4 p-3 rounded-3 d-flex gap-3 align-items-start"
                         style="background:rgba(10,124,92,0.07);border:1px solid rgba(10,124,92,0.2);">
                        <div style="color:var(--secondary);font-size:1.2rem;margin-top:2px;">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <p style="margin:0 0 2px;font-weight:700;font-size:0.88rem;color:var(--secondary);">Password Security Tip</p>
                            <p style="margin:0;font-size:0.82rem;color:var(--text-secondary);line-height:1.6;">
                                Use at least 8 characters. Mix uppercase, lowercase, numbers, and symbols for a strong password.
                            </p>
                        </div>
                    </div>

                    <div class="form-card">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div style="width:48px;height:48px;background:linear-gradient(135deg,var(--primary),var(--secondary));border-radius:14px;display:flex;align-items:center;justify-content:center;color:white;font-size:1.1rem;">
                                <i class="fas fa-lock"></i>
                            </div>
                            <div>
                                <h3 style="font-size:1rem;font-weight:700;color:var(--primary);margin:0;">Update Your Password</h3>
                                <p style="margin:0;font-size:0.8rem;color:var(--text-secondary);">
                                    Logged in as <strong><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></strong>
                                </p>
                            </div>
                        </div>

                        <?php if ($success): ?>
                        <div class="alert-custom alert-success mb-4">
                            <i class="fas fa-check-circle fa-lg"></i>
                            <div>
                                <strong>Success!</strong><br>
                                <span style="font-size:0.88rem;"><?= htmlspecialchars($success) ?></span>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($error): ?>
                        <div class="alert-custom alert-danger mb-4">
                            <i class="fas fa-exclamation-circle fa-lg"></i>
                            <div><?= htmlspecialchars($error) ?></div>
                        </div>
                        <?php endif; ?>

                        <form method="POST" id="changePassForm">

                            <!-- Current Password -->
                            <div class="mb-3">
                                <label class="form-label-custom">Current Password *</label>
                                <div class="position-relative">
                                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-light);">
                                        <i class="fas fa-lock fa-sm"></i>
                                    </span>
                                    <input type="password" name="current_password" id="currentPass"
                                           class="form-control-custom"
                                           style="padding-left:40px;padding-right:44px;"
                                           placeholder="Enter your current password"
                                           required>
                                    <button type="button" onclick="toggleField('currentPass','eye1')"
                                            style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-light);cursor:pointer;">
                                        <i class="fas fa-eye fa-sm" id="eye1"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- New Password -->
                            <div class="mb-3">
                                <label class="form-label-custom">New Password *</label>
                                <div class="position-relative">
                                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-light);">
                                        <i class="fas fa-key fa-sm"></i>
                                    </span>
                                    <input type="password" name="new_password" id="newPass"
                                           class="form-control-custom"
                                           style="padding-left:40px;padding-right:44px;"
                                           placeholder="Minimum 6 characters"
                                           oninput="checkStrength(this.value)"
                                           required>
                                    <button type="button" onclick="toggleField('newPass','eye2')"
                                            style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-light);cursor:pointer;">
                                        <i class="fas fa-eye fa-sm" id="eye2"></i>
                                    </button>
                                </div>
                                <!-- Strength Bar -->
                                <div id="strengthBar" style="height:4px;border-radius:4px;margin-top:8px;background:var(--border);overflow:hidden;">
                                    <div id="strengthFill" style="height:100%;width:0%;border-radius:4px;transition:all 0.3s;"></div>
                                </div>
                                <p id="strengthText" style="font-size:0.75rem;margin:4px 0 0;color:var(--text-light);"></p>
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-4">
                                <label class="form-label-custom">Confirm New Password *</label>
                                <div class="position-relative">
                                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-light);">
                                        <i class="fas fa-check-circle fa-sm"></i>
                                    </span>
                                    <input type="password" name="confirm_password" id="confirmPass"
                                           class="form-control-custom"
                                           style="padding-left:40px;padding-right:44px;"
                                           placeholder="Repeat new password"
                                           oninput="checkMatch()"
                                           required>
                                    <button type="button" onclick="toggleField('confirmPass','eye3')"
                                            style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-light);cursor:pointer;">
                                        <i class="fas fa-eye fa-sm" id="eye3"></i>
                                    </button>
                                </div>
                                <p id="matchText" style="font-size:0.75rem;margin:4px 0 0;"></p>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn-primary-custom">
                                    <i class="fas fa-save"></i> Update Password
                                </button>
                                <a href="dashboard.php" class="btn-sm-custom btn-edit" style="padding:12px 20px;">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Requirements box -->
                    <div class="mt-3 p-3 rounded-3" style="background:var(--light-bg);border:1px solid var(--border);">
                        <p style="font-size:0.78rem;font-weight:700;color:var(--primary);margin:0 0 8px;">
                            <i class="fas fa-info-circle me-1" style="color:var(--secondary);"></i> Password Requirements
                        </p>
                        <ul style="margin:0;padding-left:16px;font-size:0.78rem;color:var(--text-secondary);display:grid;gap:4px;">
                            <li>At least 6 characters long</li>
                            <li>Mix of letters and numbers recommended</li>
                            <li>Avoid using your name or phone number</li>
                            <li>Do not share your password with anyone</li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
function toggleField(fieldId, iconId) {
    const field = document.getElementById(fieldId);
    const icon  = document.getElementById(iconId);
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

function checkStrength(val) {
    const fill = document.getElementById('strengthFill');
    const text = document.getElementById('strengthText');
    if (!val) { fill.style.width = '0%'; text.textContent = ''; return; }
    let score = 0;
    if (val.length >= 6)  score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const levels = [
        { pct: '20%', color: '#e53e3e', label: 'Very Weak' },
        { pct: '40%', color: '#dd6b20', label: 'Weak' },
        { pct: '60%', color: '#d69e2e', label: 'Fair' },
        { pct: '80%', color: '#0a7c5c', label: 'Strong' },
        { pct: '100%', color: '#065a42', label: 'Very Strong' },
    ];
    const lvl = levels[Math.min(score - 1, 4)] || levels[0];
    fill.style.width      = lvl.pct;
    fill.style.background = lvl.color;
    text.textContent      = 'Strength: ' + lvl.label;
    text.style.color      = lvl.color;
}

function checkMatch() {
    const np = document.getElementById('newPass').value;
    const cp = document.getElementById('confirmPass').value;
    const mt = document.getElementById('matchText');
    if (!cp) { mt.textContent = ''; return; }
    if (np === cp) {
        mt.textContent = '✓ Passwords match';
        mt.style.color = 'var(--secondary)';
    } else {
        mt.textContent = '✗ Passwords do not match';
        mt.style.color = 'var(--danger)';
    }
}
</script>
</body>
</html>

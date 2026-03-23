<?php
// ============================================
// includes/sidebar.php - Admin Sidebar
// ============================================

$current = basename($_SERVER['PHP_SELF']);
?>
<!-- Sidebar Overlay (mobile) -->
<div id="sidebarOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:900;" 
     onclick="document.querySelector('.admin-sidebar').classList.remove('open');this.style.display='none';"></div>

<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-2 mb-1">
            <div style="width:36px;height:36px;background:linear-gradient(135deg,var(--secondary),var(--secondary-light));border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;font-size:1rem;">
                <i class="fas fa-coins"></i>
            </div>
            <div>
                <h2 style="font-size:1rem;margin:0;">Sahasra</h2>
                <p style="font-size:0.7rem;margin:0;opacity:0.5;">Chit Funds Admin</p>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Main</div>

        <a href="dashboard.php" class="sidebar-link <?= $current === 'dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-th-large"></i> Dashboard
        </a>
        <a href="members.php" class="sidebar-link <?= $current === 'members.php' ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Members
        </a>
        <a href="groups.php" class="sidebar-link <?= $current === 'groups.php' ? 'active' : '' ?>">
            <i class="fas fa-layer-group"></i> Chit Groups
        </a>

        <div class="sidebar-section-label">Finance</div>

        <a href="payments.php" class="sidebar-link <?= $current === 'payments.php' ? 'active' : '' ?>">
            <i class="fas fa-money-bill-wave"></i> Payments
        </a>
        <a href="winners.php" class="sidebar-link <?= $current === 'winners.php' ? 'active' : '' ?>">
            <i class="fas fa-trophy"></i> Auction / Winners
        </a>

        <div class="sidebar-section-label">Other</div>

        <a href="contacts_admin.php" class="sidebar-link <?= $current === 'contacts_admin.php' ? 'active' : '' ?>">
            <i class="fas fa-envelope"></i> Enquiries
        </a>
        <a href="index.php" class="sidebar-link" target="_blank">
            <i class="fas fa-globe"></i> View Website
        </a>

        <div class="sidebar-section-label">Account</div>

        <a href="changepass.php" class="sidebar-link <?= $current === 'changepass.php' ? 'active' : '' ?>">
            <i class="fas fa-key"></i> Change Password
        </a>
        <a href="logout.php" class="sidebar-link" style="color:rgba(229,62,62,0.8);">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>

    <div style="padding:16px;margin-top:auto;">
        <div style="background:rgba(255,255,255,0.06);border-radius:10px;padding:14px;border:1px solid rgba(255,255,255,0.1);">
            <p style="color:rgba(255,255,255,0.5);font-size:0.72rem;margin:0 0 4px;">Logged in as</p>
            <p style="color:white;font-size:0.85rem;font-weight:600;margin:0;"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></p>
        </div>
    </div>
</aside>

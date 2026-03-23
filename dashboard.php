<?php
// ============================================
// dashboard.php - Admin Dashboard
// Sahasra Chit Funds
// ============================================

session_start();
require_once 'config/db.php';
requireLogin();

// ---- Fetch stats ----
$totalMembers   = $conn->query("SELECT COUNT(*) AS c FROM members WHERE status='active'")->fetch_assoc()['c'];
$totalGroups    = $conn->query("SELECT COUNT(*) AS c FROM chit_groups WHERE status='active'")->fetch_assoc()['c'];
$totalPaid      = $conn->query("SELECT COALESCE(SUM(amount),0) AS s FROM payments WHERE status='paid'")->fetch_assoc()['s'];
$totalPending   = $conn->query("SELECT COUNT(*) AS c FROM payments WHERE status='pending'")->fetch_assoc()['c'];
$totalWinners   = $conn->query("SELECT COUNT(*) AS c FROM winners")->fetch_assoc()['c'];
$newEnquiries   = $conn->query("SELECT COUNT(*) AS c FROM contacts WHERE is_read=0")->fetch_assoc()['c'];

// Recent members
$recentMembers = $conn->query("SELECT * FROM members ORDER BY created_at DESC LIMIT 5");

// Recent payments
$recentPayments = $conn->query("
    SELECT p.*, m.name AS member_name, g.name AS group_name 
    FROM payments p
    JOIN members m ON p.member_id = m.id
    JOIN chit_groups g ON p.group_id = g.id
    ORDER BY p.created_at DESC LIMIT 8
");

// Defaulters (pending payments)
$defaulters = $conn->query("
    SELECT m.name, m.phone, g.name AS group_name, p.month, p.year, p.amount
    FROM payments p
    JOIN members m ON p.member_id = m.id
    JOIN chit_groups g ON p.group_id = g.id
    WHERE p.status = 'pending'
    ORDER BY p.year DESC, p.month DESC
    LIMIT 6
");

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – Sahasra Chit Funds</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <div class="admin-main">
        <!-- Topbar -->
        <div class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button id="sidebarToggle" class="d-md-none btn btn-sm" style="border:none;background:var(--light-bg);">
                    <i class="fas fa-bars"></i>
                </button>
                <h1><i class="fas fa-th-large me-2" style="color:var(--secondary);font-size:1rem;"></i>Dashboard</h1>
            </div>
            <div class="topbar-right">
                <?php if ($newEnquiries > 0): ?>
                <a href="contacts_admin.php" class="position-relative" style="color:var(--primary);">
                    <i class="fas fa-bell fa-lg"></i>
                    <span class="position-absolute" style="top:-4px;right:-6px;background:var(--danger);color:white;font-size:0.65rem;border-radius:50%;width:16px;height:16px;display:flex;align-items:center;justify-content:center;font-weight:700;"><?= $newEnquiries ?></span>
                </a>
                <?php endif; ?>
                <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?></div>
            </div>
        </div>

        <div class="admin-content">
            <?php if ($flash): ?>
            <div class="alert-custom alert-<?= $flash['type'] ?>" data-dismiss>
                <i class="fas fa-<?= $flash['type']==='success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
            <?php endif; ?>

            <!-- Welcome Banner -->
            <div class="mb-4 p-4 rounded-3" style="background:linear-gradient(135deg,var(--primary) 0%,var(--primary-light) 100%);color:white;">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <h2 style="font-family:var(--font-display);margin:0;font-size:1.5rem;">
                            Good <?= (date('H') < 12 ? 'Morning' : (date('H') < 17 ? 'Afternoon' : 'Evening')) ?>, <?= htmlspecialchars($_SESSION['admin_name']) ?>! 👋
                        </h2>
                        <p style="margin:4px 0 0;opacity:0.75;font-size:0.88rem;">
                            <?= date('l, d F Y') ?> — Here's your chit fund overview
                        </p>
                    </div>
                    <a href="members.php?action=add" class="btn-primary-custom" style="background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.3);">
                        <i class="fas fa-plus"></i> Add Member
                    </a>
                </div>
            </div>

            <!-- Stat Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
                        <div>
                            <div class="stat-value" data-count="<?= $totalMembers ?>"><?= $totalMembers ?></div>
                            <div class="stat-label">Active Members</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="fas fa-rupee-sign"></i></div>
                        <div>
                            <div class="stat-value"><?= formatINR($totalPaid) ?></div>
                            <div class="stat-label">Total Collections</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon red"><i class="fas fa-clock"></i></div>
                        <div>
                            <div class="stat-value" data-count="<?= $totalPending ?>"><?= $totalPending ?></div>
                            <div class="stat-label">Pending Payments</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon gold"><i class="fas fa-trophy"></i></div>
                        <div>
                            <div class="stat-value" data-count="<?= $totalWinners ?>"><?= $totalWinners ?></div>
                            <div class="stat-label">Auction Winners</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Recent Members -->
                <div class="col-lg-6">
                    <div class="data-card">
                        <div class="data-card-header">
                            <h3><i class="fas fa-user-plus me-2" style="color:var(--secondary);"></i>Recent Members</h3>
                            <a href="members.php" class="btn-sm-custom btn-edit">View All</a>
                        </div>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($m = $recentMembers->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div style="width:30px;height:30px;background:var(--light-bg);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:700;color:var(--primary);">
                                                <?= strtoupper(substr($m['name'], 0, 1)) ?>
                                            </div>
                                            <span><?= htmlspecialchars($m['name']) ?></span>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($m['phone']) ?></td>
                                    <td><span class="badge-<?= $m['status'] ?>"><?= ucfirst($m['status']) ?></span></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pending / Defaulters -->
                <div class="col-lg-6">
                    <div class="data-card">
                        <div class="data-card-header">
                            <h3><i class="fas fa-exclamation-triangle me-2" style="color:var(--danger);"></i>Defaulters (Pending)</h3>
                            <a href="payments.php" class="btn-sm-custom btn-delete">View All</a>
                        </div>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Group</th>
                                    <th>Month</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $dc = 0; while ($d = $defaulters->fetch_assoc()): $dc++; ?>
                                <tr class="defaulter-row">
                                    <td><?= htmlspecialchars($d['name']) ?></td>
                                    <td style="font-size:0.8rem;"><?= htmlspecialchars($d['group_name']) ?></td>
                                    <td style="font-size:0.8rem;"><?= getMonthName($d['month']) ?> <?= $d['year'] ?></td>
                                    <td style="font-weight:600;color:var(--danger);"><?= formatINR($d['amount']) ?></td>
                                </tr>
                                <?php endwhile; ?>
                                <?php if ($dc === 0): ?>
                                <tr><td colspan="4" class="text-center py-3" style="color:var(--secondary);">
                                    <i class="fas fa-check-circle me-1"></i> No pending payments!
                                </td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Payments -->
                <div class="col-12">
                    <div class="data-card">
                        <div class="data-card-header">
                            <h3><i class="fas fa-money-bill-wave me-2" style="color:var(--secondary);"></i>Recent Payment Activity</h3>
                            <a href="payments.php" class="btn-sm-custom btn-edit">Manage Payments</a>
                        </div>
                        <div style="overflow-x:auto;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Chit Group</th>
                                    <th>Month / Year</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $pc = 0; while ($p = $recentPayments->fetch_assoc()): $pc++; ?>
                                <tr class="<?= $p['status']==='pending' ? 'defaulter-row' : '' ?>">
                                    <td><?= htmlspecialchars($p['member_name']) ?></td>
                                    <td><?= htmlspecialchars($p['group_name']) ?></td>
                                    <td><?= getMonthName($p['month']) ?> <?= $p['year'] ?></td>
                                    <td><?= formatINR($p['amount']) ?></td>
                                    <td><span class="badge-<?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span></td>
                                </tr>
                                <?php endwhile; ?>
                                <?php if ($pc === 0): ?>
                                <tr><td colspan="5" class="text-center py-3" style="color:var(--text-secondary);">No payment records yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /admin-content -->
    </div><!-- /admin-main -->
</div><!-- /admin-wrapper -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>

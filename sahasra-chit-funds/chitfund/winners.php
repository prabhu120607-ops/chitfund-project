<?php
// ============================================
// winners.php - Auction / Winners Management
// Sahasra Chit Funds
// ============================================

session_start();
require_once 'config/db.php';
requireLogin();

// ---- Add winner ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $group_id   = (int)$_POST['group_id'];
    $member_id  = (int)$_POST['member_id'];
    $month      = (int)$_POST['month'];
    $year       = (int)$_POST['year'];
    $bid_amount = (float)$_POST['bid_amount'];
    $discount   = (float)($_POST['discount'] ?? 0);
    $notes      = sanitize($_POST['notes'] ?? '');

    if (!$group_id || !$member_id || !$month || !$year || !$bid_amount) {
        setFlash('danger', 'All required fields must be filled.');
    } else {
        // Check if month already has a winner
        $chk = $conn->prepare("SELECT id FROM winners WHERE group_id=? AND month=? AND year=?");
        $chk->bind_param("iii", $group_id, $month, $year);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            setFlash('warning', 'A winner has already been selected for this group and month.');
        } else {
            $stmt = $conn->prepare("INSERT INTO winners (group_id, member_id, month, year, bid_amount, discount, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiiddds", $group_id, $member_id, $month, $year, $bid_amount, $discount, $notes);
            $stmt->execute();
            setFlash('success', 'Auction winner recorded successfully!');
            $stmt->close();
        }
        $chk->close();
    }
    redirect('winners.php');
}

// ---- Delete winner ----
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM winners WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    setFlash('success', 'Winner record deleted.');
    $stmt->close();
    redirect('winners.php');
}

// ---- Load data ----
$groups  = $conn->query("SELECT * FROM chit_groups WHERE status='active' ORDER BY name");
$members = $conn->query("SELECT id, name FROM members WHERE status='active' ORDER BY name");

$filterGroup = isset($_GET['group_id']) ? (int)$_GET['group_id'] : 0;
$where = $filterGroup > 0 ? "WHERE w.group_id = $filterGroup" : "";

$winners = $conn->query("
    SELECT w.*, m.name AS member_name, m.phone, g.name AS group_name, g.amount AS chit_amount
    FROM winners w
    JOIN members m ON w.member_id = m.id
    JOIN chit_groups g ON w.group_id = g.id
    $where
    ORDER BY w.year DESC, w.month DESC
");

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auction Winners – Sahasra Chit Funds</title>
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
                <h1><i class="fas fa-trophy me-2" style="color:var(--accent);font-size:1rem;"></i>Auction / Winners</h1>
            </div>
            <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?></div>
        </div>

        <div class="admin-content">
            <?php if ($flash): ?>
            <div class="alert-custom alert-<?= $flash['type'] ?>" data-dismiss>
                <i class="fas fa-<?= $flash['type']==='success' ? 'check-circle' : ($flash['type']==='warning' ? 'exclamation-triangle' : 'exclamation-circle') ?>"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
            <?php endif; ?>

            <!-- Add Winner Form -->
            <div class="form-card mb-4">
                <h3 style="font-size:1rem;font-weight:700;color:var(--primary);margin-bottom:16px;">
                    <i class="fas fa-gavel me-2" style="color:var(--secondary);"></i>Record Monthly Auction Winner
                </h3>
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label-custom">Chit Group *</label>
                            <select name="group_id" id="winnerGroup" class="form-control-custom" required>
                                <option value="">Select Group...</option>
                                <?php while ($g = $groups->fetch_assoc()): ?>
                                <option value="<?= $g['id'] ?>" data-amount="<?= $g['amount'] ?>">
                                    <?= htmlspecialchars($g['name']) ?> (<?= formatINR($g['amount']) ?>)
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label-custom">Winner Member *</label>
                            <select name="member_id" class="form-control-custom" required>
                                <option value="">Select Member...</option>
                                <?php while ($m = $members->fetch_assoc()): ?>
                                <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label-custom">Month *</label>
                            <select name="month" class="form-control-custom" required>
                                <?php for ($m = 1; $m <= 12; $m++): ?>
                                <option value="<?= $m ?>" <?= $m == date('n') ? 'selected' : '' ?>>
                                    <?= date('M', mktime(0,0,0,$m,10)) ?>
                                </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label-custom">Year *</label>
                            <input type="number" name="year" class="form-control-custom"
                                   value="<?= date('Y') ?>" min="2020" max="2050" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label-custom">Bid Amount (₹) *</label>
                            <input type="number" name="bid_amount" id="bidAmount" class="form-control-custom"
                                   placeholder="Amount bid" min="0" step="0.01" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label-custom">Discount (₹)</label>
                            <input type="number" name="discount" id="discountField" class="form-control-custom"
                                   placeholder="0.00" min="0" step="0.01" value="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Notes</label>
                            <input type="text" name="notes" class="form-control-custom"
                                   placeholder="Optional remarks about this auction...">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn-primary-custom">
                                <i class="fas fa-trophy"></i> Record Winner
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Winners History -->
            <div class="data-card">
                <div class="data-card-header">
                    <h3><i class="fas fa-history me-2" style="color:var(--secondary);"></i>
                        Winners History (<?= $winners->num_rows ?>)
                    </h3>
                    <form method="GET" class="d-flex gap-2">
                        <?php
                        $groups->data_seek(0);
                        ?>
                        <select name="group_id" class="form-control-custom" style="width:180px;padding:8px 12px;">
                            <option value="">All Groups</option>
                            <?php while ($g = $groups->fetch_assoc()): ?>
                            <option value="<?= $g['id'] ?>" <?= $filterGroup == $g['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($g['name']) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                        <button type="submit" class="btn-sm-custom btn-edit" style="padding:8px 14px;">
                            <i class="fas fa-filter"></i>
                        </button>
                        <a href="winners.php" class="btn-sm-custom btn-edit" style="padding:8px 14px;">
                            <i class="fas fa-times"></i>
                        </a>
                    </form>
                </div>
                <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Winner</th>
                            <th>Phone</th>
                            <th>Chit Group</th>
                            <th>Month / Year</th>
                            <th>Chit Value</th>
                            <th>Bid Amount</th>
                            <th>Discount</th>
                            <th>Notes</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i=1; while ($w = $winners->fetch_assoc()): ?>
                        <tr>
                            <td style="color:var(--text-light);"><?= $i++ ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:30px;height:30px;background:rgba(240,180,41,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#b7860a;font-size:0.75rem;">
                                        <i class="fas fa-trophy"></i>
                                    </div>
                                    <strong><?= htmlspecialchars($w['member_name']) ?></strong>
                                </div>
                            </td>
                            <td style="font-size:0.85rem;"><?= htmlspecialchars($w['phone']) ?></td>
                            <td style="font-size:0.85rem;"><?= htmlspecialchars($w['group_name']) ?></td>
                            <td><?= getMonthName($w['month']) ?> <?= $w['year'] ?></td>
                            <td style="color:var(--secondary);font-weight:700;"><?= formatINR($w['chit_amount']) ?></td>
                            <td style="font-weight:700;"><?= formatINR($w['bid_amount']) ?></td>
                            <td style="color:var(--danger);font-weight:600;">
                                <?= $w['discount'] > 0 ? formatINR($w['discount']) : '—' ?>
                            </td>
                            <td style="font-size:0.82rem;color:var(--text-secondary);max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                <?= htmlspecialchars($w['notes'] ?: '—') ?>
                            </td>
                            <td>
                                <a href="winners.php?action=delete&id=<?= $w['id'] ?>"
                                   onclick="return confirm('Delete this winner record?')"
                                   class="btn-sm-custom btn-delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if ($winners->num_rows === 0): ?>
                        <tr><td colspan="10" class="text-center py-4" style="color:var(--text-secondary);">
                            No auction winners recorded yet.
                        </td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
// Auto-fill bid amount with chit amount when group selected
document.getElementById('winnerGroup').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const amount = selected.dataset.amount;
    if (amount) {
        document.getElementById('bidAmount').value = parseFloat(amount).toFixed(2);
        document.getElementById('discountField').value = '0';
    }
});

// Calculate discount automatically
document.getElementById('bidAmount').addEventListener('input', function() {
    const groupSel = document.getElementById('winnerGroup');
    const selected = groupSel.options[groupSel.selectedIndex];
    const chitAmount = parseFloat(selected.dataset.amount || 0);
    const bid = parseFloat(this.value || 0);
    if (chitAmount > 0 && bid > 0 && chitAmount > bid) {
        document.getElementById('discountField').value = (chitAmount - bid).toFixed(2);
    }
});
</script>
</body>
</html>

<?php
// ============================================
// payments.php - Payment Tracking
// Sahasra Chit Funds
// ============================================

session_start();
require_once 'config/db.php';
requireLogin();

$action = $_GET['action'] ?? 'list';

// ---- Toggle payment status ----
if ($action === 'toggle' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT status FROM payments WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row) {
        $newStatus = $row['status'] === 'paid' ? 'pending' : 'paid';
        $paidDate  = $newStatus === 'paid' ? date('Y-m-d') : null;
        $stmt2 = $conn->prepare("UPDATE payments SET status=?, paid_date=? WHERE id=?");
        $stmt2->bind_param("ssi", $newStatus, $paidDate, $id);
        $stmt2->execute();
        setFlash('success', 'Payment status updated to ' . ucfirst($newStatus) . '.');
        $stmt2->close();
    }
    redirect('payments.php');
}

// ---- Delete payment ----
if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM payments WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    setFlash('success', 'Payment record deleted.');
    $stmt->close();
    redirect('payments.php');
}

// ---- Add payment ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'add_payment') {
    $member_id = (int)$_POST['member_id'];
    $group_id  = (int)$_POST['group_id'];
    $month     = (int)$_POST['month'];
    $year      = (int)$_POST['year'];
    $amount    = (float)$_POST['amount'];
    $status    = in_array($_POST['status'] ?? '', ['paid','pending']) ? $_POST['status'] : 'pending';
    $paid_date = $status === 'paid' ? date('Y-m-d') : null;

    if (!$member_id || !$group_id || !$month || !$year || !$amount) {
        setFlash('danger', 'All fields are required.');
    } else {
        // Check duplicate
        $chk = $conn->prepare("SELECT id FROM payments WHERE member_id=? AND group_id=? AND month=? AND year=?");
        $chk->bind_param("iiii", $member_id, $group_id, $month, $year);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            setFlash('warning', 'Payment record already exists for this member, group, and month.');
        } else {
            $stmt = $conn->prepare("INSERT INTO payments (member_id, group_id, month, year, amount, status, paid_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiiidss", $member_id, $group_id, $month, $year, $amount, $status, $paid_date);
            $stmt->execute();
            setFlash('success', 'Payment record added successfully.');
            $stmt->close();
        }
        $chk->close();
    }
    redirect('payments.php');
}

// ---- Filters ----
$filterGroup  = isset($_GET['group_id']) ? (int)$_GET['group_id'] : 0;
$filterStatus = sanitize($_GET['status'] ?? '');

$where = "1=1";
$params = [];
$types  = "";

if ($filterGroup > 0) { $where .= " AND p.group_id = $filterGroup"; }
if ($filterStatus === 'paid' || $filterStatus === 'pending') {
    $where .= " AND p.status = '$filterStatus'";
}

$paymentsResult = $conn->query("
    SELECT p.*, m.name AS member_name, m.phone, g.name AS group_name, g.monthly_contribution
    FROM payments p
    JOIN members m ON p.member_id = m.id
    JOIN chit_groups g ON p.group_id = g.id
    WHERE $where
    ORDER BY p.year DESC, p.month DESC, m.name ASC
");

$members = $conn->query("SELECT id, name FROM members WHERE status='active' ORDER BY name");
$groups  = $conn->query("SELECT id, name, monthly_contribution FROM chit_groups ORDER BY name");

// Summary stats
$totalPaid    = $conn->query("SELECT COALESCE(SUM(amount),0) AS s FROM payments WHERE status='paid'")->fetch_assoc()['s'];
$totalPending = $conn->query("SELECT COUNT(*) AS c FROM payments WHERE status='pending'")->fetch_assoc()['c'];
$pendingAmt   = $conn->query("SELECT COALESCE(SUM(amount),0) AS s FROM payments WHERE status='pending'")->fetch_assoc()['s'];

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments – Sahasra Chit Funds</title>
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
                <h1><i class="fas fa-money-bill-wave me-2" style="color:var(--secondary);font-size:1rem;"></i>Payments</h1>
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

            <!-- Summary Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                        <div>
                            <div class="stat-value"><?= formatINR($totalPaid) ?></div>
                            <div class="stat-label">Total Collected</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon red"><i class="fas fa-hourglass-half"></i></div>
                        <div>
                            <div class="stat-value"><?= $totalPending ?></div>
                            <div class="stat-label">Pending Payments</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon gold"><i class="fas fa-rupee-sign"></i></div>
                        <div>
                            <div class="stat-value"><?= formatINR($pendingAmt) ?></div>
                            <div class="stat-label">Pending Amount</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Payment Form -->
            <div class="form-card mb-4">
                <h3 style="font-size:1rem;font-weight:700;color:var(--primary);margin-bottom:16px;">
                    <i class="fas fa-plus-circle me-2" style="color:var(--secondary);"></i>Record Payment
                </h3>
                <form method="POST">
                    <input type="hidden" name="form_action" value="add_payment">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label-custom">Member *</label>
                            <select name="member_id" class="form-control-custom" required>
                                <option value="">Select Member...</option>
                                <?php while ($m = $members->fetch_assoc()): ?>
                                <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label-custom">Chit Group *</label>
                            <select name="group_id" id="groupSelect" class="form-control-custom" required>
                                <option value="">Select Group...</option>
                                <?php
                                $groups->data_seek(0);
                                while ($g = $groups->fetch_assoc()):
                                ?>
                                <option value="<?= $g['id'] ?>" data-monthly="<?= $g['monthly_contribution'] ?>">
                                    <?= htmlspecialchars($g['name']) ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label-custom">Month *</label>
                            <select name="month" class="form-control-custom" required>
                                <?php for ($m = 1; $m <= 12; $m++): ?>
                                <option value="<?= $m ?>" <?= $m == date('n') ? 'selected' : '' ?>>
                                    <?= getMonthName($m) ?>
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
                            <label class="form-label-custom">Amount (₹) *</label>
                            <input type="number" name="amount" id="amountField" class="form-control-custom"
                                   placeholder="0.00" min="1" step="0.01" required>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label-custom">Status</label>
                            <select name="status" class="form-control-custom">
                                <option value="pending">Pending</option>
                                <option value="paid">Paid</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn-primary-custom">
                                <i class="fas fa-save"></i> Save Payment
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Filters -->
            <div class="data-card">
                <div class="data-card-header">
                    <h3><i class="fas fa-list me-2" style="color:var(--secondary);"></i>
                        Payment Records (<?= $paymentsResult->num_rows ?>)
                    </h3>
                    <form method="GET" class="d-flex gap-2 flex-wrap">
                        <select name="group_id" class="form-control-custom" style="width:160px;padding:8px 12px;">
                            <option value="">All Groups</option>
                            <?php
                            $groups->data_seek(0);
                            while ($g = $groups->fetch_assoc()):
                            ?>
                            <option value="<?= $g['id'] ?>" <?= $filterGroup == $g['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($g['name']) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                        <select name="status" class="form-control-custom" style="width:130px;padding:8px 12px;">
                            <option value="">All Status</option>
                            <option value="paid" <?= $filterStatus==='paid' ? 'selected' : '' ?>>Paid</option>
                            <option value="pending" <?= $filterStatus==='pending' ? 'selected' : '' ?>>Pending</option>
                        </select>
                        <button type="submit" class="btn-sm-custom btn-edit" style="padding:8px 14px;">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="payments.php" class="btn-sm-custom btn-edit" style="padding:8px 14px;">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    </form>
                </div>
                <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Member</th>
                            <th>Phone</th>
                            <th>Chit Group</th>
                            <th>Month / Year</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Paid On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i=1; while ($p = $paymentsResult->fetch_assoc()): ?>
                        <tr class="<?= $p['status']==='pending' ? 'defaulter-row' : '' ?>">
                            <td style="color:var(--text-light);font-size:0.82rem;"><?= $i++ ?></td>
                            <td><strong><?= htmlspecialchars($p['member_name']) ?></strong></td>
                            <td style="font-size:0.85rem;"><?= htmlspecialchars($p['phone']) ?></td>
                            <td style="font-size:0.85rem;"><?= htmlspecialchars($p['group_name']) ?></td>
                            <td><?= getMonthName($p['month']) ?> <?= $p['year'] ?></td>
                            <td style="font-weight:700;"><?= formatINR($p['amount']) ?></td>
                            <td>
                                <a href="payments.php?action=toggle&id=<?= $p['id'] ?>" 
                                   title="Click to toggle status"
                                   style="text-decoration:none;">
                                    <span class="badge-<?= $p['status'] ?>" style="cursor:pointer;">
                                        <?= $p['status']==='paid' ? '✓ Paid' : '⏳ Pending' ?>
                                    </span>
                                </a>
                            </td>
                            <td style="font-size:0.82rem;color:var(--text-secondary);">
                                <?= $p['paid_date'] ? date('d M Y', strtotime($p['paid_date'])) : '—' ?>
                            </td>
                            <td>
                                <a href="payments.php?action=delete&id=<?= $p['id'] ?>"
                                   onclick="return confirm('Delete this payment record?')"
                                   class="btn-sm-custom btn-delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if ($paymentsResult->num_rows === 0): ?>
                        <tr><td colspan="9" class="text-center py-4" style="color:var(--text-secondary);">
                            No payment records found. Record the first payment above.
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
// Auto-fill amount when group is selected
document.getElementById('groupSelect').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const monthly = selected.dataset.monthly;
    if (monthly) {
        document.getElementById('amountField').value = parseFloat(monthly).toFixed(2);
    }
});
</script>
</body>
</html>

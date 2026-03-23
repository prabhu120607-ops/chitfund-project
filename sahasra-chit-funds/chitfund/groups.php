<?php
// ============================================
// groups.php - Chit Groups CRUD + Member Assignment
// Sahasra Chit Funds
// ============================================

session_start();
require_once 'config/db.php';
requireLogin();

$action = $_GET['action'] ?? 'list';
$editId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$editGroup = null;

// ---- Handle POST actions ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['form_action'] ?? 'save_group';

    // ---- Assign member to group ----
    if ($postAction === 'assign_member') {
        $gid = (int)$_POST['group_id'];
        $mid = (int)$_POST['member_id'];
        $stmt = $conn->prepare("INSERT IGNORE INTO group_members (group_id, member_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $gid, $mid);
        $stmt->execute();
        setFlash('success', 'Member assigned to group successfully.');
        $stmt->close();
        redirect("groups.php?action=view&id=$gid");
    }

    // ---- Remove member from group ----
    if ($postAction === 'remove_member') {
        $gid = (int)$_POST['group_id'];
        $mid = (int)$_POST['member_id'];
        $stmt = $conn->prepare("DELETE FROM group_members WHERE group_id=? AND member_id=?");
        $stmt->bind_param("ii", $gid, $mid);
        $stmt->execute();
        setFlash('success', 'Member removed from group.');
        $stmt->close();
        redirect("groups.php?action=view&id=$gid");
    }

    // ---- Save / update group ----
    if ($postAction === 'save_group') {
        $name         = sanitize($_POST['name'] ?? '');
        $amount       = (float)($_POST['amount'] ?? 0);
        $duration     = (int)($_POST['duration'] ?? 0);
        $monthly      = $amount > 0 && $duration > 0 ? round($amount / $duration, 2) : 0;
        $start_date   = sanitize($_POST['start_date'] ?? '');
        $status       = in_array($_POST['status'] ?? '', ['active','completed','pending']) ? $_POST['status'] : 'pending';

        if (empty($name) || $amount <= 0 || $duration <= 0) {
            setFlash('danger', 'Please fill all required fields correctly.');
        } else {
            if (!empty($_POST['edit_id'])) {
                $id = (int)$_POST['edit_id'];
                $stmt = $conn->prepare("UPDATE chit_groups SET name=?, amount=?, duration=?, monthly_contribution=?, start_date=?, status=? WHERE id=?");
                $stmt->bind_param("sdidssl", $name, $amount, $duration, $monthly, $start_date, $status, $id);
                $stmt->execute();
                setFlash('success', "Group '{$name}' updated successfully.");
                $stmt->close();
            } else {
                $stmt = $conn->prepare("INSERT INTO chit_groups (name, amount, duration, monthly_contribution, start_date, status) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sdidss", $name, $amount, $duration, $monthly, $start_date, $status);
                $stmt->execute();
                setFlash('success', "Group '{$name}' created successfully.");
                $stmt->close();
            }
        }
        redirect('groups.php');
    }
}

// ---- Delete group ----
if ($action === 'delete' && $editId > 0) {
    $stmt = $conn->prepare("DELETE FROM chit_groups WHERE id=?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    setFlash('success', 'Group deleted successfully.');
    $stmt->close();
    redirect('groups.php');
}

// ---- Edit group ----
if ($action === 'edit' && $editId > 0) {
    $stmt = $conn->prepare("SELECT * FROM chit_groups WHERE id=?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $editGroup = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$editGroup) redirect('groups.php');
}

// ---- View group (members assigned) ----
$viewGroup = null;
$assignedMembers = [];
$availableMembers = [];

if ($action === 'view' && $editId > 0) {
    $stmt = $conn->prepare("SELECT * FROM chit_groups WHERE id=?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $viewGroup = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($viewGroup) {
        $assignedResult = $conn->query("
            SELECT m.* FROM members m
            JOIN group_members gm ON m.id = gm.member_id
            WHERE gm.group_id = {$editId}
            ORDER BY m.name
        ");
        while ($r = $assignedResult->fetch_assoc()) $assignedMembers[] = $r;

        $availResult = $conn->query("
            SELECT * FROM members WHERE id NOT IN (
                SELECT member_id FROM group_members WHERE group_id = {$editId}
            ) AND status='active' ORDER BY name
        ");
        while ($r = $availResult->fetch_assoc()) $availableMembers[] = $r;
    }
}

$groups = $conn->query("SELECT g.*, COUNT(gm.member_id) AS member_count FROM chit_groups g LEFT JOIN group_members gm ON g.id = gm.group_id GROUP BY g.id ORDER BY g.created_at DESC");
$allMembers = $conn->query("SELECT id, name FROM members WHERE status='active' ORDER BY name");

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chit Groups – Sahasra Chit Funds</title>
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
                <h1>
                    <i class="fas fa-layer-group me-2" style="color:var(--secondary);font-size:1rem;"></i>
                    <?php if ($viewGroup): ?>
                    <a href="groups.php" style="color:var(--text-secondary);text-decoration:none;font-size:0.9rem;">Groups</a>
                    <i class="fas fa-chevron-right mx-2" style="font-size:0.7rem;color:var(--text-light);"></i>
                    <?= htmlspecialchars($viewGroup['name']) ?>
                    <?php else: ?>
                    Chit Groups
                    <?php endif; ?>
                </h1>
            </div>
            <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?></div>
        </div>

        <div class="admin-content">
            <?php if ($flash): ?>
            <div class="alert-custom alert-<?= $flash['type'] ?>" data-dismiss>
                <i class="fas fa-<?= $flash['type']==='success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
            <?php endif; ?>

            <!-- View Group - Members Assignment -->
            <?php if ($viewGroup): ?>
            <div class="row g-4">
                <!-- Group Info -->
                <div class="col-md-4">
                    <div class="form-card">
                        <h3 style="font-size:1rem;font-weight:700;color:var(--primary);margin-bottom:16px;">
                            <i class="fas fa-info-circle me-2" style="color:var(--secondary);"></i>Group Details
                        </h3>
                        <div style="display:grid;gap:12px;">
                            <div><span style="font-size:0.75rem;color:var(--text-light);font-weight:600;text-transform:uppercase;">Group Name</span>
                            <p style="margin:2px 0;font-weight:700;"><?= htmlspecialchars($viewGroup['name']) ?></p></div>
                            <div><span style="font-size:0.75rem;color:var(--text-light);font-weight:600;text-transform:uppercase;">Chit Amount</span>
                            <p style="margin:2px 0;font-weight:700;color:var(--secondary);font-size:1.3rem;"><?= formatINR($viewGroup['amount']) ?></p></div>
                            <div><span style="font-size:0.75rem;color:var(--text-light);font-weight:600;text-transform:uppercase;">Monthly Contribution</span>
                            <p style="margin:2px 0;font-weight:600;"><?= formatINR($viewGroup['monthly_contribution']) ?></p></div>
                            <div><span style="font-size:0.75rem;color:var(--text-light);font-weight:600;text-transform:uppercase;">Duration</span>
                            <p style="margin:2px 0;"><?= $viewGroup['duration'] ?> Months</p></div>
                            <div><span style="font-size:0.75rem;color:var(--text-light);font-weight:600;text-transform:uppercase;">Members Enrolled</span>
                            <p style="margin:2px 0;font-weight:700;"><?= count($assignedMembers) ?> / <?= $viewGroup['duration'] ?></p></div>
                            <div><span class="badge-<?= $viewGroup['status'] ?>"><?= ucfirst($viewGroup['status']) ?></span></div>
                        </div>

                        <!-- Assign Member Form -->
                        <?php if (!empty($availableMembers)): ?>
                        <hr style="border-color:var(--border);margin:20px 0;">
                        <h4 style="font-size:0.9rem;font-weight:700;color:var(--primary);margin-bottom:12px;">Assign Member</h4>
                        <form method="POST">
                            <input type="hidden" name="form_action" value="assign_member">
                            <input type="hidden" name="group_id" value="<?= $viewGroup['id'] ?>">
                            <select name="member_id" class="form-control-custom mb-2" required>
                                <option value="">Select member...</option>
                                <?php foreach ($availableMembers as $am): ?>
                                <option value="<?= $am['id'] ?>"><?= htmlspecialchars($am['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn-primary-custom w-100 justify-content-center" style="padding:10px;">
                                <i class="fas fa-user-plus"></i> Assign
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Assigned Members List -->
                <div class="col-md-8">
                    <div class="data-card">
                        <div class="data-card-header">
                            <h3><i class="fas fa-users me-2" style="color:var(--secondary);"></i>Assigned Members (<?= count($assignedMembers) ?>)</h3>
                        </div>
                        <table class="data-table">
                            <thead>
                                <tr><th>#</th><th>Name</th><th>Phone</th><th>Address</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($assignedMembers as $k => $am): ?>
                                <tr>
                                    <td style="color:var(--text-light);"><?= $k+1 ?></td>
                                    <td><strong><?= htmlspecialchars($am['name']) ?></strong></td>
                                    <td><?= htmlspecialchars($am['phone']) ?></td>
                                    <td style="font-size:0.82rem;color:var(--text-secondary);"><?= htmlspecialchars($am['address'] ?: '—') ?></td>
                                    <td>
                                        <form method="POST" class="form-delete" data-name="<?= htmlspecialchars($am['name']) ?> from this group">
                                            <input type="hidden" name="form_action" value="remove_member">
                                            <input type="hidden" name="group_id" value="<?= $viewGroup['id'] ?>">
                                            <input type="hidden" name="member_id" value="<?= $am['id'] ?>">
                                            <button type="submit" class="btn-sm-custom btn-delete"><i class="fas fa-user-minus"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($assignedMembers)): ?>
                                <tr><td colspan="5" class="text-center py-3" style="color:var(--text-secondary);">No members assigned yet. Use the form to add members.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php else: ?>
            <!-- Add/Edit Form -->
            <?php if ($action === 'add' || $action === 'edit'): ?>
            <div class="form-card mb-4">
                <h3 style="font-size:1.1rem;font-weight:700;color:var(--primary);margin-bottom:20px;">
                    <i class="fas fa-<?= $action==='edit' ? 'edit' : 'plus-circle' ?> me-2" style="color:var(--secondary);"></i>
                    <?= $action === 'edit' ? 'Edit Chit Group' : 'Create New Chit Group' ?>
                </h3>
                <form method="POST">
                    <input type="hidden" name="form_action" value="save_group">
                    <?php if ($editGroup): ?>
                    <input type="hidden" name="edit_id" value="<?= $editGroup['id'] ?>">
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">Group Name *</label>
                            <input type="text" name="name" class="form-control-custom"
                                   placeholder="e.g. Silver Plan Group A"
                                   value="<?= htmlspecialchars($editGroup['name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Chit Amount (₹) *</label>
                            <input type="number" name="amount" class="form-control-custom"
                                   placeholder="e.g. 100000"
                                   value="<?= htmlspecialchars($editGroup['amount'] ?? '') ?>"
                                   min="1000" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-custom">Duration (Months) *</label>
                            <input type="number" name="duration" class="form-control-custom"
                                   placeholder="e.g. 10"
                                   value="<?= htmlspecialchars($editGroup['duration'] ?? '') ?>"
                                   min="2" max="100" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-custom">Start Date</label>
                            <input type="date" name="start_date" class="form-control-custom"
                                   value="<?= htmlspecialchars($editGroup['start_date'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-custom">Status</label>
                            <select name="status" class="form-control-custom">
                                <option value="pending" <?= ($editGroup['status'] ?? 'pending') === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="active" <?= ($editGroup['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="completed" <?= ($editGroup['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
                            </select>
                        </div>
                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn-primary-custom">
                                <i class="fas fa-save"></i> <?= $action === 'edit' ? 'Update Group' : 'Create Group' ?>
                            </button>
                            <a href="groups.php" class="btn-sm-custom btn-edit" style="padding:12px 20px;">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <!-- Groups Table -->
            <div class="data-card">
                <div class="data-card-header">
                    <h3><i class="fas fa-layer-group me-2" style="color:var(--secondary);"></i>All Chit Groups</h3>
                    <?php if ($action !== 'add'): ?>
                    <a href="groups.php?action=add" class="btn-primary-custom" style="padding:8px 18px;font-size:0.88rem;">
                        <i class="fas fa-plus"></i> New Group
                    </a>
                    <?php endif; ?>
                </div>
                <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Group Name</th>
                            <th>Chit Amount</th>
                            <th>Monthly</th>
                            <th>Duration</th>
                            <th>Members</th>
                            <th>Start Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($g = $groups->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($g['name']) ?></strong></td>
                            <td style="font-weight:700;color:var(--secondary);"><?= formatINR($g['amount']) ?></td>
                            <td><?= formatINR($g['monthly_contribution']) ?></td>
                            <td><?= $g['duration'] ?> mo.</td>
                            <td>
                                <span style="font-weight:700;"><?= $g['member_count'] ?></span>
                                <span style="color:var(--text-light);font-size:0.8rem;"> / <?= $g['duration'] ?></span>
                            </td>
                            <td style="font-size:0.85rem;color:var(--text-secondary);">
                                <?= $g['start_date'] ? date('d M Y', strtotime($g['start_date'])) : '—' ?>
                            </td>
                            <td><span class="badge-<?= $g['status'] ?>"><?= ucfirst($g['status']) ?></span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="groups.php?action=view&id=<?= $g['id'] ?>" class="btn-sm-custom btn-success-sm">
                                        <i class="fas fa-users"></i>
                                    </a>
                                    <a href="groups.php?action=edit&id=<?= $g['id'] ?>" class="btn-sm-custom btn-edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="groups.php?action=delete&id=<?= $g['id'] ?>"
                                          class="form-delete" data-name="'<?= htmlspecialchars($g['name']) ?>'">
                                        <button type="submit" class="btn-sm-custom btn-delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>

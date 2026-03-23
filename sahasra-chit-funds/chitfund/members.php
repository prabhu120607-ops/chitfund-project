<?php
// ============================================
// members.php - Members CRUD Management
// Sahasra Chit Funds
// ============================================

session_start();
require_once 'config/db.php';
requireLogin();

$action = $_GET['action'] ?? 'list';
$editId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$editMember = null;

// ---- Handle POST actions ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $phone   = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $status  = in_array($_POST['status'] ?? '', ['active','inactive']) ? $_POST['status'] : 'active';

    if (empty($name) || empty($phone)) {
        setFlash('danger', 'Name and phone number are required.');
    } else {
        if (!empty($_POST['edit_id'])) {
            // Update
            $id = (int)$_POST['edit_id'];
            $stmt = $conn->prepare("UPDATE members SET name=?, phone=?, address=?, status=? WHERE id=?");
            $stmt->bind_param("ssssi", $name, $phone, $address, $status, $id);
            $stmt->execute();
            setFlash('success', "Member '{$name}' updated successfully.");
            $stmt->close();
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO members (name, phone, address, status) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $phone, $address, $status);
            $stmt->execute();
            setFlash('success', "Member '{$name}' added successfully.");
            $stmt->close();
        }
    }
    redirect('members.php');
}

// ---- Handle DELETE ----
if ($action === 'delete' && $editId > 0) {
    $stmt = $conn->prepare("DELETE FROM members WHERE id=?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    setFlash('success', 'Member deleted successfully.');
    $stmt->close();
    redirect('members.php');
}

// ---- Load member for editing ----
if ($action === 'edit' && $editId > 0) {
    $stmt = $conn->prepare("SELECT * FROM members WHERE id=?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $editMember = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$editMember) { redirect('members.php'); }
}

// ---- Fetch all members ----
$search = sanitize($_GET['search'] ?? '');
if ($search) {
    $stmt = $conn->prepare("SELECT * FROM members WHERE name LIKE ? OR phone LIKE ? ORDER BY created_at DESC");
    $like = "%$search%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $members = $stmt->get_result();
    $stmt->close();
} else {
    $members = $conn->query("SELECT * FROM members ORDER BY created_at DESC");
}

$flash = getFlash();
$showForm = ($action === 'add' || $action === 'edit');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members – Sahasra Chit Funds</title>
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
                <h1><i class="fas fa-users me-2" style="color:var(--secondary);font-size:1rem;"></i>Members</h1>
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

            <!-- Add/Edit Form -->
            <?php if ($showForm): ?>
            <div class="form-card mb-4">
                <h3 style="font-size:1.1rem;font-weight:700;color:var(--primary);margin-bottom:20px;">
                    <i class="fas fa-<?= $action==='edit' ? 'edit' : 'user-plus' ?> me-2" style="color:var(--secondary);"></i>
                    <?= $action === 'edit' ? 'Edit Member' : 'Add New Member' ?>
                </h3>
                <form method="POST" action="members.php">
                    <?php if ($editMember): ?>
                    <input type="hidden" name="edit_id" value="<?= $editMember['id'] ?>">
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">Full Name *</label>
                            <input type="text" name="name" class="form-control-custom"
                                   placeholder="e.g. Ravi Kumar"
                                   value="<?= htmlspecialchars($editMember['name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Phone Number *</label>
                            <input type="tel" name="phone" class="form-control-custom"
                                   placeholder="10-digit mobile number"
                                   value="<?= htmlspecialchars($editMember['phone'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label-custom">Address</label>
                            <textarea name="address" class="form-control-custom" rows="2"
                                      placeholder="Village, Mandal, District"><?= htmlspecialchars($editMember['address'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-custom">Status</label>
                            <select name="status" class="form-control-custom">
                                <option value="active" <?= ($editMember['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= ($editMember['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn-primary-custom">
                                <i class="fas fa-save"></i> <?= $action === 'edit' ? 'Update Member' : 'Add Member' ?>
                            </button>
                            <a href="members.php" class="btn-sm-custom btn-edit" style="padding:11px 20px;">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <!-- Members List -->
            <div class="data-card">
                <div class="data-card-header">
                    <h3><i class="fas fa-list me-2" style="color:var(--secondary);"></i>All Members (<?= $members->num_rows ?>)</h3>
                    <div class="d-flex gap-2 flex-wrap">
                        <form method="GET" class="d-flex gap-2">
                            <input type="text" name="search" class="form-control-custom" 
                                   style="width:200px;padding:8px 14px;"
                                   placeholder="Search name or phone..." 
                                   value="<?= htmlspecialchars($search) ?>">
                            <button type="submit" class="btn-sm-custom btn-edit" style="padding:8px 14px;">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                        <?php if (!$showForm): ?>
                        <a href="members.php?action=add" class="btn-primary-custom" style="padding:8px 18px;font-size:0.88rem;">
                            <i class="fas fa-plus"></i> Add Member
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div style="overflow-x:auto;">
                <table class="data-table searchable-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Joined</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; while ($m = $members->fetch_assoc()): ?>
                        <tr>
                            <td style="color:var(--text-light);font-size:0.82rem;"><?= $i++ ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:32px;height:32px;background:var(--light-bg);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:0.8rem;font-weight:700;color:var(--primary);flex-shrink:0;">
                                        <?= strtoupper(substr($m['name'], 0, 1)) ?>
                                    </div>
                                    <strong><?= htmlspecialchars($m['name']) ?></strong>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($m['phone']) ?></td>
                            <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:0.85rem;color:var(--text-secondary);">
                                <?= htmlspecialchars($m['address'] ?: '—') ?>
                            </td>
                            <td style="font-size:0.82rem;color:var(--text-secondary);"><?= date('d M Y', strtotime($m['created_at'])) ?></td>
                            <td><span class="badge-<?= $m['status'] ?>"><?= ucfirst($m['status']) ?></span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="members.php?action=edit&id=<?= $m['id'] ?>" class="btn-sm-custom btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form method="POST" action="members.php?action=delete&id=<?= $m['id'] ?>" 
                                          class="form-delete" data-name="'<?= htmlspecialchars($m['name']) ?>'">
                                        <button type="submit" class="btn-sm-custom btn-delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if ($members->num_rows === 0): ?>
                        <tr><td colspan="7" class="text-center py-4" style="color:var(--text-secondary);">
                            No members found. <a href="members.php?action=add">Add the first member</a>.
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
</body>
</html>

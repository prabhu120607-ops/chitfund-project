<?php
// ============================================
// contacts_admin.php - View Contact Enquiries
// Sahasra Chit Funds
// ============================================

session_start();
require_once 'config/db.php';
requireLogin();

// Mark all as read
$conn->query("UPDATE contacts SET is_read=1");

// Delete
if (isset($_GET['action']) && $_GET['action']==='delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM contacts WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    setFlash('success', 'Enquiry deleted.');
    redirect('contacts_admin.php');
}

$contacts = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquiries – Sahasra Chit Funds</title>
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
                <h1><i class="fas fa-envelope me-2" style="color:var(--secondary);font-size:1rem;"></i>Contact Enquiries</h1>
            </div>
            <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?></div>
        </div>
        <div class="admin-content">
            <?php if ($flash): ?>
            <div class="alert-custom alert-<?= $flash['type'] ?>" data-dismiss>
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($flash['message']) ?>
            </div>
            <?php endif; ?>
            <div class="data-card">
                <div class="data-card-header">
                    <h3><i class="fas fa-inbox me-2" style="color:var(--secondary);"></i>All Enquiries (<?= $contacts->num_rows ?>)</h3>
                </div>
                <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr><th>#</th><th>Name</th><th>Phone</th><th>Email</th><th>Message</th><th>Received</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php $i=1; while ($c = $contacts->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
                            <td><?= htmlspecialchars($c['phone'] ?: '—') ?></td>
                            <td style="font-size:0.85rem;"><?= htmlspecialchars($c['email'] ?: '—') ?></td>
                            <td style="max-width:280px;font-size:0.85rem;color:var(--text-secondary);"><?= htmlspecialchars($c['message']) ?></td>
                            <td style="font-size:0.82rem;color:var(--text-secondary);"><?= date('d M Y, h:i A', strtotime($c['created_at'])) ?></td>
                            <td>
                                <a href="contacts_admin.php?action=delete&id=<?= $c['id'] ?>"
                                   onclick="return confirm('Delete this enquiry?')"
                                   class="btn-sm-custom btn-delete"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if ($contacts->num_rows === 0): ?>
                        <tr><td colspan="7" class="text-center py-4" style="color:var(--text-secondary);">No enquiries yet.</td></tr>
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

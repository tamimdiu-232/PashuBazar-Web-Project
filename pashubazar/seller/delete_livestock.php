<?php
// seller/delete_livestock.php — Delete a livestock listing
require_once '../includes/config.php';
requireRole('seller');

$seller_id = $_SESSION['user_id'];
$id = intval($_GET['id'] ?? 0);

if (!$id) redirect(SITE_URL . '/seller/dashboard.php');

// Verify ownership and get image filename
$stmt = $conn->prepare("SELECT image FROM livestock WHERE id=? AND seller_id=?");
$stmt->bind_param('ii', $id, $seller_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    $_SESSION['error'] = 'Listing not found or access denied.';
    redirect(SITE_URL . '/seller/dashboard.php');
}

// Delete image file if not the default
if ($row['image'] && $row['image'] !== 'default.jpg') {
    $imgPath = UPLOAD_DIR . $row['image'];
    if (file_exists($imgPath)) @unlink($imgPath);
}

// Delete listing (requests cascade via FK)
$del = $conn->prepare("DELETE FROM livestock WHERE id=? AND seller_id=?");
$del->bind_param('ii', $id, $seller_id);
$del->execute();
$del->close();

$_SESSION['success'] = 'Listing deleted successfully.';
redirect(SITE_URL . '/seller/dashboard.php');
?>

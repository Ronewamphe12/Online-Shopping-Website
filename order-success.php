<?php
require_once 'config.php';
require_login();
$orderId = (int)($_SESSION['last_order_id'] ?? 0);
if (!$orderId) { header('Location: index.php'); exit; }
$pageTitle = 'Order placed'; require 'includes/header.php';
?>
<div class="empty-state success-state"><div class="success-check">✓</div><span class="eyebrow">ORDER CONFIRMED</span><h1>Thank you for your order!</h1><p>Your order number is <strong>#<?= $orderId ?></strong>. This is a demo checkout using cash on delivery.</p><a class="button button-dark" href="index.php">Continue shopping</a></div>
<?php unset($_SESSION['last_order_id']); require 'includes/footer.php'; ?>

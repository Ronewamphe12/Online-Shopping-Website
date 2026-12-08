<?php
require_once 'config.php';
require_login();
$cart = $_SESSION['cart'] ?? [];
if (!$cart) { header('Location: cart.php'); exit; }
$ids = array_map('intval', array_keys($cart));
$marks = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($marks) AND is_active = 1");
$stmt->execute($ids); $products = $stmt->fetchAll();
$total = 0;
foreach ($products as $p) $total += (float)$p['price'] * min((int)$cart[$p['id']], (int)$p['stock']);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if (strlen($address) < 8 || strlen($phone) < 7) {
        $error = 'Please enter a valid delivery address and phone number.';
    } else {
        try {
            $pdo->beginTransaction();
            $fresh = $pdo->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1 FOR UPDATE");
            $orderTotal = 0; $orderLines = [];
            foreach ($cart as $productId => $quantity) {
                $fresh->execute([(int)$productId]); $p = $fresh->fetch();
                if (!$p || (int)$p['stock'] < (int)$quantity || (int)$quantity < 1) {
                    throw new RuntimeException('One or more products are no longer available in the requested quantity. Please update your cart.');
                }
                $orderTotal += (float)$p['price'] * (int)$quantity;
                $orderLines[] = [$p, (int)$quantity];
            }
            $insert = $pdo->prepare("INSERT INTO orders (user_id, total, delivery_address, phone, payment_method, status) VALUES (?, ?, ?, ?, 'Cash on delivery', 'Pending')");
            $insert->execute([current_user()['id'], $orderTotal, $address, $phone]);
            $orderId = (int)$pdo->lastInsertId();
            $lineInsert = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price) VALUES (?, ?, ?, ?, ?)");
            $stockUpdate = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            foreach ($orderLines as [$p, $quantity]) {
                $lineInsert->execute([$orderId, $p['id'], $p['name'], $quantity, $p['price']]);
                $stockUpdate->execute([$quantity, $p['id']]);
            }
            $pdo->commit();
            $_SESSION['cart'] = [];
            $_SESSION['last_order_id'] = $orderId;
            header('Location: order-success.php'); exit;
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = $ex instanceof RuntimeException ? $ex->getMessage() : 'We could not place your order. Please try again.';
        }
    }
}
$pageTitle = 'Checkout';
require 'includes/header.php';
?>
<div class="page-title"><span class="eyebrow">ALMOST THERE</span><h1>Checkout</h1><p>Confirm your delivery details to place your order.</p></div>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<div class="checkout-layout">
<form method="post" class="form-card">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <h2>Delivery details</h2>
    <label>Full name<input value="<?= e(current_user()['name']) ?>" disabled></label>
    <label>Phone number<input name="phone" required placeholder="e.g. 071 234 5678" value="<?= e($_POST['phone'] ?? '') ?>"></label>
    <label>Delivery address<textarea name="address" rows="4" required placeholder="Street, suburb, city and postal code"><?= e($_POST['address'] ?? '') ?></textarea></label>
    <div class="payment-note"><strong>Payment method</strong><span>Cash on delivery (demo checkout)</span></div>
    <button class="button button-dark full-width">Place order · <?= money($total) ?></button>
</form>
<aside class="order-summary"><h2>Your order</h2>
    <?php foreach ($products as $p): $qty = min((int)$cart[$p['id']], (int)$p['stock']); ?>
    <div class="summary-line"><span><?= e($p['name']) ?> × <?= $qty ?></span><strong><?= money($p['price'] * $qty) ?></strong></div>
    <?php endforeach; ?>
    <hr><div class="summary-line total-line"><span>Total</span><strong><?= money($total) ?></strong></div>
</aside>
</div>
<?php require 'includes/footer.php'; ?>

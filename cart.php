<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    if ($action === 'add' && $id) {
        $stmt = $pdo->prepare("SELECT id, stock FROM products WHERE id = ? AND is_active = 1");
        $stmt->execute([$id]); $product = $stmt->fetch();
        if ($product && (int)$product['stock'] > 0) {
            $qty = max(1, (int)($_POST['quantity'] ?? 1));
            $_SESSION['cart'][$id] = min((int)$product['stock'], ($_SESSION['cart'][$id] ?? 0) + $qty);
            $_SESSION['flash'] = 'Product added to your cart.';
        }
    } elseif ($action === 'update') {
        foreach (($_POST['quantities'] ?? []) as $productId => $quantity) {
            $productId = (int)$productId; $quantity = (int)$quantity;
            if ($quantity <= 0) { unset($_SESSION['cart'][$productId]); continue; }
            $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ? AND is_active = 1");
            $stmt->execute([$productId]); $row = $stmt->fetch();
            if ($row) $_SESSION['cart'][$productId] = min($quantity, (int)$row['stock']);
            else unset($_SESSION['cart'][$productId]);
        }
    } elseif ($action === 'remove' && $id) {
        unset($_SESSION['cart'][$id]);
    }
    header('Location: cart.php'); exit;
}
$pageTitle = 'Your cart';
$cart = $_SESSION['cart'] ?? [];
$items = []; $total = 0;
if ($cart) {
    $ids = array_map('intval', array_keys($cart));
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($marks) AND is_active = 1");
    $stmt->execute($ids);
    foreach ($stmt->fetchAll() as $p) {
        $qty = min((int)$cart[$p['id']], (int)$p['stock']);
        if ($qty < 1) { unset($_SESSION['cart'][$p['id']]); continue; }
        $p['quantity'] = $qty; $p['line_total'] = $qty * (float)$p['price'];
        $total += $p['line_total']; $items[] = $p;
    }
}
require 'includes/header.php';
?>
<div class="page-title"><span class="eyebrow">YOUR BAG</span><h1>Shopping cart</h1></div>
<?php if (!empty($_SESSION['flash'])): ?><div class="alert success"><?= e($_SESSION['flash']); unset($_SESSION['flash']); ?></div><?php endif; ?>
<?php if (!$items): ?>
    <div class="empty-state"><div class="empty-icon">🛍</div><h2>Your cart is empty</h2><p>Looks like you haven't added anything yet.</p><a href="index.php" class="button button-dark">Start shopping</a></div>
<?php else: ?>
<div class="cart-layout">
    <form method="post" class="cart-items">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="update">
        <?php foreach ($items as $item): ?>
        <div class="cart-item">
            <div class="cart-thumb"><?php if ($item['image_url']): ?><img src="<?= e($item['image_url']) ?>" alt=""><?php else: ?><span><?= e(strtoupper(substr($item['name'],0,1))) ?></span><?php endif; ?></div>
            <div class="cart-description"><a href="product.php?id=<?= (int)$item['id'] ?>"><?= e($item['name']) ?></a><small><?= money($item['price']) ?> each</small></div>
            <input class="quantity-input" type="number" name="quantities[<?= (int)$item['id'] ?>]" value="<?= $item['quantity'] ?>" min="0" max="<?= (int)$item['stock'] ?>" aria-label="Quantity for <?= e($item['name']) ?>">
            <strong><?= money($item['line_total']) ?></strong>
            <button class="remove-button" type="submit" form="remove-<?= (int)$item['id'] ?>" aria-label="Remove item">×</button>
        </div>
        <?php endforeach; ?>
        <button class="button button-outline" type="submit">Update cart</button>
    </form>
    <aside class="order-summary"><h2>Order summary</h2><div class="summary-line"><span>Subtotal</span><strong><?= money($total) ?></strong></div><div class="summary-line"><span>Delivery</span><span>Calculated at checkout</span></div><hr><div class="summary-line total-line"><span>Total</span><strong><?= money($total) ?></strong></div><a href="checkout.php" class="button button-dark full-width">Proceed to checkout</a><a href="index.php" class="text-link centered">Continue shopping</a></aside>
</div>
<?php foreach ($items as $item): ?><form id="remove-<?= (int)$item['id'] ?>" method="post"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>"></form><?php endforeach; ?>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>

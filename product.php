<?php
require_once 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) { http_response_code(404); exit('Product not found.'); }
$pageTitle = $product['name'];
require 'includes/header.php';
?>
<div class="breadcrumb"><a href="index.php">Home</a> / <?= e($product['name']) ?></div>
<section class="product-detail">
    <div class="detail-image">
        <?php if ($product['image_url']): ?><img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>">
        <?php else: ?><div class="image-placeholder large"><span><?= e(strtoupper(substr($product['name'],0,1))) ?></span></div><?php endif; ?>
    </div>
    <div class="detail-copy">
        <span class="eyebrow"><?= e($product['category']) ?></span>
        <h1><?= e($product['name']) ?></h1>
        <div class="detail-price"><?= money($product['price']) ?></div>
        <p><?= nl2br(e($product['description'])) ?></p>
        <p class="stock-note"><?= (int)$product['stock'] > 0 ? (int)$product['stock'] . ' available' : 'Out of stock' ?></p>
        <?php if ((int)$product['stock'] > 0): ?>
        <form action="cart.php" method="post" class="add-detail-form">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
            <input type="number" name="quantity" value="1" min="1" max="<?= (int)$product['stock'] ?>" aria-label="Quantity">
            <button class="button button-dark">Add to cart</button>
        </form>
        <?php endif; ?>
        <a href="index.php" class="text-link">← Continue shopping</a>
    </div>
</section>
<?php require 'includes/footer.php'; ?>

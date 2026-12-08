<?php
require_once 'config.php';
$pageTitle = 'Home';
$search = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');

$categories = $pdo->query("SELECT DISTINCT category FROM products WHERE is_active = 1 ORDER BY category")->fetchAll();
$sql = "SELECT * FROM products WHERE is_active = 1";
$params = [];
if ($search !== '') {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($category !== '') {
    $sql .= " AND category = ?";
    $params[] = $category;
}
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
require 'includes/header.php';
?>
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">YOUR EVERYDAY ONLINE STORE</span>
        <h1>Find something<br><em>you'll love.</em></h1>
        <p>Discover useful everyday products at prices that make sense.</p>
        <a class="button button-light" href="#products">Explore products <span>→</span></a>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
        <div class="shopping-bag"><span>SHOP</span><b>✦</b></div>
        <div class="float-tag tag-one">Good finds</div><div class="float-tag tag-two">Easy checkout</div>
    </div>
</section>

<section class="section-heading" id="products">
    <div><span class="eyebrow">THE COLLECTION</span><h2>Shop our products</h2></div>
    <form class="search-form" method="get">
        <input type="search" name="q" placeholder="Search products..." value="<?= e($search) ?>">
        <?php if ($category !== ''): ?><input type="hidden" name="category" value="<?= e($category) ?>"><?php endif; ?>
        <button class="button button-dark" type="submit">Search</button>
    </form>
</section>
<div class="category-row">
    <a class="category-pill <?= $category === '' ? 'active' : '' ?>" href="index.php#products">All products</a>
    <?php foreach ($categories as $item): ?>
        <a class="category-pill <?= $category === $item['category'] ? 'active' : '' ?>" href="?category=<?= urlencode($item['category']) ?>#products"><?= e($item['category']) ?></a>
    <?php endforeach; ?>
</div>

<?php if (!$products): ?>
    <div class="empty-state"><h3>No products found</h3><p>Try another search or category.</p><a href="index.php" class="button button-dark">Clear filters</a></div>
<?php else: ?>
<div class="product-grid">
    <?php foreach ($products as $product): ?>
        <article class="product-card">
            <a class="product-image" href="product.php?id=<?= (int)$product['id'] ?>">
                <?php if ($product['image_url']): ?>
                    <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                <?php else: ?>
                    <div class="image-placeholder"><span><?= e(strtoupper(substr($product['name'], 0, 1))) ?></span></div>
                <?php endif; ?>
                <span class="image-label"><?= e($product['category']) ?></span>
            </a>
            <div class="product-info">
                <a href="product.php?id=<?= (int)$product['id'] ?>" class="product-name"><?= e($product['name']) ?></a>
                <p><?= e(mb_strimwidth($product['description'], 0, 78, '…')) ?></p>
                <div class="product-bottom"><strong><?= money($product['price']) ?></strong>
                    <form action="cart.php" method="post">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                        <button class="add-button" aria-label="Add <?= e($product['name']) ?> to cart">+</button>
                    </form>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>

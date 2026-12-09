<?php
include 'header.php';
$filter = $_GET['style'] ?? 'all';
if (strcasecmp($filter, 'MINIMALIST') === 0) {
    $filter = 'all';
}

if ($filter !== 'all') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = 'gown' AND sub_category = ?");
    $stmt->execute([$filter]);
} else {
    $stmt = $pdo->query("SELECT * FROM products WHERE category = 'gown'");
}
$gowns = $stmt->fetchAll();
$sizes = ['XS', 'S', 'M', 'L', 'XL', 'Custom'];
?>

<main class="container">
    <div class="section-head">
        <p class="eyebrow">Bridal Collection</p>
        <h1 class="page-title">Bridal Gowns</h1>
    </div>

    <div class="filter-bar">
        <a href="bridal_gowns.php?style=all" class="filter-pill <?= $filter === 'all' ? 'active' : '' ?>">All Gowns</a>
        <a href="bridal_gowns.php?style=MYANMAR TRADITIONAL" class="filter-pill <?= $filter === 'MYANMAR TRADITIONAL' ? 'active' : '' ?>">MYANMAR TRADITIONAL</a>
        <a href="bridal_gowns.php?style=BALL GOWN" class="filter-pill <?= $filter === 'BALL GOWN' ? 'active' : '' ?>">BALL GOWN</a>
        <a href="bridal_gowns.php?style=A-LINE" class="filter-pill <?= $filter === 'A-LINE' ? 'active' : '' ?>">A-LINE</a>
        <a href="bridal_gowns.php?style=mermaid" class="filter-pill <?= $filter === 'mermaid' ? 'active' : '' ?>">Mermaid</a>
    </div>

    <div class="grid-3">
        <?php foreach ($gowns as $gown): ?>
        <?php
        $stock = isset($gown['stock']) ? (int)$gown['stock'] : 1;
        $isSoldOut = ($stock <= 0);
        $discount = isset($gown['discount_percent']) ? (int)$gown['discount_percent'] : 0;
        $origPrice = (float)$gown['price'];
        $finalPrice = $discount > 0 ? $origPrice * (1 - ($discount / 100)) : $origPrice;
        $isBestSeller = !empty($gown['is_bestseller']);
        ?>
        <div class="card" style="<?= $isSoldOut ? 'opacity: 0.55;' : '' ?>">
            <div style="position: relative; <?= $isSoldOut ? 'filter: grayscale(45%);' : '' ?>">
                <?php if ($isBestSeller): ?>
                    <span style="position: absolute; top: 10px; left: 10px; background: var(--gold, #C5A059); color: #FFFFFF; padding: 0.25rem 0.65rem; border-radius: 999px; font-size: 0.72rem; font-weight: 600; z-index: 2;">
                        ★ Best Seller
                    </span>
                <?php endif; ?>

                <?php if ($isSoldOut): ?>
                    <span style="position: absolute; top: 10px; right: 10px; background: #991B1B; color: #FFFFFF; padding: 0.3rem 0.75rem; border-radius: 999px; font-size: 0.72rem; font-weight: 600; z-index: 2;">
                        Sold Out
                    </span>
                <?php elseif ($discount > 0): ?>
                    <span style="position: absolute; top: 10px; right: 10px; background: #166534; color: #FFFFFF; padding: 0.25rem 0.65rem; border-radius: 999px; font-size: 0.72rem; font-weight: 600; z-index: 2;">
                        -<?= $discount ?>% OFF
                    </span>
                <?php endif; ?>

                <img src="<?= htmlspecialchars($gown['image_url']) ?>" alt="<?= htmlspecialchars($gown['title']) ?>" class="card-img">
            </div>

            <div class="card-body">
                <h3 class="card-title"><?= htmlspecialchars($gown['title']) ?></h3>
                <p class="card-desc"><?= htmlspecialchars($gown['fabric_desc']) ?></p>

                <p class="card-price">
                    <?php if ($discount > 0): ?>
                        <span style="text-decoration: line-through; color: var(--muted); font-size: 0.85rem; font-weight: 400; margin-right: 0.4rem;">
                            $<?= number_format($origPrice, 2) ?>
                        </span>
                        <span>$<?= number_format($finalPrice, 2) ?></span>
                    <?php else: ?>
                        <span>$<?= number_format($origPrice, 2) ?></span>
                    <?php endif; ?>
                </p>

                <?php if ($isSoldOut): ?>
                    <button type="button" disabled style="width: 100%; margin-top: auto; opacity: 0.6; cursor: not-allowed; background: #6B7280; color: #FFFFFF; border: none; padding: 0.75rem 1rem; border-radius: 8px; font-weight: 600;">
                        Out of Stock
                    </button>
                <?php else: ?>
                    <form method="POST" action="bridal_gowns.php" style="margin-top:auto;">
                        <input type="hidden" name="action" value="add_to_bag">
                        <input type="hidden" name="product_id" value="<?= $gown['id'] ?>">
                        <input type="hidden" name="redirect_to" value="bridal_gowns.php">

                        <span class="size-label">Select Size</span>
                        <div class="size-group">
                            <?php foreach ($sizes as $idx => $sz): ?>
                            <label class="size-radio">
                                <input type="radio" name="selected_size" value="<?= $sz ?>" <?= $idx === 2 ? 'checked' : '' ?>>
                                <span><?= $sz ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>

                        <button type="submit" class="btn-dark" style="width:100%;">+ Add to Fitting Bag</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include 'footer.php'; ?>
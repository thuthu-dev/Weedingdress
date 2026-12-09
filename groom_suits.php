<?php
include 'header.php';
$filter = $_GET['style'] ?? 'all';
if ($filter !== 'all') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = 'suit' AND sub_category = ?");
    $stmt->execute([$filter]);
} else {
    $stmt = $pdo->query("SELECT * FROM products WHERE category = 'suit'");
}
$suits = $stmt->fetchAll();
$sizes = ['38R', '40R', '42R', '44L', '46L', 'Custom'];
?>

<main class="container">
    <div class="section-head">
        <p class="eyebrow">Menswear Tailoring</p>
        <h1 class="page-title">Groom Suits</h1>
    </div>

    <div class="filter-bar">
        <a href="groom_suits.php?style=all" class="filter-pill <?= $filter === 'all' ? 'active' : '' ?>">All Suits</a>
        <a href="groom_suits.php?style=MYANMAR TRADITIONAL" class="filter-pill <?= $filter === 'MYANMAR TRADITIONAL' ? 'active' : '' ?>">MYANMAR TRADITIONAL</a>
        <a href="groom_suits.php?style=tuxedo" class="filter-pill <?= $filter === 'tuxedo' ? 'active' : '' ?>">Tuxedos</a>
        <a href="groom_suits.php?style=linen" class="filter-pill <?= $filter === 'linen' ? 'active' : '' ?>">Coastal Linen</a>
        <a href="groom_suits.php?style=velvet" class="filter-pill <?= $filter === 'velvet' ? 'active' : '' ?>">Evening Velvet</a>
    </div>

    <div class="grid-3">
        <?php foreach ($suits as $suit): ?>
        <?php
        $stock = isset($suit['stock']) ? (int)$suit['stock'] : 1;
        $isSoldOut = ($stock <= 0);
        $discount = isset($suit['discount_percent']) ? (int)$suit['discount_percent'] : 0;
        $origPrice = (float)$suit['price'];
        $finalPrice = $discount > 0 ? $origPrice * (1 - ($discount / 100)) : $origPrice;
        $isBestSeller = !empty($suit['is_bestseller']);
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

                <img src="<?= htmlspecialchars($suit['image_url']) ?>" alt="<?= htmlspecialchars($suit['title']) ?>" class="card-img">
            </div>

            <div class="card-body">
                <h3 class="card-title"><?= htmlspecialchars($suit['title']) ?></h3>
                <p class="card-desc"><?= htmlspecialchars($suit['fabric_desc']) ?></p>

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
                    <form method="POST" action="groom_suits.php" style="margin-top:auto;">
                        <input type="hidden" name="action" value="add_to_bag">
                        <input type="hidden" name="product_id" value="<?= $suit['id'] ?>">
                        <input type="hidden" name="redirect_to" value="groom_suits.php">

                        <span class="size-label">Select Suit Size</span>
                        <div class="size-group">
                            <?php foreach ($sizes as $idx => $sz): ?>
                            <label class="size-radio">
                                <input type="radio" name="selected_size" value="<?= $sz ?>" <?= $idx === 1 ? 'checked' : '' ?>>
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
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'header.php';

$hasOutfit = false;
$hasMakeup = false;
$hasVenue  = !empty($_SESSION['venue_time']['venue']);

if (!empty($_SESSION['bag']) && is_array($_SESSION['bag'])) {
    foreach ($_SESSION['bag'] as $bagItem) {
        $cat = strtolower(trim((string)($bagItem['category'] ?? '')));
        if (in_array($cat, ['gown', 'suit', 'bridal', 'groom'], true)) {
            $hasOutfit = true;
        } elseif (in_array($cat, ['beauty', 'makeup_acc', 'makeup', 'accessories'], true)) {
            $hasMakeup = true;
        } elseif ($cat === 'venue') {
            $hasVenue = true;
        }
    }
}

$filter = strtolower(trim($_GET['type'] ?? 'all'));
if (!in_array($filter, ['all', 'makeup', 'accessories'], true)) {
    $filter = 'all';
}

$stmt = $pdo->query("SELECT * FROM products WHERE LOWER(TRIM(category)) = 'beauty' ORDER BY id ASC");
$allItems = $stmt->fetchAll();

$items = [];
foreach ($allItems as $row) {
    $sub   = strtolower(trim((string)($row['sub_category'] ?? '')));
    $title = strtolower(trim((string)($row['title'] ?? '')));

    $isMakeup    = str_contains($sub, 'makeup') || str_contains($title, 'makeup');
    $isAccessory = str_contains($sub, 'access') || str_contains($title, 'access') || str_contains($sub, 'jewelry') || str_contains($sub, 'veil');

    if ($filter === 'all') {
        $items[] = $row;
    } elseif ($filter === 'makeup' && $isMakeup) {
        $items[] = $row;
    } elseif ($filter === 'accessories' && ($isAccessory || (!$isMakeup && $sub === 'accessories'))) {
        $items[] = $row;
    }
}

$cleanRedirect = ($filter === 'all')
    ? 'makeup_acc.php'
    : 'makeup_acc.php?type=' . urlencode($filter);
?>

<main class="container">
    <div class="section-head">
        <p class="eyebrow">Atelier Beauty &amp; Finishing Touches</p>
        <h1 class="page-title">Makeup &amp; Accessories</h1>
    </div>

    <div class="filter-bar">
        <a href="makeup_acc.php?type=all" class="filter-pill <?= $filter === 'all' ? 'active' : '' ?>">All</a>
        <a href="makeup_acc.php?type=makeup" class="filter-pill <?= $filter === 'makeup' ? 'active' : '' ?>">Makeup</a>
        <a href="makeup_acc.php?type=accessories" class="filter-pill <?= $filter === 'accessories' ? 'active' : '' ?>">Accessories</a>
    </div>

    <?php if (empty($items)): ?>
        <div class="panel" style="text-align:center; padding:2.5rem 1.5rem;">
            <p style="color:var(--muted); margin:0;">No items found in this category yet.</p>
        </div>
    <?php else: ?>
        <div class="grid-3">
            <?php foreach ($items as $item): ?>
            <?php
            $stock        = isset($item['stock']) ? (int)$item['stock'] : 1;
            $isSoldOut    = ($stock <= 0);
            $discount     = isset($item['discount_percent']) ? (int)$item['discount_percent'] : 0;
            $origPrice    = (float)$item['price'];
            $finalPrice   = $discount > 0 ? $origPrice * (1 - ($discount / 100)) : $origPrice;
            $isBestSeller = !empty($item['is_bestseller']);
            $subLabel     = trim((string)($item['sub_category'] ?? 'Atelier Selection'));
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

                    <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="card-img" style="width: 100%; height: 320px; object-fit: cover; object-position: top;">
                </div>

                <div class="card-body">
                    <span class="eyebrow" style="font-size:0.65rem;"><?= htmlspecialchars(strtoupper($subLabel)) ?></span>
                    <h3 class="card-title"><?= htmlspecialchars($item['title']) ?></h3>
                    <p class="card-desc"><?= htmlspecialchars($item['fabric_desc']) ?></p>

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
                        <form method="POST" action="<?= htmlspecialchars($cleanRedirect) ?>" style="margin-top:auto;">
                            <input type="hidden" name="action" value="add_to_bag">
                            <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                            <input type="hidden" name="selected_size" value="Standard Package">
                            <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($cleanRedirect) ?>">
                            <button type="submit" class="btn-dark" style="width:100%;">+ Add to Fitting Bag</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>
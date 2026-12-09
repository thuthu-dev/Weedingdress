<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Prevent displaying cached pages via browser back/forward buttons
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// ==========================================
// 1. ADMIN LOGOUT & SESSION ACCESS GUARD
// ==========================================
if (isset($_GET['logout'])) {
    unset(
        $_SESSION['admin_logged_in'],
        $_SESSION['user_logged_in'],
        $_SESSION['user_id'],
        $_SESSION['user_name'],
        $_SESSION['username'],
        $_SESSION['user_role'],
        $_SESSION['pending_bag_item']
    );
    session_write_close();
    header("Location: index.php");
    exit;
}

// Redirect to index.php if not logged in as admin
if (empty($_SESSION['admin_logged_in'])) {
    header("Location: index.php");
    exit;
}

require_once 'db.php';

// ==========================================
// 2. AUTHENTICATED ADMIN CRUD OPERATIONS (BEFORE HEADER OUTPUT)
// ==========================================
$statusMsg = '';

// CREATE: Add New Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_product'])) {
    $category        = $_POST['category'] ?? 'gown';
    $subCat          = trim($_POST['sub_category'] ?? '');
    $title           = trim($_POST['title'] ?? '');
    $fabricDesc      = trim($_POST['fabric_desc'] ?? '');
    $price           = (float)($_POST['price'] ?? 0);
    $imageUrl        = trim($_POST['image_url'] ?? '');
    $stock           = max(0, (int)($_POST['stock'] ?? 0));
    $discountPercent = max(0, min(90, (int)($_POST['discount_percent'] ?? 0)));
    $isBestseller    = isset($_POST['is_bestseller']) ? 1 : 0;

    if ($title !== '' && $price > 0 && $imageUrl !== '') {
        $stmt = $pdo->prepare("INSERT INTO products (category, sub_category, title, fabric_desc, price, image_url, stock, is_bestseller, discount_percent) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$category, $subCat, $title, $fabricDesc, $price, $imageUrl, $stock, $isBestseller, $discountPercent]);
        header("Location: admin.php?msg=created");
        exit;
    } else {
        $statusMsg = 'Please complete all required fields properly.';
    }
}

// UPDATE: Save Edited Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $editId          = (int)$_POST['product_id'];
    $category        = $_POST['category'] ?? 'gown';
    $subCat          = trim($_POST['sub_category'] ?? '');
    $title           = trim($_POST['title'] ?? '');
    $fabricDesc      = trim($_POST['fabric_desc'] ?? '');
    $price           = (float)($_POST['price'] ?? 0);
    $imageUrl        = trim($_POST['image_url'] ?? '');
    $stock           = max(0, (int)($_POST['stock'] ?? 0));
    $discountPercent = max(0, min(90, (int)($_POST['discount_percent'] ?? 0)));
    $isBestseller    = isset($_POST['is_bestseller']) ? 1 : 0;

    if ($editId > 0 && $title !== '' && $price > 0 && $imageUrl !== '') {
        $stmt = $pdo->prepare("UPDATE products SET category = ?, sub_category = ?, title = ?, fabric_desc = ?, price = ?, image_url = ?, stock = ?, is_bestseller = ?, discount_percent = ? WHERE id = ?");
        $stmt->execute([$category, $subCat, $title, $fabricDesc, $price, $imageUrl, $stock, $isBestseller, $discountPercent, $editId]);
        header("Location: admin.php?msg=updated");
        exit;
    }
}

// QUICK TOGGLE: Best Seller Status
if (isset($_GET['toggle_bestseller'])) {
    $prodId = (int)$_GET['toggle_bestseller'];
    if ($prodId > 0) {
        $stmt = $pdo->prepare("UPDATE products SET is_bestseller = CASE WHEN is_bestseller = 1 THEN 0 ELSE 1 END WHERE id = ?");
        $stmt->execute([$prodId]);
        header("Location: admin.php?msg=bestseller_toggled");
        exit;
    }
}

// DELETE: Remove Product
if (isset($_GET['delete_product'])) {
    $delId = (int)$_GET['delete_product'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$delId]);
    header("Location: admin.php?msg=deleted");
    exit;
}

// CONFIRM: Approve Appointment
if (isset($_GET['confirm_appt'])) {
    $apptId = (int)$_GET['confirm_appt'];
    $stmt = $pdo->prepare("UPDATE appointments SET status = 'confirmed' WHERE id = ?");
    $stmt->execute([$apptId]);
    header("Location: admin.php?msg=appt_confirmed");
    exit;
}

// CANCEL: Cancel Appointment
if (isset($_GET['cancel_appt'])) {
    $apptId = (int)$_GET['cancel_appt'];
    $stmt = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ?");
    $stmt->execute([$apptId]);
    header("Location: admin.php?msg=appt_cancelled");
    exit;
}

// DELETE: Remove Appointment
if (isset($_GET['delete_appt'])) {
    $apptId = (int)$_GET['delete_appt'];
    $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
    $stmt->execute([$apptId]);
    header("Location: admin.php?msg=appt_deleted");
    exit;
}

// Status Banner Messages
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'created')            $statusMsg = 'New item created and added to catalogue.';
    if ($_GET['msg'] === 'updated')            $statusMsg = 'Item details updated successfully.';
    if ($_GET['msg'] === 'bestseller_toggled') $statusMsg = 'Best Seller status updated.';
    if ($_GET['msg'] === 'deleted')            $statusMsg = 'Catalogue item deleted.';
    if ($_GET['msg'] === 'appt_confirmed')     $statusMsg = 'Appointment confirmed successfully.';
    if ($_GET['msg'] === 'appt_cancelled')     $statusMsg = 'Appointment cancelled.';
    if ($_GET['msg'] === 'appt_deleted')       $statusMsg = 'Appointment record deleted.';
}

// Check if Edit Mode is Active for a Product
$editItem = null;
if (isset($_GET['edit_product'])) {
    $editId = (int)$_GET['edit_product'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}

// Fetch All Appointments & Products
$appointments = $pdo->query("SELECT * FROM appointments ORDER BY created_at DESC")->fetchAll();
$products     = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();

include 'header.php';
?>

<main class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:2rem;">
        <div>
            <p class="eyebrow">Atelier Management</p>
            <h1 class="page-title" style="margin-bottom:0;">Admin Dashboard</h1>
        </div>
        <a href="admin.php?logout=1" class="filter-pill" style="border-color:#9E3A3A; color:#9E3A3A; font-weight:600;">Logout</a>
    </div>

    <?php if ($statusMsg): ?>
        <div class="panel" style="border-color: var(--gold); margin-bottom: 1.8rem; text-align: center;">
            <strong><?= htmlspecialchars($statusMsg) ?></strong>
        </div>
    <?php endif; ?>

    <!-- SECTION 1: BOOKED FITTING APPOINTMENTS -->
    <div class="panel" style="margin-bottom: 2.5rem; overflow-x: auto;">
        <h3 style="margin-bottom: 1rem;">Booked Fitting Appointments (<?= count($appointments) ?>)</h3>

        <?php if (empty($appointments)): ?>
            <p style="color: var(--muted); font-size: 0.9rem;">No fitting appointments booked yet.</p>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse; font-size: 0.86rem; text-align: left;">
                <thead>
                    <tr style="border-bottom: 1.5px solid var(--border); color: var(--muted); text-transform: uppercase; font-size: 0.72rem; letter-spacing: 0.08em;">
                        <th style="padding: 0.7rem;">Ref</th>
                        <th style="padding: 0.7rem;">Bride / Couple</th>
                        <th style="padding: 0.7rem;">Contact</th>
                        <th style="padding: 0.7rem;">Date &amp; Slot</th>
                        <th style="padding: 0.7rem;">Venue &amp; Time</th>
                        <th style="padding: 0.7rem;">Selected Items &amp; Sizes</th>
                        <th style="padding: 0.7rem;">Notes</th>
                        <th style="padding: 0.7rem;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appt): ?>
                    <?php $st = strtolower(trim($appt['status'] ?? 'pending')); ?>
                    <tr style="border-bottom: 1px solid var(--border); vertical-align: top;">
                        <td style="padding: 0.75rem; font-weight: 600; color: var(--gold); white-space: nowrap;"><?= htmlspecialchars($appt['booking_ref']) ?></td>
                        <td style="padding: 0.75rem; font-weight: 600;"><?= htmlspecialchars($appt['client_name']) ?></td>
                        <td style="padding: 0.75rem; color: var(--muted);">
                            <?= htmlspecialchars($appt['phone']) ?><br>
                            <?= htmlspecialchars($appt['email']) ?>
                        </td>
                        <td style="padding: 0.75rem; white-space: nowrap;">
                            <strong><?= htmlspecialchars($appt['fitting_date']) ?></strong><br>
                            <span style="color: var(--muted);"><?= htmlspecialchars($appt['time_slot']) ?></span>
                        </td>
                        <td style="padding: 0.75rem;">
                            <?= htmlspecialchars($appt['venue_choice']) ?><br>
                            <span style="color: var(--muted);"><?= htmlspecialchars($appt['lighting_choice']) ?></span>
                        </td>
                        <td style="padding: 0.75rem; max-width: 220px;"><?= htmlspecialchars($appt['selected_items']) ?></td>
                        <td style="padding: 0.75rem; color: var(--muted);"><?= htmlspecialchars($appt['notes'] ?: '-') ?></td>
                        <td style="padding: 0.75rem; white-space: nowrap;">
                            <?php if ($st === 'confirmed'): ?>
                                <span style="display:inline-block; background:#DCFCE7; color:#166534; padding:0.25rem 0.65rem; border-radius:999px; font-size:0.75rem; font-weight:600; margin-right:0.35rem;">✓ Confirmed</span>
                            <?php else: ?>
                                <a href="admin.php?confirm_appt=<?= $appt['id'] ?>" style="display:inline-block; background:#16A34A; color:#FFF; padding:0.3rem 0.7rem; border-radius:999px; font-size:0.75rem; font-weight:600; text-decoration:none; margin-right:0.35rem;">Confirm</a>
                            <?php endif; ?>

                            <?php if ($st === 'cancelled'): ?>
                                <span style="display:inline-block; background:#FEE2E2; color:#991B1B; padding:0.25rem 0.65rem; border-radius:999px; font-size:0.75rem; font-weight:600; margin-right:0.35rem;">Cancelled</span>
                            <?php else: ?>
                                <a href="admin.php?cancel_appt=<?= $appt['id'] ?>" onclick="return confirm('Cancel this appointment?');" style="display:inline-block; background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; padding:0.25rem 0.65rem; border-radius:999px; font-size:0.75rem; font-weight:600; text-decoration:none; margin-right:0.35rem;">Cancel</a>
                            <?php endif; ?>

                            <a href="admin.php?delete_appt=<?= $appt['id'] ?>" onclick="return confirm('Delete this appointment?');" style="color:#9E3A3A; font-size:0.78rem; font-weight:600; text-decoration:none;">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <!-- SECTION 2: CREATE / UPDATE PRODUCT & MANAGE CATALOGUE -->
    <div class="two-col">
        <!-- Left Form: Create OR Update -->
        <div class="panel" id="product-form" style="<?= $editItem ? 'border-color: var(--gold);' : '' ?>">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                <h3><?= $editItem ? 'Update Catalogue Item #' . $editItem['id'] : 'Create New Catalogue Item' ?></h3>
                <?php if ($editItem): ?>
                    <a href="admin.php" style="font-size:0.78rem; color:var(--muted); text-decoration:none;">Cancel Edit</a>
                <?php endif; ?>
            </div>

            <form method="POST" action="admin.php">
                <?php if ($editItem): ?>
                    <input type="hidden" name="update_product" value="1">
                    <input type="hidden" name="product_id" value="<?= $editItem['id'] ?>">
                <?php else: ?>
                    <input type="hidden" name="create_product" value="1">
                <?php endif; ?>

                <div class="form-group">
                    <label>Main Category</label>
                    <select name="category" class="form-control">
                        <option value="gown" <?= ($editItem['category'] ?? '') === 'gown' ? 'selected' : '' ?>>Bridal Gown</option>
                        <option value="suit" <?= ($editItem['category'] ?? '') === 'suit' ? 'selected' : '' ?>>Groom Suit</option>
                        <option value="beauty" <?= ($editItem['category'] ?? '') === 'beauty' ? 'selected' : '' ?>>Makeup &amp; Accessories</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Sub-Category / Style Tag</label>
                    <input type="text" name="sub_category" class="form-control" required
                           value="<?= htmlspecialchars($editItem['sub_category'] ?? '') ?>"
                           placeholder="e.g., ballgown, minimalist, tuxedo, makeup, accessories">
                </div>

                <div class="form-group">
                    <label>Item Title</label>
                    <input type="text" name="title" class="form-control" required
                           value="<?= htmlspecialchars($editItem['title'] ?? '') ?>"
                           placeholder="e.g., Aurelia Royal Silk Gown">
                </div>

                <div class="form-group">
                    <label>Fabric / Description</label>
                    <input type="text" name="fabric_desc" class="form-control" required
                           value="<?= htmlspecialchars($editItem['fabric_desc'] ?? '') ?>"
                           placeholder="e.g., Hand-beaded silk satin with cathedral train">
                </div>

                <div class="form-group">
                    <label>Original Price (USD)</label>
                    <input type="text" inputmode="decimal" name="price" class="form-control" required
                           oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                           value="<?= htmlspecialchars((string)($editItem['price'] ?? '')) ?>"
                           placeholder="4900.00">
                </div>

                <div class="form-group">
                    <label>Discount (%)</label>
                    <input type="text" inputmode="numeric" name="discount_percent" class="form-control"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                           value="<?= htmlspecialchars((string)($editItem['discount_percent'] ?? 0)) ?>"
                           placeholder="0">
                </div>

                <div class="form-group">
                    <label>Stock Quantity (0 shows as Sold Out on customer pages)</label>
                    <input type="text" inputmode="numeric" name="stock" class="form-control" required
                           oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                           value="<?= htmlspecialchars((string)($editItem['stock'] ?? 10)) ?>">
                </div>

                <div class="form-group">
                    <label>Image URL</label>
                    <input type="url" name="image_url" class="form-control" required
                           value="<?= htmlspecialchars($editItem['image_url'] ?? '') ?>"
                           placeholder="https://images.unsplash.com/...">
                </div>

                <div class="form-group" style="display:flex; align-items:center; gap:0.5rem;">
                    <input type="checkbox" id="is_bestseller" name="is_bestseller" value="1"
                           <?= !empty($editItem['is_bestseller']) ? 'checked' : '' ?>>
                    <label for="is_bestseller" style="margin:0;">★ Best Seller</label>
                </div>

                <button type="submit" class="btn-dark" style="width: 100%; padding: 0.85rem;">
                    <?= $editItem ? 'Save Updated Item' : '+ Create Item' ?>
                </button>
            </form>
        </div>

        <!-- Right List: All Products with Best Seller Toggle, Edit & Delete -->
        <div class="panel">
            <h3 style="margin-bottom: 1rem;">Current Catalogue (<?= count($products) ?>)</h3>
            <?php if (empty($products)): ?>
                <p style="color: var(--muted); font-size: 0.9rem;">No items in catalogue yet.</p>
            <?php else: ?>
                <?php foreach ($products as $prod): ?>
                    <?php
                    $pStock       = (int)($prod['stock'] ?? 0);
                    $pDisc        = (int)($prod['discount_percent'] ?? 0);
                    $pOrig        = (float)$prod['price'];
                    $pFinal       = $pDisc > 0 ? $pOrig * (1 - ($pDisc / 100)) : $pOrig;
                    $isBestseller = !empty($prod['is_bestseller']);
                    ?>
                    <div class="summary-item" style="justify-content: space-between; gap: 0.75rem;">
                        <div style="display: flex; align-items: center; gap: 0.85rem;">
                            <img src="<?= htmlspecialchars($prod['image_url']) ?>" alt="">
                            <div>
                                <span class="eyebrow" style="font-size: 0.62rem;">
                                    <?= strtoupper($prod['category']) ?> • <?= htmlspecialchars($prod['sub_category']) ?>
                                    <?php if ($isBestseller): ?> • ★ BEST SELLER<?php endif; ?>
                                </span>
                                <div style="font-family: Georgia, serif; font-size: 1rem;"><?= htmlspecialchars($prod['title']) ?></div>
                                <div style="font-size: 0.8rem; color: var(--muted);">
                                    <?php if ($pDisc > 0): ?>
                                        <span style="text-decoration: line-through;">$<?= number_format($pOrig, 2) ?></span>
                                        <strong style="color: var(--ink);">$<?= number_format($pFinal, 2) ?></strong>
                                        <span style="color: #166534;">(-<?= $pDisc ?>%)</span>
                                    <?php else: ?>
                                        <strong>$<?= number_format($pOrig, 2) ?></strong>
                                    <?php endif; ?>
                                    - Stock: <strong style="color: <?= $pStock <= 0 ? '#991B1B' : 'var(--ink)' ?>;"><?= $pStock ?></strong>
                                </div>
                            </div>
                        </div>
                        <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 0.4rem; white-space: nowrap;">
                            <a href="admin.php?toggle_bestseller=<?= $prod['id'] ?>"
                               style="color: <?= $isBestseller ? '#92400E' : 'var(--muted)' ?>; background: <?= $isBestseller ? '#FEF3C7' : '#F3F4F6' ?>; padding: 0.2rem 0.55rem; border-radius: 999px; font-size: 0.72rem; text-decoration: none; font-weight: 600;">
                                <?= $isBestseller ? '★ Best Seller' : '☆ Set Best Seller' ?>
                            </a>
                            <a href="admin.php?edit_product=<?= $prod['id'] ?>#product-form" style="color: var(--gold); font-size: 0.78rem; text-decoration: none; font-weight: 600;">Edit</a>
                            <a href="admin.php?delete_product=<?= $prod['id'] ?>" onclick="return confirm('Delete this item permanently?');" style="color: #9E3A3A; font-size: 0.78rem; text-decoration: none; font-weight: 600;">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
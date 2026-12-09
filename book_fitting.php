<?php
require_once 'db.php';

// appointments table တွင် user_id column မရှိသေးပါက အလိုအလျောက် ထည့်ပေးရန်
try {
    $colCheck = $pdo->query("SHOW COLUMNS FROM appointments LIKE 'user_id'");
    if (!$colCheck->fetch()) {
        $pdo->exec("ALTER TABLE appointments ADD COLUMN user_id INT NULL AFTER id");
    }
} catch (Throwable $e) {
    // Ignore if already exists or restricted
}

// Booking မတင်ရသေးခင် Bag ထဲက Item ကို ဖျက်ရန် (id သို့မဟုတ် index ဖြင့်)
if (isset($_GET['remove_item']) && empty($_SESSION['confirmed_booking'])) {
    $remVal = $_GET['remove_item'];
    if (!empty($_SESSION['bag']) && is_array($_SESSION['bag'])) {
        $removed = false;
        foreach ($_SESSION['bag'] as $k => $bagItem) {
            if ((string)($bagItem['id'] ?? '') === (string)$remVal) {
                unset($_SESSION['bag'][$k]);
                $removed = true;
                break;
            }
        }
        if (!$removed && is_numeric($remVal) && isset($_SESSION['bag'][(int)$remVal])) {
            unset($_SESSION['bag'][(int)$remVal]);
        }
        $_SESSION['bag'] = array_values($_SESSION['bag']);
        if (function_exists('saveCurrentUserSessionData')) {
            saveCurrentUserSessionData();
        }
    }
    header("Location: book_fitting.php");
    exit;
}

if (isset($_GET['new_booking'])) {
    unset($_SESSION['confirmed_booking']);
    $_SESSION['hide_db_booking_until_submit'] = true;
    if (function_exists('saveCurrentUserSessionData')) {
        saveCurrentUserSessionData();
    }
    header("Location: book_fitting.php");
    exit;
}

// Confirmed ဖြစ်ပြီးနောက် "+ Add to Bag" နှိပ်လျှင် အရင် Booking/Bag ကို ရှင်းပြီး အသစ်စတင်ရန်
if (isset($_GET['add_more'])) {
    unset($_SESSION['confirmed_booking']);
    $_SESSION['bag'] = [];
    $_SESSION['hide_db_booking_until_submit'] = true;
    if (!empty($_SESSION['user_logged_in']) && !empty($_SESSION['user_id'])) {
        $uid = (int)$_SESSION['user_id'];
        $_SESSION['user_bags'][$uid] = [];
        unset($_SESSION['user_bookings'][$uid]);
    }
    if (function_exists('saveCurrentUserSessionData')) {
        saveCurrentUserSessionData();
    }
    header("Location: bridal_gowns.php");
    exit;
}

include 'header.php';

$currentUserId = !empty($_SESSION['user_logged_in']) ? (int)($_SESSION['user_id'] ?? 0) : 0;

// ============================================================
// MEMBER DISCOUNT & MEMBERSHIP FEE (15,000) CALCULATION
// ============================================================
$isMember      = function_exists('isCurrentUserMember') ? isCurrentUserMember() : false;
$membershipFee = ($isMember && !empty($_SESSION['membership_fee_due'])) ? 15000.0 : 0.0;

$hasOutfit = false;
$hasMakeup = false;
$hasVenue  = !empty($_SESSION['venue_time']['venue']);

foreach ($_SESSION['bag'] as $item) {
    $cat = strtolower(trim((string)($item['category'] ?? '')));
    if (in_array($cat, ['gown', 'suit', 'bridal', 'groom'], true)) {
        $hasOutfit = true;
    } elseif (in_array($cat, ['makeup_acc', 'makeup', 'accessories'], true)) {
        $hasMakeup = true;
    } elseif ($cat === 'venue') {
        $hasVenue = true;
    }
}

$hasFullBundle   = ($hasOutfit && $hasMakeup && $hasVenue);
$originalTotal   = 0.0;
$discountedTotal = 0.0;
$calculatedBag   = [];

foreach ($_SESSION['bag'] as $item) {
    $cat       = strtolower(trim((string)($item['category'] ?? '')));
    $basePrice = (float)($item['price'] ?? 0);
    $itemDisc  = 0;

    if ($isMember) {
        if (in_array($cat, ['gown', 'suit', 'bridal', 'groom'], true)) {
            $itemDisc = 20;
        } elseif (in_array($cat, ['makeup_acc', 'makeup', 'accessories'], true)) {
            $itemDisc = $hasFullBundle ? 50 : 20;
        } else {
            $itemDisc = 20;
        }
    }

    $finalItemPrice   = $basePrice * (1 - ($itemDisc / 100));
    $originalTotal   += $basePrice;
    $discountedTotal += $finalItemPrice;

    $item['applied_discount'] = $itemDisc;
    $item['final_price']      = $finalItemPrice;
    $calculatedBag[]          = $item;
}

$totalSaved = max(0.0, $originalTotal - $discountedTotal);
$grandTotal = $discountedTotal + $membershipFee;

$confirmedBooking = $_SESSION['confirmed_booking'] ?? null;

// Session ထဲမှာ ပျောက်နေခဲ့ရင် Login ဝင်ထားတဲ့ User ရဲ့ Database Booking ကို ပြန်ဆွဲတင်ရန်
if (!$confirmedBooking && $currentUserId > 0 && empty($_SESSION['hide_db_booking_until_submit'])) {
    $dbBookStmt = $pdo->prepare("
        SELECT * FROM appointments
        WHERE user_id = ?
          AND LOWER(TRIM(status)) IN ('pending', 'confirmed')
        ORDER BY id DESC
        LIMIT 1
    ");
    $dbBookStmt->execute([$currentUserId]);
    $dbRow = $dbBookStmt->fetch();

    if ($dbRow) {
        $confirmedBooking = [
            'booking_ref'    => $dbRow['booking_ref'],
            'client_name'    => $dbRow['client_name'],
            'phone'          => $dbRow['phone'],
            'email'          => $dbRow['email'],
            'fitting_date'   => $dbRow['fitting_date'],
            'time_slot'      => $dbRow['time_slot'],
            'venue'          => $dbRow['venue_choice'],
            'lighting'       => $dbRow['lighting_choice'],
            'items'          => $dbRow['selected_items'],
            'notes'          => $dbRow['notes'] ?? '',
            'is_member'      => $isMember,
            'total_saved'    => $totalSaved,
            'membership_fee' => (float)($dbRow['membership_fee'] ?? 0),
            'grand_total'    => $grandTotal > 0 ? $grandTotal : (float)($dbRow['membership_fee'] ?? 0)
        ];
        $_SESSION['confirmed_booking'] = $confirmedBooking;
        if (function_exists('saveCurrentUserSessionData')) {
            saveCurrentUserSessionData();
        }
    }
}

// Handle Final Appointment Confirmation Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_appointment']) && !$confirmedBooking) {
    $bookingRef  = 'AUR-' . strtoupper(substr(md5(uniqid()), 0, 6));
    $clientName  = trim($_POST['client_name']);
    $phone       = trim($_POST['phone']);
    $email       = trim($_POST['email']);
    $fittingDate = $_POST['fitting_date'];
    $timeSlot    = $_POST['time_slot'];
    $notes       = trim($_POST['notes'] ?? '');

    $venue    = $_SESSION['venue_time']['venue'];
    $lighting = $_SESSION['venue_time']['lighting'];

    $itemSummaries = [];
    foreach ($calculatedBag as $item) {
        $discLabel = !empty($item['applied_discount']) ? ' [-' . $item['applied_discount'] . '% Member]' : '';
        $itemSummaries[] = $item['title'] . ' (' . $item['size'] . ')' . $discLabel;
    }
    $itemsText = !empty($itemSummaries) ? implode(', ', $itemSummaries) : 'General Atelier Consultation';

    $stmt = $pdo->prepare("
        INSERT INTO appointments
        (user_id, booking_ref, client_name, phone, email, fitting_date, time_slot, venue_choice, lighting_choice, selected_items, notes, membership_fee, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->execute([
        $currentUserId > 0 ? $currentUserId : null,
        $bookingRef,
        $clientName,
        $phone,
        $email,
        $fittingDate,
        $timeSlot,
        $venue,
        $lighting,
        $itemsText,
        $notes,
        $membershipFee
    ]);

    // Customer Order/Booking တင်လိုက်သည့် Item များ၏ Stock ကို 1 ခုစီ လျော့ချရန်
    if (!empty($_SESSION['bag'])) {
        $decById    = $pdo->prepare("UPDATE products SET stock = GREATEST(stock - 1, 0) WHERE id = ?");
        $decByTitle = $pdo->prepare("UPDATE products SET stock = GREATEST(stock - 1, 0) WHERE title = ? LIMIT 1");
        foreach ($_SESSION['bag'] as $item) {
            if (!empty($item['id'])) {
                $decById->execute([(int)$item['id']]);
            } elseif (!empty($item['title'])) {
                $decByTitle->execute([$item['title']]);
            }
        }
    }

    $_SESSION['confirmed_booking'] = [
        'booking_ref'    => $bookingRef,
        'client_name'    => $clientName,
        'phone'          => $phone,
        'email'          => $email,
        'fitting_date'   => $fittingDate,
        'time_slot'      => $timeSlot,
        'venue'          => $venue,
        'lighting'       => $lighting,
        'items'          => $itemsText,
        'notes'          => $notes,
        'is_member'      => $isMember,
        'total_saved'    => $totalSaved,
        'membership_fee' => $membershipFee,
        'grand_total'    => $grandTotal
    ];

    unset($_SESSION['membership_fee_due'], $_SESSION['hide_db_booking_until_submit']);
    if (function_exists('saveCurrentUserSessionData')) {
        saveCurrentUserSessionData();
    }
    $confirmedBooking = $_SESSION['confirmed_booking'];
}

$latestStatus = 'not_found';
if (!empty($confirmedBooking['booking_ref'])) {
    $stStmt = $pdo->prepare("SELECT status FROM appointments WHERE booking_ref = ? LIMIT 1");
    $stStmt->execute([$confirmedBooking['booking_ref']]);
    $rowStatus = $stStmt->fetchColumn();
    if ($rowStatus !== false) {
        $latestStatus = strtolower(trim($rowStatus));
    }
}
?>

<main class="container">
    <div class="section-head">
        <p class="eyebrow">Private Salon Reservation</p>
        <h1 class="page-title">Book Fitting</h1>
    </div>

    <div class="two-col">
        <!-- Left Column: Selected Dossier -->
        <div class="panel">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                <h3 style="margin:0;">Selected Fitting Dossier</h3>
                <?php if ($isMember): ?>
                    <span class="member-badge">★ Member Active</span>
                <?php endif; ?>
            </div>

            <div style="background:var(--sand); padding:0.95rem 1.1rem; border-radius:12px; margin-bottom:1rem;">
                <span class="eyebrow" style="font-size:0.65rem; display:block;">Venue &amp; Time</span>
                <strong><?= htmlspecialchars($_SESSION['venue_time']['venue']) ?> • <?= htmlspecialchars($_SESSION['venue_time']['lighting']) ?></strong>
            </div>

            <?php if ($isMember && $hasFullBundle): ?>
                <div style="background:#ECFDF5; border:1px solid #A7F3D0; color:#065F46; padding:0.7rem 0.95rem; border-radius:10px; font-size:0.82rem; margin-bottom:1rem;">
                    <strong>★ Full Bundle Unlocked:</strong> You now get <strong>50% OFF</strong> Makeup &amp; Accessories with outfits, Makeup &amp; Accessories, and a venue included.
                </div>
            <?php elseif ($isMember): ?>
                <div style="background:#FAF5EA; border:1px solid #E5DEC9; color:#6B5326; padding:0.7rem 0.95rem; border-radius:10px; font-size:0.82rem; margin-bottom:1rem;">
                    <strong>★ Member Privilege:</strong> You get <strong>20% OFF</strong> per outfit. Bundle outfits, Makeup &amp; Accessories, and a venue to unlock <strong>50% OFF</strong> Makeup &amp; Accessories.
                </div>
            <?php endif; ?>

            <?php if (empty($calculatedBag)): ?>
                <p style="color:var(--muted); font-size:0.9rem;">No gowns, suits, or beauty packages selected yet.</p>
            <?php else: ?>
                <?php foreach ($calculatedBag as $idx => $item): ?>
                <?php $remParam = !empty($item['id']) ? $item['id'] : $idx; ?>
                <div class="summary-item" style="justify-content: space-between; align-items: center; gap: 0.75rem;">
                    <div style="display: flex; align-items: center; gap: 0.85rem;">
                        <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="">
                        <div>
                            <span class="eyebrow" style="font-size:0.62rem;"><?= strtoupper($item['category']) ?></span>
                            <div style="font-family:Georgia, serif; font-size:1.05rem;"><?= htmlspecialchars($item['title']) ?></div>
                            <div style="font-size:0.82rem; color:var(--muted);">
                                Size: <strong><?= htmlspecialchars($item['size']) ?></strong> •
                                <?php if (!empty($item['applied_discount'])): ?>
                                    <span style="text-decoration:line-through; opacity:0.7;">$<?= number_format((float)$item['price'], 2) ?></span>
                                    <strong style="color:#166534;">$<?= number_format((float)$item['final_price'], 2) ?></strong>
                                    <span style="background:#DCFCE7; color:#166534; font-size:0.7rem; font-weight:700; padding:0.1rem 0.45rem; border-radius:999px; margin-left:4px;">
                                        -<?= (int)$item['applied_discount'] ?>%
                                    </span>
                                <?php else: ?>
                                    $<?= number_format((float)$item['price'], 2) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php if (!$confirmedBooking): ?>
                        <a href="book_fitting.php?remove_item=<?= urlencode((string)$remParam) ?>" style="color:#9E3A3A; font-size:0.78rem; font-weight:600; text-decoration:none; white-space:nowrap;">Remove</a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>

                <!-- Pricing Breakdown Summary -->
                <div style="margin-top:1.25rem; padding-top:1rem; border-top:1px solid var(--border); font-size:0.88rem;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:0.45rem; color:var(--muted);">
                        <span>Items Subtotal:</span>
                        <span>$<?= number_format($originalTotal, 2) ?></span>
                    </div>

                    <?php if ($isMember && $totalSaved > 0): ?>
                    <div style="display:flex; justify-content:space-between; margin-bottom:0.45rem; color:#166534; font-weight:600;">
                        <span>Member Discount Saved:</span>
                        <span>-$<?= number_format($totalSaved, 2) ?></span>
                    </div>
                    <?php endif; ?>

                    <?php
                    $displayMemFee = $confirmedBooking
                        ? (float)($confirmedBooking['membership_fee'] ?? 0)
                        : $membershipFee;
                    $displayGrandTotal = $confirmedBooking
                        ? (float)($confirmedBooking['grand_total'] ?? $grandTotal)
                        : $grandTotal;
                    ?>

                    <?php if ($displayMemFee > 0): ?>
                    <div style="display:flex; justify-content:space-between; margin-bottom:0.45rem; color:#9C7834; font-weight:600;">
                        <span>Membership Registration Fee:</span>
                        <span>+<?= number_format($displayMemFee, 0) ?></span>
                    </div>
                    <?php endif; ?>

                    <div style="display:flex; justify-content:space-between; margin-top:0.75rem; padding-top:0.75rem; border-top:1px dashed var(--border); font-size:1.05rem; font-weight:700; color:var(--ink);">
                        <span>Estimated Total:</span>
                        <span><?= number_format($displayGrandTotal, 2) ?></span>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right Column: Booking Form OR Locked Confirmation Pass -->
        <div class="panel">
            <?php if ($confirmedBooking): ?>
                <div class="pass-card">
                    <p class="eyebrow">
                        <?= $latestStatus === 'confirmed' ? 'Confirmed Private Fitting Pass' : ($latestStatus === 'cancelled' ? 'Cancelled Fitting Request' : 'Pending Private Fitting Pass') ?>
                    </p>
                    <h2 style="margin-bottom:1rem;">Ref: <?= htmlspecialchars($confirmedBooking['booking_ref']) ?></h2>

                    <div class="pass-row">
                        <span style="color:var(--muted);">Bride / Couple:</span>
                        <strong><?= htmlspecialchars($confirmedBooking['client_name']) ?></strong>
                    </div>
                    <div class="pass-row">
                        <span style="color:var(--muted);">Contact:</span>
                        <strong><?= htmlspecialchars($confirmedBooking['phone']) ?> • <?= htmlspecialchars($confirmedBooking['email']) ?></strong>
                    </div>
                    <div class="pass-row">
                        <span style="color:var(--muted);">Fitting Date &amp; Slot:</span>
                        <strong style="color:var(--gold);"><?= htmlspecialchars($confirmedBooking['fitting_date']) ?> • <?= htmlspecialchars($confirmedBooking['time_slot']) ?></strong>
                    </div>
                    <div class="pass-row">
                        <span style="color:var(--muted);">Venue &amp; Lighting:</span>
                        <strong><?= htmlspecialchars($confirmedBooking['venue']) ?> • <?= htmlspecialchars($confirmedBooking['lighting']) ?></strong>
                    </div>
                    <div class="pass-row">
                        <span style="color:var(--muted);">Curated Wardrobe &amp; Beauty:</span>
                        <strong style="text-align:right; max-width:60%;"><?= htmlspecialchars($confirmedBooking['items']) ?></strong>
                    </div>
                    <?php if (!empty($confirmedBooking['membership_fee'])): ?>
                    <div class="pass-row">
                        <span style="color:var(--muted);">Membership Fee:</span>
                        <strong style="color:#9C7834;"><?= number_format((float)$confirmedBooking['membership_fee'], 0) ?> (★ Member)</strong>
                    </div>
                    <?php endif; ?>
                    <div class="pass-row">
                        <span style="color:var(--muted);">Estimated Total:</span>
                        <strong><?= number_format((float)($confirmedBooking['grand_total'] ?? 0), 2) ?></strong>
                    </div>
                    <?php if (!empty($confirmedBooking['notes'])): ?>
                    <div class="pass-row" style="border-bottom:none;">
                        <span style="color:var(--muted);">Notes:</span>
                        <strong><?= htmlspecialchars($confirmedBooking['notes']) ?></strong>
                    </div>
                    <?php endif; ?>

                    <!-- Status Action Button inside Pass Card -->
                    <div style="margin-top: 1.5rem; padding-top: 1.2rem; border-top: 1px dashed var(--border); text-align: center;">
                        <?php if ($latestStatus === 'confirmed'): ?>
                            <button type="button" disabled style="width: 100%; background: #16A34A; color: #FFFFFF; border: none; padding: 0.9rem 1.2rem; border-radius: 999px; font-size: 0.9rem; font-weight: 600; cursor: default;">
                                ✓ Confirmed
                            </button>
                            <a href="book_fitting.php?add_more=1" class="btn-dark" style="display: block; width: 100%; margin-top: 0.75rem; padding: 0.85rem 1.2rem; border-radius: 999px; text-decoration: none; font-size: 0.88rem; font-weight: 600;">
                                + Add to Bag
                            </a>
                        <?php elseif ($latestStatus === 'cancelled' || $latestStatus === 'not_found'): ?>
                            <a href="book_fitting.php?new_booking=1" style="display: block; width: 100%; background: #991B1B; color: #FFFFFF; border: none; padding: 0.9rem 1.2rem; border-radius: 999px; font-size: 0.9rem; font-weight: 600; text-decoration: none;">
                                Please Book Again
                            </a>
                        <?php else: ?>
                            <button type="button" onclick="location.reload();" style="width: 100%; background: #DC2626; color: #FFFFFF; border: none; padding: 0.9rem 1.2rem; border-radius: 999px; font-size: 0.9rem; font-weight: 600; cursor: pointer;">
                                Pending Confirmation
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <h3 style="margin-bottom:1.2rem;">Schedule Your Private Fitting</h3>
                <form method="POST" action="book_fitting.php">
                    <input type="hidden" name="confirm_appointment" value="1">
                    <div class="form-group">
                        <label>Bride / Couple Full Name</label>
                        <input type="text" name="client_name" class="form-control" required placeholder="e.g., Sophia Laurent">
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" class="form-control" required placeholder="+95 9 ...">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" required placeholder="bride@example.com">
                    </div>
                    <div class="form-group">
                        <label>Preferred Fitting Date</label>
                        <input type="date" name="fitting_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Private Suite Time Slot</label>
                        <select name="time_slot" class="form-control">
                            <option>10:30 AM — Morning Bridal Suite</option>
                            <option>02:00 PM — Afternoon Champagne Session</option>
                            <option>05:30 PM — Evening Candlelight Viewing</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Styling Notes</label>
                        <textarea name="notes" rows="3" class="form-control" placeholder="Any custom measurements or requests..."></textarea>
                    </div>
                    <button type="submit" class="btn-dark" style="width:100%; padding:0.85rem;">Confirm Private Fitting</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
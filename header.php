<?php
require_once 'db.php';

// Customer / User Logout Handle
if (isset($_GET['user_logout'])) {
    unset(
        $_SESSION['user_logged_in'],
        $_SESSION['user_id'],
        $_SESSION['user_name'],
        $_SESSION['username'],
        $_SESSION['user_role'],
        $_SESSION['is_member'],
        $_SESSION['membership_fee_due'],
        $_SESSION['membership_declined'],
        $_SESSION['pending_membership_item'],
        $_SESSION['admin_logged_in'],
        $_SESSION['pending_bag_item'],
        $_SESSION['confirmed_booking']
    );
    $_SESSION['bag'] = [];
    session_write_close();
    header("Location: index.php");
    exit;
}

$currentPage = basename($_SERVER['PHP_SELF']);
$isAdminView = function_exists('isCurrentUserAdmin') ? isCurrentUserAdmin() : false;
if ($isAdminView) {
    $_SESSION['bag'] = [];
}

$isMemberView   = function_exists('isCurrentUserMember') ? isCurrentUserMember() : false;
$bagCount       = $isAdminView ? 0 : (isset($_SESSION['bag']) && is_array($_SESSION['bag']) ? count($_SESSION['bag']) : 0);
$isLoggedIn     = !empty($_SESSION['user_logged_in']);
$loggedUserName = $_SESSION['user_name'] ?? ($_SESSION['username'] ?? '');

$pendingItem = $_SESSION['pending_bag_item'] ?? [
    'product_id'    => (int)($_POST['pending_product_id'] ?? 0),
    'selected_size' => trim($_POST['pending_selected_size'] ?? 'Standard'),
    'redirect_to'   => $currentPage
];

$pendingMemItem = $_SESSION['pending_membership_item'] ?? [
    'product_id'    => 0,
    'selected_size' => 'Standard',
    'redirect_to'   => $currentPage
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aurelia Bridal Couture</title>
    <link rel="stylesheet" href="style.css?v=5">
    <style>
        .auth-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(18, 15, 12, 0.62);
            backdrop-filter: blur(3px);
            display: none;
            justify-content: center;
            align-items: center;
            padding: 1rem;
            z-index: 9999;
        }
        .auth-backdrop.show {
            display: flex;
        }
        .auth-modal-card {
            position: relative;
            background: #FAF8F5;
            border: 1px solid var(--border, #E5DEC9);
            border-radius: 20px;
            padding: 2rem 1.8rem;
            width: 100%;
            max-width: 430px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
            animation: modalFadeIn 0.18s ease-out;
        }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(8px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .auth-close-btn {
            position: absolute;
            top: 14px;
            right: 16px;
            background: transparent;
            border: none;
            font-size: 1.35rem;
            color: var(--muted, #6E655F);
            cursor: pointer;
            line-height: 1;
        }
        .auth-close-btn:hover {
            color: var(--ink, #1A1817);
        }
        .modal-tabs { display: flex; gap: 0.5rem; margin-bottom: 1.3rem; }
        .modal-tab-btn {
            flex: 1;
            padding: 0.62rem;
            border-radius: 999px;
            border: 1px solid var(--border, #E5DEC9);
            background: #FFF;
            font-weight: 600;
            font-size: 0.84rem;
            cursor: pointer;
            color: var(--ink, #1A1817);
        }
        .modal-tab-btn.active {
            background: var(--ink, #1A1817);
            color: #FFF;
            border-color: var(--ink, #1A1817);
        }
        .modal-err {
            background: #FEF2F2;
            color: #991B1B;
            border: 1px solid #FECACA;
            padding: 0.6rem 0.8rem;
            border-radius: 8px;
            font-size: 0.82rem;
            margin-bottom: 1rem;
        }
        .member-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            background: linear-gradient(135deg, #C5A059, #9C7834);
            color: #FFFFFF;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.22rem 0.6rem;
            border-radius: 999px;
            letter-spacing: 0.03em;
        }
        .member-perk-list {
            background: #F4EFE6;
            border: 1px solid #E5DEC9;
            border-radius: 12px;
            padding: 0.9rem 1rem;
            margin: 1rem 0 1.25rem;
            font-size: 0.85rem;
            line-height: 1.65;
            color: var(--ink, #1A1817);
        }
        .member-btn-row {
            display: flex;
            gap: 0.65rem;
        }
        .member-btn-no {
            flex: 1;
            padding: 0.78rem 1rem;
            border-radius: 999px;
            border: 1px solid var(--border, #D6CCB6);
            background: #FFFFFF;
            color: var(--ink, #1A1817);
            font-weight: 600;
            cursor: pointer;
        }
        .member-btn-yes {
            flex: 1.2;
            padding: 0.78rem 1rem;
            border-radius: 999px;
            border: none;
            background: var(--ink, #1A1817);
            color: #FFFFFF;
            font-weight: 600;
            cursor: pointer;
        }
        body.admin-view-only form[action*="add_to_bag"] button[type="submit"],
        body.admin-view-only input[name="action"][value="add_to_bag"] ~ button[type="submit"],
        body.admin-view-only .admin-bag-disabled {
            opacity: 0.38 !important;
            cursor: not-allowed !important;
            pointer-events: none !important;
            filter: grayscale(65%);
        }
    </style>
</head>
<body class="<?= $isAdminView ? 'admin-view-only' : '' ?>">

<?php if (isset($_GET['added']) && !$isAdminView): ?>
    <div class="toast-banner">Added to your Private Fitting Bag. <a href="book_fitting.php" style="color:#C5A059;margin-left:8px;">View Booking Dossier →</a></div>
<?php endif; ?>

<header class="site-header">
    <div class="header-inner">
        <a href="index.php" class="brand">
            <span class="brand-circle">A</span>
            <span>
                <span class="brand-title">AURELIA</span>
                <span class="brand-sub">Bridal Couture</span>
            </span>
        </a>

        <nav class="nav-links">
            <a href="index.php" class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a>
            <a href="bridal_gowns.php" class="nav-link <?= $currentPage === 'bridal_gowns.php' ? 'active' : '' ?>">Bridal Gowns</a>
            <a href="groom_suits.php" class="nav-link <?= $currentPage === 'groom_suits.php' ? 'active' : '' ?>">Groom</a>
            <a href="venue_time.php" class="nav-link <?= $currentPage === 'venue_time.php' ? 'active' : '' ?>">Venue &amp; Time</a>
            <a href="makeup_acc.php" class="nav-link <?= $currentPage === 'makeup_acc.php' ? 'active' : '' ?>">Makeup &amp; Accessories</a>
            <a href="book_fitting.php" class="nav-link <?= $currentPage === 'book_fitting.php' ? 'active' : '' ?>">Book Fitting</a>
        </nav>

        <div class="header-actions" style="display:flex; align-items:center; gap:0.65rem;">
            <?php if ($isLoggedIn): ?>
                <?php if ($isAdminView): ?>
                    <a href="admin.php" style="font-size:0.75rem; color:#C5A059; text-decoration:none; font-weight:600;">Dashboard</a>
                <?php else: ?>
                    <?php if ($isMemberView): ?>
                        <span class="member-badge">★ Member</span>
                    <?php endif; ?>
                    <a href="index.php?user_logout=1" style="font-size:0.75rem; color:#9E3A3A; text-decoration:none; font-weight:600;">Logout</a>
                <?php endif; ?>
                <span style="font-size:0.78rem; color:var(--muted);"><?= htmlspecialchars($loggedUserName) ?></span>
            <?php endif; ?>

            <?php if (!$isAdminView): ?>
                <a href="book_fitting.php" class="bag-pill">
                    Bag <span class="bag-count"><?= $bagCount ?></span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- MEMBERSHIP OFFER MODAL (SHOWN ON ADD TO BAG FOR NON-MEMBER CUSTOMERS) -->
<div id="memberModal" class="auth-backdrop <?= !empty($memberModalOpen) ? 'show' : '' ?>" onclick="if (event.target === this) closeMemberModal();">
    <div class="auth-modal-card">
        <button type="button" class="auth-close-btn" onclick="closeMemberModal();" title="Close">&times;</button>

        <p class="eyebrow" style="text-align:center;">Aurelia Privilege</p>
        <h2 style="text-align:center; font-size:1.5rem; margin-bottom:0.4rem;">Become a Member?</h2>
        <p style="text-align:center; font-size:0.86rem; color:var(--muted); margin:0;">
            Membership Fee — <strong>15,000 MMK</strong>
        </p>

        <div class="member-perk-list">
            <div>• Enjoy a <strong>20% discount</strong> on every outfit</div>
            <div>• Get a <strong>50% discount</strong> on Makeup &amp; Accessories when bundling outfits, Makeup &amp; Accessories, and a venue</div>
            <div>• You can still continue shopping as a regular customer without joining</div>
        </div>

        <form method="POST" action="<?= htmlspecialchars($currentPage) ?>">
            <input type="hidden" name="pending_product_id" value="<?= (int)($pendingMemItem['product_id'] ?? 0) ?>">
            <input type="hidden" name="pending_selected_size" value="<?= htmlspecialchars($pendingMemItem['selected_size'] ?? 'Standard') ?>">
            <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($pendingMemItem['redirect_to'] ?? $currentPage) ?>">

            <div class="member-btn-row">
                <button type="submit" name="membership_choice" value="no" class="member-btn-no">No, Regular Customer</button>
                <button type="submit" name="membership_choice" value="yes" class="member-btn-yes">Yes, Join Membership</button>
            </div>
        </form>
    </div>
</div>

<!-- DIMMED PAGE OVERLAY MODAL FOR LOGIN / CREATE ACCOUNT -->
<div id="authModal" class="auth-backdrop <?= !empty($authModalOpen) ? 'show' : '' ?>" onclick="if (event.target === this) closeAuthModal();">
    <div class="auth-modal-card">
        <button type="button" class="auth-close-btn" onclick="closeAuthModal();" title="Close">&times;</button>

        <p class="eyebrow" style="text-align:center;">Fitting Bag &amp; Atelier</p>
        <h2 style="text-align:center; font-size:1.6rem; margin-bottom:1rem;">Member Access</h2>

        <?php if (!empty($authError)): ?>
            <div class="modal-err"><?= htmlspecialchars($authError) ?></div>
        <?php endif; ?>

        <div class="modal-tabs">
            <button type="button" class="modal-tab-btn <?= ($authModalTab ?? 'login') === 'login' ? 'active' : '' ?>" onclick="switchModalTab('login')">Log In</button>
            <button type="button" class="modal-tab-btn <?= ($authModalTab ?? 'login') === 'register' ? 'active' : '' ?>" onclick="switchModalTab('register')">Create Account</button>
        </div>

        <!-- LOGIN FORM -->
        <form method="POST" action="<?= htmlspecialchars($currentPage) ?>" id="modal-form-login" style="<?= ($authModalTab ?? 'login') === 'register' ? 'display:none;' : '' ?>" autocomplete="off">
            <input type="hidden" name="auth_mode" value="login">
            <input type="hidden" name="pending_product_id" value="<?= (int)($pendingItem['product_id'] ?? 0) ?>">
            <input type="hidden" name="pending_selected_size" value="<?= htmlspecialchars($pendingItem['selected_size'] ?? 'Standard') ?>">
            <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($pendingItem['redirect_to'] ?? $currentPage) ?>">

            <div class="form-group">
                <label>Username (English Only)</label>
                <input type="text" name="username" class="form-control" required placeholder="Enter English username"
                       oninput="this.value = this.value.replace(/[^A-Za-z0-9_()]/g, '');">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••">
            </div>

            <button type="submit" name="modal_do_login" class="btn-dark" style="width:100%; padding:0.8rem;">Log In</button>
        </form>

        <!-- REGISTER FORM -->
        <form method="POST" action="<?= htmlspecialchars($currentPage) ?>" id="modal-form-register" style="<?= ($authModalTab ?? 'login') !== 'register' ? 'display:none;' : '' ?>" autocomplete="off">
            <input type="hidden" name="auth_mode" value="register">
            <input type="hidden" name="pending_product_id" value="<?= (int)($pendingItem['product_id'] ?? 0) ?>">
            <input type="hidden" name="pending_selected_size" value="<?= htmlspecialchars($pendingItem['selected_size'] ?? 'Standard') ?>">
            <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($pendingItem['redirect_to'] ?? $currentPage) ?>">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" class="form-control" required placeholder="Your Name">
            </div>

            <div class="form-group">
                <label>Username (English Only)</label>
                <input type="text" name="username" class="form-control" required placeholder="Enter English username"
                       oninput="this.value = this.value.replace(/[^A-Za-z0-9_()]/g, '');">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="At least 4 characters">
            </div>

            <button type="submit" name="modal_do_register" class="btn-dark" style="width:100%; padding:0.8rem;">Create Account</button>
        </form>
    </div>
</div>

<script>
function closeAuthModal() {
    const el = document.getElementById('authModal');
    if (el) el.classList.remove('show');
}
function closeMemberModal() {
    const el = document.getElementById('memberModal');
    if (el) el.classList.remove('show');
}
function switchModalTab(mode) {
    const btns = document.querySelectorAll('.modal-tab-btn');
    if (btns.length >= 2) {
        btns[0].classList.toggle('active', mode === 'login');
        btns[1].classList.toggle('active', mode === 'register');
    }
    const fLogin = document.getElementById('modal-form-login');
    const fReg   = document.getElementById('modal-form-register');
    if (fLogin) fLogin.style.display = mode === 'login' ? 'block' : 'none';
    if (fReg)   fReg.style.display   = mode === 'register' ? 'block' : 'none';
}

<?php if ($isAdminView): ?>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form').forEach(function (form) {
        const hasBagInput = form.querySelector('input[name="action"][value="add_to_bag"]');
        if (hasBagInput) {
            const btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.classList.add('admin-bag-disabled');
                btn.textContent = 'VIEW ONLY (ADMIN)';
            }
        }
    });
});
<?php endif; ?>
</script>
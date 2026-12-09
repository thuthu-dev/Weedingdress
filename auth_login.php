<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

$returnTo = $_GET['return'] ?? $_POST['return_to'] ?? 'bridal_gowns.php';
$returnTo = basename($returnTo);
$allowedPages = ['index.php', 'bridal_gowns.php', 'groom_suits.php', 'makeup_acc.php', 'book_fitting.php'];
if (!in_array($returnTo, $allowedPages, true)) {
    $returnTo = 'bridal_gowns.php';
}

$tab = $_POST['auth_mode'] ?? ($_GET['tab'] ?? 'login');
$errorMsg = '';
$successMsg = '';

// Helper: Pending Bag Item ရှိရင် ထည့်ပေးရန်
function applyPendingBagItem(PDO $pdo): void {
    if (!empty($_SESSION['pending_bag_item'])) {
        $pending = $_SESSION['pending_bag_item'];
        $prodId = (int)($pending['product_id'] ?? 0);
        $size = trim($pending['selected_size'] ?? 'Standard');

        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$prodId]);
        $product = $stmt->fetch();

        if ($product && (int)($product['stock'] ?? 1) > 0) {
            $alreadySelected = false;
            foreach ($_SESSION['bag'] as $bagItem) {
                if ((int)($bagItem['id'] ?? 0) === $prodId) {
                    $alreadySelected = true;
                    break;
                }
            }
            if (!$alreadySelected) {
                $discount = isset($product['discount_percent']) ? (int)$product['discount_percent'] : 0;
                $origPrice = (float)$product['price'];
                $finalPrice = $discount > 0 ? $origPrice * (1 - ($discount / 100)) : $origPrice;

                $_SESSION['bag'][] = [
                    'id'        => $product['id'],
                    'category'  => $product['category'],
                    'title'     => $product['title'],
                    'size'      => $size,
                    'price'     => $finalPrice,
                    'image_url' => $product['image_url']
                ];
            }
        }
        unset($_SESSION['pending_bag_item']);
    }
}

// HANDLE REGISTER
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['do_register'])) {
    $tab = 'register';
    $fullName = trim($_POST['full_name'] ?? '');
    $engSuffix = trim($_POST['eng_suffix'] ?? '');
    $isAdminPrefix = isset($_POST['use_admin_prefix']) && $_POST['use_admin_prefix'] === '1';
    $password = $_POST['password'] ?? '';

    // English letters, numbers, underscore only
    $engSuffix = preg_replace('/[^A-Za-z0-9_]/', '', $engSuffix);

    if ($fullName === '' || $engSuffix === '' || strlen($password) < 4) {
        $errorMsg = 'အမည်၊ English Username နှင့် Password (အနည်းဆုံး 4 လုံး) ကို မှန်ကန်စွာ ဖြည့်ပါ။';
    } else {
        $username = $isAdminPrefix ? ('admin_' . $engSuffix) : $engSuffix;
        $role = $isAdminPrefix ? 'admin' : 'customer';

        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            $errorMsg = 'ဤ Username ရှိနှင့်ပြီးသား ဖြစ်နေပါသည်။';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (full_name, username, password_hash, role) VALUES (?, ?, ?, ?)");
            $ins->execute([$fullName, $username, $hash, $role]);

            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_name'] = $fullName;
            $_SESSION['username'] = $username;
            $_SESSION['user_role'] = $role;

            if ($role === 'admin') {
                $_SESSION['admin_logged_in'] = true;
                header("Location: admin.php");
                exit;
            } else {
                applyPendingBagItem($pdo);
                header("Location: " . $returnTo . "?added=1");
                exit;
            }
        }
    }
}

// HANDLE LOGIN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['do_login'])) {
    $tab = 'login';
    $engSuffix = trim($_POST['eng_suffix'] ?? '');
    $isAdminPrefix = isset($_POST['use_admin_prefix']) && $_POST['use_admin_prefix'] === '1';
    $password = $_POST['password'] ?? '';

    $engSuffix = preg_replace('/[^A-Za-z0-9_]/', '', $engSuffix);

    if ($engSuffix === '' || $password === '') {
        $errorMsg = 'Username နှင့် Password ကို ထည့်သွင်းပါ။';
    } else {
        $username = $isAdminPrefix ? ('admin_' . $engSuffix) : $engSuffix;

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];

            if ($user['role'] === 'admin' || str_starts_with($user['username'], 'admin_')) {
                $_SESSION['admin_logged_in'] = true;
                header("Location: admin.php");
                exit;
            } else {
                applyPendingBagItem($pdo);
                header("Location: " . $returnTo . "?added=1");
                exit;
            }
        } else {
            $errorMsg = 'Username သို့မဟုတ် Password မှားယွင်းနေပါသည်။';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Access - Aurelia Bridal Couture</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { display:flex; justify-content:center; align-items:center; min-height:100vh; padding:1rem; background:var(--bg); }
        .auth-box { background:#FFF; border:1px solid var(--border); border-radius:18px; padding:2rem 1.8rem; width:100%; max-width:420px; box-shadow:0 12px 35px rgba(0,0,0,0.05); }
        .tabs { display:flex; gap:0.5rem; margin-bottom:1.4rem; }
        .tab-btn { flex:1; padding:0.65rem; border-radius:999px; border:1px solid var(--border); background:#FAF8F5; font-weight:600; font-size:0.85rem; cursor:pointer; }
        .tab-btn.active { background:var(--ink, #1A1817); color:#FFF; border-color:var(--ink, #1A1817); }
        .prefix-wrap { display:flex; align-items:center; border:1px solid var(--border); border-radius:10px; background:#FFF; overflow:hidden; }
        .prefix-badge { background:#F3EFEA; padding:0.7rem 0.75rem; font-weight:700; font-size:0.9rem; color:var(--ink, #1A1817); border-right:1px solid var(--border); user-select:none; }
        .prefix-input { border:none !important; outline:none !important; flex:1; padding:0.7rem 0.8rem; font-size:0.92rem; background:transparent; }
        .err-msg { background:#FEF2F2; color:#991B1B; border:1px solid #FECACA; padding:0.65rem 0.85rem; border-radius:8px; font-size:0.84rem; margin-bottom:1rem; }
    </style>
</head>
<body>
<div class="auth-box">
    <p class="eyebrow" style="text-align:center;">Fitting Bag & Atelier</p>
    <h2 style="text-align:center; font-size:1.65rem; margin-bottom:1.1rem;">Member Access</h2>

    <?php if ($errorMsg): ?>
        <div class="err-msg"><?= htmlspecialchars($errorMsg) ?></div>
    <?php endif; ?>

    <div class="tabs">
        <button type="button" class="tab-btn <?= $tab === 'login' ? 'active' : '' ?>" onclick="switchTab('login')">Log In</button>
        <button type="button" class="tab-btn <?= $tab === 'register' ? 'active' : '' ?>" onclick="switchTab('register')">Create Account</button>
    </div>

    <!-- LOGIN FORM -->
    <form method="POST" action="auth_login.php" id="form-login" style="<?= $tab === 'register' ? 'display:none;' : '' ?>" autocomplete="off">
        <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo) ?>">
        <input type="hidden" name="auth_mode" value="login">

        <div class="form-group" style="margin-bottom:0.75rem;">
            <label style="display:flex; align-items:center; gap:0.45rem; font-size:0.82rem; cursor:pointer;">
                <input type="checkbox" name="use_admin_prefix" value="1" id="login_admin_chk" onchange="togglePrefix('login')">
                <span>Admin Login (<code>admin_(eng_name)</code>)</span>
            </label>
        </div>

        <div class="form-group">
            <label>Username (English Only)</label>
            <div class="prefix-wrap">
                <span class="prefix-badge" id="login_prefix" style="display:none;">admin_(</span>
                <input type="text" name="eng_suffix" class="prefix-input" required placeholder="your_eng_name"
                       oninput="this.value = this.value.replace(/[^A-Za-z0-9_]/g, '');">
                <span class="prefix-badge" id="login_suffix_paren" style="display:none; border-right:none; border-left:1px solid var(--border);">)</span>
            </div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required placeholder="••••••">
        </div>

        <button type="submit" name="do_login" class="btn-dark" style="width:100%; padding:0.82rem;">Log In</button>
    </form>

    <!-- REGISTER FORM -->
    <form method="POST" action="auth_login.php" id="form-register" style="<?= $tab !== 'register' ? 'display:none;' : '' ?>" autocomplete="off">
        <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo) ?>">
        <input type="hidden" name="auth_mode" value="register">

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" class="form-control" required placeholder="Your Name">
        </div>

        <div class="form-group" style="margin-bottom:0.75rem;">
            <label style="display:flex; align-items:center; gap:0.45rem; font-size:0.82rem; cursor:pointer;">
                <input type="checkbox" name="use_admin_prefix" value="1" id="reg_admin_chk" onchange="togglePrefix('reg')">
                <span>Register as Admin (<code>admin_(eng_name)</code>)</span>
            </label>
        </div>

        <div class="form-group">
            <label>Username (English Only)</label>
            <div class="prefix-wrap">
                <span class="prefix-badge" id="reg_prefix" style="display:none;">admin_(</span>
                <input type="text" name="eng_suffix" class="prefix-input" required placeholder="your_eng_name"
                       oninput="this.value = this.value.replace(/[^A-Za-z0-9_]/g, '');">
                <span class="prefix-badge" id="reg_suffix_paren" style="display:none; border-right:none; border-left:1px solid var(--border);">)</span>
            </div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required placeholder="At least 4 characters">
        </div>

        <button type="submit" name="do_register" class="btn-dark" style="width:100%; padding:0.82rem;">Create Account</button>
    </form>

    <div style="text-align:center; margin-top:1.1rem;">
        <a href="<?= htmlspecialchars($returnTo) ?>" style="font-size:0.8rem; color:var(--muted); text-decoration:none;">← Back to Page</a>
    </div>
</div>

<script>
function switchTab(mode) {
    const btns = document.querySelectorAll('.tab-btn');
    btns[0].classList.toggle('active', mode === 'login');
    btns[1].classList.toggle('active', mode === 'register');
    document.getElementById('form-login').style.display = mode === 'login' ? 'block' : 'none';
    document.getElementById('form-register').style.display = mode === 'register' ? 'block' : 'none';
}
function togglePrefix(type) {
    const checked = document.getElementById(type + '_admin_chk').checked;
    document.getElementById(type + '_prefix').style.display = checked ? 'inline-block' : 'none';
    document.getElementById(type + '_suffix_paren').style.display = checked ? 'inline-block' : 'none';
}
</script>
</body>
</html>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$dbname = 'weeding dress';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}

if (!isset($_SESSION['user_bags']) || !is_array($_SESSION['user_bags'])) {
    $_SESSION['user_bags'] = [];
}
if (!isset($_SESSION['user_bookings']) || !is_array($_SESSION['user_bookings'])) {
    $_SESSION['user_bookings'] = [];
}

function saveCurrentUserSessionData(): void {
    if (!empty($_SESSION['user_logged_in']) && !empty($_SESSION['user_id'])) {
        $uid = (int)$_SESSION['user_id'];
        $_SESSION['user_bags'][$uid] = isset($_SESSION['bag']) && is_array($_SESSION['bag'])
            ? $_SESSION['bag']
            : [];

        if (!empty($_SESSION['confirmed_booking'])) {
            $_SESSION['user_bookings'][$uid] = $_SESSION['confirmed_booking'];
        } else {
            unset($_SESSION['user_bookings'][$uid]);
        }
    }
}

function loadUserSessionData(int $userId): void {
    if ($userId > 0) {
        $_SESSION['bag'] = isset($_SESSION['user_bags'][$userId]) && is_array($_SESSION['user_bags'][$userId])
            ? $_SESSION['user_bags'][$userId]
            : [];

        if (!empty($_SESSION['user_bookings'][$userId]) && is_array($_SESSION['user_bookings'][$userId])) {
            $_SESSION['confirmed_booking'] = $_SESSION['user_bookings'][$userId];
        } else {
            unset($_SESSION['confirmed_booking']);
        }
    } else {
        $_SESSION['bag'] = [];
        unset($_SESSION['confirmed_booking']);
    }
}

if (empty($_SESSION['user_logged_in'])) {
    $_SESSION['bag'] = [];
    unset($_SESSION['confirmed_booking']);
} elseif (!isset($_SESSION['bag']) || !is_array($_SESSION['bag'])) {
    $_SESSION['bag'] = [];
}

if (!isset($_SESSION['venue_time']) || !is_array($_SESSION['venue_time'])) {
    $_SESSION['venue_time'] = [
        'venue'    => 'Beach & Coastal',
        'lighting' => 'Daytime / Sunset'
    ];
}

function isCurrentUserAdmin(): bool {
    if (!empty($_SESSION['admin_logged_in'])) {
        return true;
    }
    $role  = strtolower(trim($_SESSION['user_role'] ?? ''));
    $uname = strtolower(trim($_SESSION['username'] ?? ''));
    return ($role === 'admin' || str_starts_with($uname, 'admin_'));
}

function isCurrentUserMember(): bool {
    if (isCurrentUserAdmin()) {
        return false;
    }
    return !empty($_SESSION['is_member']);
}

function syncUserMemberStatus(PDO $pdo, int $userId): bool {
    if ($userId <= 0) {
        $_SESSION['is_member'] = 0;
        return false;
    }
    $stmt = $pdo->prepare("SELECT is_member FROM users WHERE id = ? LIMIT 1");
    $stmt->execute([$userId]);
    $row = $stmt->fetch();
    $isMem = !empty($row['is_member']) ? 1 : 0;
    $_SESSION['is_member'] = $isMem;
    return $isMem === 1;
}

function addProductToBagSession(PDO $pdo, int $prodId, string $size): void {
    if (isCurrentUserAdmin() || empty($_SESSION['user_logged_in'])) {
        return;
    }

    if (!isset($_SESSION['bag']) || !is_array($_SESSION['bag'])) {
        $_SESSION['bag'] = [];
    }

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
            $discount   = isset($product['discount_percent']) ? (int)$product['discount_percent'] : 0;
            $origPrice  = (float)$product['price'];
            $finalPrice = $discount > 0 ? $origPrice * (1 - ($discount / 100)) : $origPrice;

            $_SESSION['bag'][] = [
                'id'         => $product['id'],
                'category'   => $product['category'],
                'title'      => $product['title'],
                'size'       => $size,
                'orig_price' => $origPrice,
                'price'      => $finalPrice,
                'image_url'  => $product['image_url']
            ];
            saveCurrentUserSessionData();
        }
    }
}

function normalizeEngUsername(string $raw): string {
    $clean = preg_replace('/[^A-Za-z0-9_()]/', '', trim($raw));
    if (preg_match('/^admin_\(([A-Za-z0-9_]+)\)$/i', $clean, $m)) {
        return 'admin_' . $m[1];
    }
    return $clean;
}

$authModalOpen   = false;
$authModalTab    = $_POST['auth_mode'] ?? 'login';
$authError       = '';
$memberModalOpen = false;

// HANDLE MEMBERSHIP OFFER CHOICE (YES / NO)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['membership_choice'])) {
    $choice   = $_POST['membership_choice'];
    $pendItem = $_SESSION['pending_membership_item'] ?? [
        'product_id'    => (int)($_POST['pending_product_id'] ?? 0),
        'selected_size' => trim($_POST['pending_selected_size'] ?? 'Standard'),
        'redirect_to'   => basename($_POST['redirect_to'] ?? basename($_SERVER['PHP_SELF']))
    ];
    $redirect = basename($pendItem['redirect_to'] ?? basename($_SERVER['PHP_SELF']));

    if (!empty($_SESSION['user_logged_in']) && !isCurrentUserAdmin()) {
        $userId = (int)($_SESSION['user_id'] ?? 0);

        if ($choice === 'yes') {
            $upd = $pdo->prepare("UPDATE users SET is_member = 1 WHERE id = ?");
            $upd->execute([$userId]);
            $_SESSION['is_member'] = 1;
            $_SESSION['membership_fee_due'] = 15000;
        } else {
            $_SESSION['is_member'] = 0;
            $_SESSION['membership_declined'] = true;
        }

        if ((int)($pendItem['product_id'] ?? 0) > 0) {
            addProductToBagSession($pdo, (int)$pendItem['product_id'], (string)($pendItem['selected_size'] ?? 'Standard'));
        }
    }

    unset($_SESSION['pending_membership_item']);
    header("Location: " . $redirect . "?added=1");
    exit;
}

// HANDLE MODAL REGISTER
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modal_do_register'])) {
    $authModalTab = 'register';
    $fullName     = trim($_POST['full_name'] ?? '');
    $username     = normalizeEngUsername($_POST['username'] ?? '');
    $password     = $_POST['password'] ?? '';
    $pendId       = (int)($_POST['pending_product_id'] ?? 0);
    $pendSize     = trim($_POST['pending_selected_size'] ?? 'Standard');
    $redirect     = basename($_POST['redirect_to'] ?? basename($_SERVER['PHP_SELF']));

    $isAdminAccount = str_starts_with(strtolower($username), 'admin_');

    if ($fullName === '' || $username === '' || strlen($password) < 4) {
        $authError     = 'Please enter your name, English username, and password (at least 4 characters).';
        $authModalOpen = true;
    } elseif ($isAdminAccount && !preg_match('/^admin_[A-Za-z0-9_]+$/', $username)) {
        $authError     = 'Please enter an English name after admin_ (e.g., admin_(name) or admin_name).';
        $authModalOpen = true;
    } else {
        $role = $isAdminAccount ? 'admin' : 'customer';

        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            $authError     = 'This username is already taken.';
            $authModalOpen = true;
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins  = $pdo->prepare("INSERT INTO users (full_name, username, password_hash, role, is_member) VALUES (?, ?, ?, ?, 0)");
            $ins->execute([$fullName, $username, $hash, $role]);

            $newUserId = (int)$pdo->lastInsertId();
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_id']        = $newUserId;
            $_SESSION['user_name']      = $fullName;
            $_SESSION['username']       = $username;
            $_SESSION['user_role']      = $role;
            $_SESSION['is_member']      = 0;
            loadUserSessionData($newUserId);

            if ($role === 'admin') {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['bag'] = [];
                unset($_SESSION['confirmed_booking'], $_SESSION['pending_bag_item'], $_SESSION['pending_membership_item']);
                header("Location: admin.php");
                exit;
            } else {
                if ($pendId > 0) {
                    $_SESSION['pending_membership_item'] = [
                        'product_id'    => $pendId,
                        'selected_size' => $pendSize,
                        'redirect_to'   => $redirect
                    ];
                    $memberModalOpen = true;
                } else {
                    unset($_SESSION['pending_bag_item']);
                    header("Location: " . $redirect);
                    exit;
                }
            }
        }
    }
}

// HANDLE MODAL LOGIN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modal_do_login'])) {
    $authModalTab = 'login';
    $username     = normalizeEngUsername($_POST['username'] ?? '');
    $password     = $_POST['password'] ?? '';
    $pendId       = (int)($_POST['pending_product_id'] ?? 0);
    $pendSize     = trim($_POST['pending_selected_size'] ?? 'Standard');
    $redirect     = basename($_POST['redirect_to'] ?? basename($_SERVER['PHP_SELF']));

    if ($username === '' || $password === '') {
        $authError     = 'Please enter your username and password.';
        $authModalOpen = true;
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $uid = (int)$user['id'];
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_id']        = $uid;
            $_SESSION['user_name']      = $user['full_name'];
            $_SESSION['username']       = $user['username'];
            $_SESSION['user_role']      = $user['role'];
            $_SESSION['is_member']      = !empty($user['is_member']) ? 1 : 0;
            loadUserSessionData($uid);

            if ($user['role'] === 'admin' || str_starts_with(strtolower($user['username']), 'admin_')) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['bag'] = [];
                unset($_SESSION['confirmed_booking'], $_SESSION['pending_bag_item'], $_SESSION['pending_membership_item']);
                header("Location: admin.php");
                exit;
            } else {
                if ($pendId > 0) {
                    if (empty($_SESSION['is_member']) && empty($_SESSION['membership_declined'])) {
                        $_SESSION['pending_membership_item'] = [
                            'product_id'    => $pendId,
                            'selected_size' => $pendSize,
                            'redirect_to'   => $redirect
                        ];
                        $memberModalOpen = true;
                    } else {
                        addProductToBagSession($pdo, $pendId, $pendSize);
                        unset($_SESSION['pending_bag_item']);
                        header("Location: " . $redirect . "?added=1");
                        exit;
                    }
                } else {
                    unset($_SESSION['pending_bag_item']);
                    header("Location: " . $redirect);
                    exit;
                }
            }
        } else {
            $authError     = 'Invalid username or password.';
            $authModalOpen = true;
        }
    }
}

// Handle Add to Fitting Bag POST Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_to_bag') {
    $prodId   = (int)$_POST['product_id'];
    $size     = trim($_POST['selected_size'] ?? 'Standard');
    $redirect = $_POST['redirect_to'] ?? $_SERVER['PHP_SELF'];

    if (isCurrentUserAdmin()) {
        $_SESSION['bag'] = [];
        header("Location: " . $redirect . "?admin_view=1");
        exit;
    }

    if (empty($_SESSION['user_logged_in'])) {
        $_SESSION['pending_bag_item'] = [
            'product_id'    => $prodId,
            'selected_size' => $size,
            'redirect_to'   => basename($redirect)
        ];
        $authModalOpen = true;
        $authModalTab  = 'login';
    } else {
        $isMem = syncUserMemberStatus($pdo, (int)($_SESSION['user_id'] ?? 0));
        if (!$isMem && empty($_SESSION['membership_declined'])) {
            $_SESSION['pending_membership_item'] = [
                'product_id'    => $prodId,
                'selected_size' => $size,
                'redirect_to'   => basename($redirect)
            ];
            $memberModalOpen = true;
        } else {
            addProductToBagSession($pdo, $prodId, $size);
            header("Location: " . $redirect . "?added=1");
            exit;
        }
    }
}
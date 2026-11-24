<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentpage = basename($_SERVER['PHP_SELF']);
require_once "./frontend/header.php";
// $islogin = (isset($_SESSION['reg_id']) && !empty($_SESSION['reg_id']))

 $reg_id1 = isset($_SESSION['reg_id']);
 $reg = null;
 if ($reg_id1) {
// require_once "./frontend/conn.php";
  $reg_id = (int)$_SESSION['reg_id'];

$stmt = $conn->prepare("SELECT id, fullname, email FROM reg WHERE id = ?");
$stmt->bind_param("i", $reg_id);
$stmt->execute();

$result = $stmt->get_result();
$reg = $result->fetch_assoc();

if (!$reg) {
    $_SESSION = [];
    session_destroy();
    $reg_id1 = false;
    $reg = null;
}

 }


$profileImageUrl = null;

foreach (['jpg','jpeg','png','webp'] as $ext) {
    $relative =  "assets/image/reg_{$reg_id1}.{$ext}";
    $absolute =  __DIR__ . "/assets/image/reg_{$reg_id1}.{$ext}";

    if (is_file($absolute)) {
        $profileImageUrl = $relative . "?v=" . filemtime($absolute);
        break;
    }
}
function ms_h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES,'UTF-8');
}


$products = [];
$select = "SELECT * FROM product ORDER BY date_created DESC LIMIT 8";
$select_exc = mysqli_query($conn, $select);
if ($select_exc) {
    while ($row = mysqli_fetch_assoc($select_exc)) {
        $products[] = $row;
    }
}


    //   $reg = $_SESSION['reg_id'] ?? 0;

    //   $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM cart WHERE  reg_id = ?");
    //   $stmt->bind_param("s", $reg_id);
    //   $stmt->execute();
    //   $result = $stmt->get_result();
    //   $row = $result->fetch_assoc();
    //   $total_from_db = $row['total'] ?? 0;
    //   $result1 = $conn->query("SELECT COUNT(*) as total FROM cart");
    //  $row1 = $result1->fetch_assoc();


      $countStmt = $conn->prepare("SELECT COUNT(*)  FROM cart WHERE reg_id = ?");
$countStmt->bind_param("i", $reg_id);
$countStmt->execute();

$total_from_db = (int) $countStmt->get_result()->fetch_row()[0];


$isLoggedIn = !empty($_SESSION['reg_id']);
$reg_id = $isLoggedIn ? (int) $_SESSION['reg_id'] : 0;
$cart = [];
$total = 0.0;
$cart_count = 0;

/* Get cart rows for a logged-in customer from the database. */
if ($isLoggedIn) {
    $sql = "SELECT c.id AS cart_id, c.product_id, c.quantity,
                   p.name, p.image, p.product_price, p.product_stock
            FROM cart AS c
            INNER JOIN product AS p ON c.product_id = p.id
            WHERE c.reg_id = ?
            ORDER BY c.id DESC";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        http_response_code(500);
        exit('Unable to load cart. Please check your database query.');
    }

    $stmt->bind_param('i', $reg_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $row['cart_key'] = (string) $row['cart_id'];
        $row['quantity'] = max(1, (int) $row['quantity']);
        $row['product_price'] = (float) $row['product_price'];
        $row['subtotal'] = $row['product_price'] * $row['quantity'];
        $cart[] = $row;
        $cart_count += $row['quantity'];
        $total += $row['subtotal'];
    }
    $stmt->close();
} else {
    /*
     * Guest cart is a session array like:
     * $_SESSION['guest_cart'] = [product_id => quantity]
     */
    if (!isset($_SESSION['guest_cart']) || !is_array($_SESSION['guest_cart'])) {
        $_SESSION['guest_cart'] = [];
    }

    foreach ($_SESSION['guest_cart'] as $productId => $quantity) {
        $productId = (int) $productId;
        $quantity = (int) $quantity;

        if ($productId < 1 || $quantity < 1) {
            continue;
        }

        $stmt = $conn->prepare(
            'SELECT id, name, image, product_price, product_stock
             FROM product
             WHERE id = ?
             LIMIT 1'
        );
        if (!$stmt) {
            continue;
        }

        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $productResult = $stmt->get_result();
        $product = $productResult ? $productResult->fetch_assoc() : null;
        $stmt->close();

        if (!$product) {
            unset($_SESSION['guest_cart'][$productId]);
            continue;
        }

        $stock = max(0, (int) $product['product_stock']);
        if ($stock > 0) {
            $quantity = min($quantity, $stock);
            $_SESSION['guest_cart'][$productId] = $quantity;
        } else {
            $quantity = 0;
            unset($_SESSION['guest_cart'][$productId]);
        }

        if ($quantity < 1) {
            continue;
        }

        $price = (float) $product['product_price'];
        $cart[] = [
            'cart_id' => $productId, // For guest AJAX, use product ID as the stable key.
            'cart_key' => 'g_' . $productId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'name' => $product['name'],
            'image' => $product['image'],
            'product_price' => $price,
            'product_stock' => $stock,
            'subtotal' => $price * $quantity,
        ];

        $cart_count += $quantity;
        $total += $price * $quantity;
    }
}



$profileImageUrl = null;

foreach (['jpg','jpeg','png','webp'] as $ext) {
    $relative =  "assets/image/reg_{$reg_id}.{$ext}";
    $absolute =  __DIR__ . "/assets/image/reg_{$reg_id}.{$ext}";

    if (is_file($absolute)) {
        $profileImageUrl = $relative . "?v=" . filemtime($absolute);
        break;
    }
}



      $stmt = $conn->prepare("SELECT id, name, image, product_price, product_stock FROM product ORDER BY id DESC LIMIT 8");
      $stmt->execute();
      $select_exc = $stmt->get_result();

       $stmt = $conn->prepare("SELECT id, name, image, product_price, product_stock FROM product ORDER BY id DESC LIMIT 1");
      $stmt->execute();
      $select1_exc = $stmt->get_result();


        
$isLoggedIn = !empty($_SESSION['reg_id']);
$reg_id = $isLoggedIn ? (int) $_SESSION['reg_id'] : 0;
$cart = [];
$total = 0.0;
$cart_count = 0;

/* Get cart rows for a logged-in customer from the database. */
if ($isLoggedIn) {
    $sql = "SELECT c.id AS cart_id, c.product_id, c.quantity,
                   p.name, p.image, p.product_price, p.product_stock
            FROM cart AS c
            INNER JOIN product AS p ON c.product_id = p.id
            WHERE c.reg_id = ?
            ORDER BY c.id DESC";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        http_response_code(500);
        exit('Unable to load cart. Please check your database query.');
    }

    $stmt->bind_param('i', $reg_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $row['cart_key'] = (string) $row['cart_id'];
        $row['quantity'] = max(1, (int) $row['quantity']);
        $row['product_price'] = (float) $row['product_price'];
        $row['subtotal'] = $row['product_price'] * $row['quantity'];
        $cart[] = $row;
        $cart_count += $row['quantity'];
        $total += $row['subtotal'];
    }
    $stmt->close();
} else {
    /*
     * Guest cart is a session array like:
     * $_SESSION['guest_cart'] = [product_id => quantity]
     */
    if (!isset($_SESSION['guest_cart']) || !is_array($_SESSION['guest_cart'])) {
        $_SESSION['guest_cart'] = [];
    }

    foreach ($_SESSION['guest_cart'] as $productId => $quantity) {
        $productId = (int) $productId;
        $quantity = (int) $quantity;

        if ($productId < 1 || $quantity < 1) {
            continue;
        }

        $stmt = $conn->prepare(
            'SELECT id, name, image, product_price, product_stock
             FROM product
             WHERE id = ?
             LIMIT 1'
        );
        if (!$stmt) {
            continue;
        }

        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $productResult = $stmt->get_result();
        $product = $productResult ? $productResult->fetch_assoc() : null;
        $stmt->close();

        if (!$product) {
            unset($_SESSION['guest_cart'][$productId]);
            continue;
        }

        $stock = max(0, (int) $product['product_stock']);
        if ($stock > 0) {
            $quantity = min($quantity, $stock);
            $_SESSION['guest_cart'][$productId] = $quantity;
        } else {
            $quantity = 0;
            unset($_SESSION['guest_cart'][$productId]);
        }

        if ($quantity < 1) {
            continue;
        }

        $price = (float) $product['product_price'];
        $cart[] = [
            'cart_id' => $productId, // For guest AJAX, use product ID as the stable key.
            'cart_key' => 'g_' . $productId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'name' => $product['name'],
            'image' => $product['image'],
            'product_price' => $price,
            'product_stock' => $stock,
            'subtotal' => $price * $quantity,
        ];

        $cart_count += $quantity;
        $total += $price * $quantity;
    }
}


$isLoggedIn = !empty($_SESSION['reg_id']);
$reg_id = $isLoggedIn ? (int) $_SESSION['reg_id'] : 0;
$cart = [];
$total = 0.0;
$cart_count = 0;

/* Get cart rows for a logged-in customer from the database. */
if ($isLoggedIn) {
    $sql = "SELECT c.id AS cart_id, c.product_id, c.quantity,
                   p.name, p.image, p.product_price, p.product_stock
            FROM cart AS c
            INNER JOIN product AS p ON c.product_id = p.id
            WHERE c.reg_id = ?
            ORDER BY c.id DESC";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        http_response_code(500);
        exit('Unable to load cart. Please check your database query.');
    }

    $stmt->bind_param('i', $reg_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $row['cart_key'] = (string) $row['cart_id'];
        $row['quantity'] = max(1, (int) $row['quantity']);
        $row['product_price'] = (float) $row['product_price'];
        $row['subtotal'] = $row ['product_price'] * $row['quantity'];
        $cart[] = $row;
        $cart_count += $row['quantity'];
        $total += $row['subtotal'];
    }
    $stmt->close();
} else {
    /*
     * Guest cart is a session array like:
     * $_SESSION['guest_cart'] = [product_id => quantity]
     */
    if (!isset($_SESSION['guest_cart']) || !is_array($_SESSION['guest_cart'])) {
        $_SESSION['guest_cart'] = [];
    }

    foreach ($_SESSION['guest_cart'] as $productId => $quantity) {
        $productId = (int) $productId;
        $quantity = (int) $quantity;

        if ($productId < 1 || $quantity < 1) {
            continue;
        }

        $stmt = $conn->prepare(
            'SELECT id, name, image, product_price, product_stock
             FROM product
             WHERE id = ?
             LIMIT 1'
        );
        if (!$stmt) {
            continue;
        }

        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $productResult = $stmt->get_result();
        $product = $productResult ? $productResult->fetch_assoc() : null;
        $stmt->close();

        if (!$product) {
            unset($_SESSION['guest_cart'][$productId]);
            continue;
        }

        $stock = max(0, (int) $product['product_stock']);
        if ($stock > 0) {
            $quantity = min($quantity, $stock);
            $_SESSION['guest_cart'][$productId] = $quantity;
        } else {
            $quantity = 0;
            unset($_SESSION['guest_cart'][$productId]);
        }

        if ($quantity < 1) {
            continue;
        }

        $price = (float) $product['product_price'];
        $cart[] = [
            'cart_id' => $productId, // For guest AJAX, use product ID as the stable key.
            'cart_key' => 'g_' . $productId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'name' => $product['name'],
            'image' => $product['image'],
            'product_price' => $price,
            'product_stock' => $stock,
            'subtotal' => $price * $quantity,
        ];

        $cart_count += $quantity;
        $total += $price * $quantity;
    }
}


$isLoggedIn = !empty($_SESSION['reg_id']);
$reg_id = $isLoggedIn ? (int) $_SESSION['reg_id'] : 0;
$cart = [];
$total = 0.0;
$cart_count = 0;

/* Get cart rows for a logged-in customer from the database. */
if ($isLoggedIn) {
    $sql = "SELECT c.id AS cart_id, c.product_id, c.quantity,
                   p.name, p.image, p.product_price, p.product_stock
            FROM cart AS c
            INNER JOIN product AS p ON c.product_id = p.id
            WHERE c.reg_id = ?
            ORDER BY c.id DESC";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        http_response_code(500);
        exit('Unable to load cart. Please check your database query.');
    }

    $stmt->bind_param('i', $reg_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $row['cart_key'] = (string) $row['cart_id'];
        $row['quantity'] = max(1, (int) $row['quantity']);
        $row['product_price'] = (float) $row['product_price'];
        $row['subtotal'] = $row['product_price'] * $row['quantity'];
        $cart[] = $row;
        $cart_count += $row['quantity'];
        $total += $row['subtotal'];
    }
    $stmt->close();
} else {
    /*
     * Guest cart is a session array like:
     * $_SESSION['guest_cart'] = [product_id => quantity]
     */
    if (!isset($_SESSION['guest_cart']) || !is_array($_SESSION['guest_cart'])) {
        $_SESSION['guest_cart'] = [];
    }

    foreach ($_SESSION['guest_cart'] as $productId => $quantity) {
        $productId = (int) $productId;
        $quantity = (int) $quantity;

        if ($productId < 1 || $quantity < 1) {
            continue;
        }

        $stmt = $conn->prepare(
            'SELECT id, name, image, product_price, product_stock
             FROM product
             WHERE id = ?
             LIMIT 1'
        );
        if (!$stmt) {
            continue;
        }

        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $productResult = $stmt->get_result();
        $product = $productResult ? $productResult->fetch_assoc() : null;
        $stmt->close();

        if (!$product) {
            unset($_SESSION['guest_cart'][$productId]);
            continue;
        }

        $stock = max(0, (int) $product['product_stock']);
        if ($stock > 0) {
            $quantity = min($quantity, $stock);
            $_SESSION['guest_cart'][$productId] = $quantity;
        } else {
            $quantity = 0;
            unset($_SESSION['guest_cart'][$productId]);
        }

        if ($quantity < 1) {
            continue;
        }

        $price = (float) $product['product_price'];
        $cart[] = [
            'cart_id' => $productId, // For guest AJAX, use product ID as the stable key.
            'cart_key' => 'g_' . $productId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'name' => $product['name'],
            'image' => $product['image'],
            'product_price' => $price,
            'product_stock' => $stock,
            'subtotal' => $price * $quantity,
        ];

        $cart_count += $quantity;
        $total += $price * $quantity;
    }
}

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#073b2d">
    <meta name="description" content="Shop quality products at great prices with MiniStore.">
    <title>MiniStore</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="./bootstrap.min.css">
    <style>
        :root{--ms-green:#073b2d;
        --ms-green-2:#165c38;
        --ms-lime:#69b83c;
        --ms-ink:#172b24;
        --ms-muted:#6c7c73;
        --ms-pale:#f5f8f4;
        --ms-border:#e5ebe5;
        --ms-shadow:0 12p  x 35px rgba(10,52,34,.08)
    }
        *{box-sizing:border-box}
        html{scroll-behavior:smooth;
        scroll-padding-top:90px}
        body{margin:0;color:var(--ms-ink);background:#fff;
        font-family:'DM Sans',sans-serif}
        a{text-decoration:none}
        .ms-topbar{background:var(--ms-green);
        color:#eff9ee;
        text-align:center
        ;padding:8px 12px;
        font-size:12px;
        letter-spacing:.25px}
        .ms-topbar strong{color:#b8ec7b}
        .ms-navbar{position:sticky;
        top:0;
        z-index:1000;
        background:rgba(255,255,255,.96);
        backdrop-filter:blur(14px);border-bottom:1px solid rgba(227,235,227,.9)}
        .ms-navbar-inner{
            min-height:78px;
        display:flex;align-items:center;gap:26px}
        .ms-brand{display:inline-flex;
        align-items:center;gap:10px;color:var(--ms-green);
        font-family:Manrope,sans-serif;font-size:26px;font-weight:800;letter-spacing:-1.2px;white-space:nowrap}
        .ms-brand-mark{height:38px;width:38px;display:grid;place-items:center;border-radius:12px;color:#fff;background:linear-gradient(145deg,#4ca53d,#073b2d);box-shadow:0 6px 14px #0c543323;font-size:20px}
        .ms-nav-links{display:flex;align-items:center;gap:23px;margin:auto}
        .ms-nav-links a{color:#475950;font-size:13px;font-weight:700;transition:color .2s}
        .ms-nav-links a:hover{color:var(--ms-lime)}
        .ms-nav-actions{display:flex;align-items:center;gap:12px}
        .ms-icon-btn{position:relative;display:grid;place-items:center;width:42px;height:42px;color:var(--ms-green);background:#f3f7f2;border:1px solid #edf1ec;border-radius:50%;font-size:19px}
        .ms-cart-count{position:absolute;top:-5px;right:-5px;display:grid;place-items:center;min-width:19px;height:19px;padding:0 5px;background:#ef475b;color:#fff;border:2px solid #fff;border-radius:20px;font-size:10px;font-weight:800}
        .ms-account-btn{padding:11px 17px;border:0;border-radius:30px;background:var(--ms-green);color:#fff;font-size:12px;font-weight:800;white-space:nowrap}
        .ms-mobile-menu{display:none}
        .ms-hero{position:relative;isolation:isolate;overflow:hidden;min-height:480px;padding:68px 0 55px;background:radial-gradient(circle at 85% 30%,rgba(118,190,64,.14),transparent 28%),linear-gradient(115deg,#fbfcf9 0%,#f4f8ee 100%)}
        .ms-hero:before{content:'';position:absolute;width:480px;height:480px;border:1px solid #94c66b55;border-radius:50%;right:-70px;top:-140px;z-index:-1;box-shadow:0 0 0 35px #92bf6b12,0 0 0 80px #92bf6b0b}
        .ms-hero:after{content:'';position:absolute;width:260px;height:260px;border-radius:50%;left:-150px;bottom:-180px;background:#8ec76519;z-index:-1}
        .ms-hero-copy{position:relative;z-index:2;padding:20px 0}
        .ms-eyebrow{display:inline-flex;align-items:center;gap:9px;padding:9px 14px;border:1px solid #b9d7a8;border-radius:30px;background:#ffffffbc;color:var(--ms-green);font-size:11px;letter-spacing:1.4px;font-weight:800}
        .ms-eyebrow i{color:#51a33b;font-size:14px}
        .ms-hero h1{max-width:650px;margin:23px 0 18px;font-family:Manrope,sans-serif;font-size:clamp(40px,5.4vw,68px);line-height:1.04;letter-spacing:-3.4px;font-weight:800;color:#142b22}
        .ms-hero h1 span{color:#4b9e35}
        .ms-hero-text{max-width:540px;color:#5e7066;line-height:1.8;font-size:16px}
        .ms-hero-actions{display:flex;align-items:center;gap:15px;flex-wrap:wrap;margin-top:28px}
        .ms-primary-btn,.ms-outline-btn{display:inline-flex;align-items:center;justify-content:center;gap:12px;min-height:49px;padding:0 22px;border-radius:12px;font-size:13px;font-weight:800;transition:.25s}
        .ms-primary-btn{background:var(--ms-green);color:#fff;box-shadow:0 9px 18px #073b2d20}
        .ms-primary-btn:hover{color:#fff;background:#17613a;transform:translateY(-2px)}
        .ms-outline-btn{color:var(--ms-green);border:1px solid #cddbcc;background:#ffffffa8}
        .ms-outline-btn:hover{color:var(--ms-green);background:#fff;border-color:#8cbb79}
        .ms-hero-note{display:flex;align-items:center;gap:9px;margin-top:23px;color:#314b3d;font-size:12px;font-weight:700}
        .ms-hero-note i{color:#4eab38;font-size:20px}
        .ms-hero-visual{position:relative;min-height:340px;display:flex;align-items:center;justify-content:center}
        .ms-visual-orb{
        position:absolute;
        width:min(90%,410px);
        aspect-ratio:1;
        border-radius:50%;
        background:linear-gradient(140deg,#e1f3c6,#9bc86f 58%,#356a36);
        box-shadow:inset 0 0 0 14px #ffffff31,0 30px 70px #5d8d4526}
        .ms-showcase{
            position:relative;
            z-index:1;
            width:100%;
            max-width:500px;
            min-height:340px;
            display:flex;
            align-items:center;
            justify-content:center;
            gap:12px}
        .ms-showcase-device{display:grid;
        place-items:center;
        position:relative;filter:drop-shadow(0 18px 16px #2037212a)}
        .ms-showcase-device.phone{
            width:38%;
            height:260px;border:5px solid #25372e;
            border-radius:27px;
            background:linear-gradient(145deg,#b2c5af,#e8efe3);
            transform:rotate(-8deg)
        }
        .ms-showcase-device.phone:before{
            content:'';
            position:absolute;
            inset:10px;
            border-radius:19px;
            background:radial-gradient(circle at 30% 20%,#d9e6da,#173e32 45%,#031e18);
            border:1px solid #ffffff7a
        }
        .ms-showcase-device.phone:after{
            content:'';
            position:absolute;
            top:8px;
            width:65px;
            height:13px;
            border-radius:20px;
            background:#17251f
        }
        .ms-phone-lens{position:absolute;
        z-index:2;
        top:18px;
        left:17px;display:grid;
        grid-template-columns:repeat(2,14px);
        gap:6px}
        .ms-phone-lens span{width:14px;height:14px;background:radial-gradient(circle,#17251f 30%,#728475 50%,#c4d0c3 65%);border-radius:50%;border:1px solid #dce5dc}
        .ms-showcase-device.watch{
            width:32%;
            height:145px;
            border-radius:28px;
            border:11px solid #1d2c25;
            background:#102e25;
            color:#b6ed78;
            transform:rotate(7deg);
            font-size:47px
        }
        .ms-showcase-device.watch:before,
        .ms-showcase-device.watch:after{content:'';position:absolute;width:30px;height:55px;background:#203a2d;left:calc(50% - 15px);z-index:-1;border-radius:12px}
        .ms-showcase-device.watch:before{
            top:-58px
        }
        .ms-showcase-device.watch:after{bottom:-58px}
        .ms-float-offer{position:absolute;z-index:3;right:0;top:12px;width:104px;height:104px;border-radius:50%;display:flex;flex-direction:column;align-items:center;justify-content:center;background:#c8ed78;color:#183b23;box-shadow:0 12px 25px #1d54202b;text-align:center;transform:rotate(7deg)}
        .ms-float-offer small{font-size:10px;font-weight:800;letter-spacing:.8px}.ms-float-offer strong{font-size:30px;line-height:1.05}.ms-float-offer span{font-size:11px;font-weight:800}
        .ms-trust-row{position:relative;z-index:2;background:#fff;border-bottom:1px solid #edf1ec}
        .ms-trust-item{display:flex;align-items:center;justify-content:center;gap:12px;padding:20px 10px;color:var(--ms-green)}
        .ms-trust-item i{display:grid;place-items:center;width:42px;height:42px;flex:none;border-radius:14px;background:#edf6e7;font-size:21px}
        .ms-trust-item strong{display:block;font-size:12px}.ms-trust-item span{display:block;margin-top:3px;color:#758078;font-size:11px}
        .ms-products-section{padding:68px 0 58px;background:radial-gradient(circle at 0 0,#e5f2dd 0,transparent 24%),#f8faf7}
        .ms-section-head{text-align:center;margin-bottom:30px}
        .ms-section-tag{display:inline-flex;align-items:center;gap:8px;padding:8px 15px;background:var(--ms-green);color:#fff;border-radius:30px;font-size:10px;font-weight:800;letter-spacing:1.25px}
        .ms-section-head h2{margin:18px 0 9px;font-family:Manrope,sans-serif;color:var(--ms-ink);font-size:clamp(31px,4vw,46px);font-weight:800;letter-spacing:-1.8px}
        .ms-section-head h2 span{color:#4b9e35}.ms-section-head p{margin:0;color:#6a7b71;font-size:15px}
        .ms-stock-filters{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin:0 0 29px}
        .ms-filter-btn{border:1px solid #e0e8df;border-radius:30px;padding:10px 17px;color:#43574b;background:#fff;font-size:12px;font-weight:700;transition:.2s}
        .ms-filter-btn:hover,.ms-filter-btn.active{background:#398e37;border-color:#398e37;color:#fff}
        .ms-product-card{height:100%;overflow:hidden;background:#fff;border:1px solid #e9eee8;border-radius:18px;box-shadow:0 8px 24px #123b2208;transition:transform .25s,box-shadow .25s}
        .ms-product-card:hover{transform:translateY(-6px);box-shadow:0 15px 33px #123b2215}
        .ms-product-image{height:225px;position:relative;display:flex;align-items:center;justify-content:center;overflow:hidden;margin:9px 9px 0;border-radius:13px;background:linear-gradient(145deg,#f7f9f6,#eef3ec)}
        .ms-product-image img{position:relative;z-index:1;width:100%;height:100%;object-fit:contain;padding:15px;transition:transform .35s}
        .ms-product-card:hover .ms-product-image img{transform:scale(1.045)}
        .ms-product-placeholder{position:absolute;inset:0;display:grid;place-items:center;color:#b3c5b4;font-size:51px}
        .ms-product-image img[src=""]{display:none}
        .ms-stock-label{position:absolute;z-index:3;top:10px;left:10px;padding:6px 9px;border-radius:30px;color:#fff;font-size:9px;font-weight:800;letter-spacing:.2px}
        .ms-stock-label.in{background:#278345}.ms-stock-label.low{background:#f3c45c;color:#4b3500}.ms-stock-label.out{background:#df3f51}
        .ms-product-info{padding:15px 15px 16px}
        .ms-product-category{display:block;color:#819087;font-size:9px;font-weight:800;letter-spacing:1px;margin-bottom:7px}
        .ms-product-name{min-height:42px;margin:0 0 9px;color:#173128;font-size:15px;line-height:1.4;font-weight:800;overflow-wrap:anywhere}
        .ms-stock-info{display:flex;align-items:center;gap:6px;margin-bottom:12px;font-size:11px;font-weight:700}
        .ms-stock-info.in{color:#278345}.ms-stock-info.low{color:#a36c05}.ms-stock-info.out{color:#dc3545}
        .ms-product-price{margin-bottom:14px;color:#13803c;font-size:20px;font-weight:800;letter-spacing:-.4px;overflow-wrap:anywhere}
        .ms-add-cart{width:100%;min-height:44px;border:0;border-radius:11px;background:linear-gradient(135deg,#073b2d,#082c21);color:#fff;font-size:12px;font-weight:800;display:flex;align-items:center;justify-content:center;gap:9px;transition:.22s}
        .ms-add-cart:hover:not(:disabled){background:#26883d;transform:translateY(-1px)}.ms-add-cart:disabled{cursor:not-allowed;background:#98a29b;color:#fff}
        .ms-empty-products{padding:48px 15px;text-align:center;color:#64746a}.ms-empty-products i{font-size:45px;color:#72a65b}
        .ms-see-more-wrap{display:flex;justify-content:center;margin-top:34px}
        .ms-see-more{display:inline-flex;align-items:center;justify-content:center;gap:13px;padding:14px 27px;border-radius:40px;background:linear-gradient(120deg,#4da238,#075333);color:#fff;font-size:13px;font-weight:800;box-shadow:0 8px 22px #1d763025;transition:.25s}
        .ms-see-more:hover{color:#fff;transform:translateY(-3px);box-shadow:0 13px 26px #1d763039}
        .ms-sale-section{padding:30px 0 70px;background:#f8faf7}
        .ms-sale-panel{position:relative;display:grid;grid-template-columns:1fr 1fr;align-items:center;overflow:hidden;border-radius:25px;background:linear-gradient(115deg,#eff7e5 0%,#f8faf4 46%,#deedcf 100%);min-height:340px;border:1px solid #e0ecd9}
        .ms-sale-copy{position:relative;z-index:2;padding:42px 10px 42px 48px}
        .ms-sale-kicker{color:#3b8a35;font-size:12px;font-weight:800;letter-spacing:1.7px}
        .ms-sale-copy h2{margin:12px 0 13px;color:#143428;font-family:Manrope,sans-serif;font-size:clamp(31px,4vw,48px);line-height:1.08;letter-spacing:-1.8px;font-weight:800}
        .ms-sale-copy h2 span{color:#4b9e35}.ms-sale-copy p{max-width:450px;margin:0;color:#607366;font-size:14px;line-height:1.8}
        .ms-sale-copy .ms-primary-btn{margin-top:23px}
        .ms-sale-visual{position:relative;display:flex;align-items:center;justify-content:center;height:100%;min-height:300px;overflow:hidden}
        .ms-sale-visual:before{content:'';position:absolute;width:300px;height:300px;border-radius:50%;background:#b6d69b80;box-shadow:0 0 0 30px #b6d69b25,0 0 0 60px #b6d69b19}
        .ms-sale-visual img{position:relative;z-index:1;width:100%;height:340px;object-fit:contain;padding:20px;filter:drop-shadow(0 20px 20px #314a2a22)}
        .ms-sale-visual .ms-sale-fallback{position:absolute;z-index:1;display:grid;place-items:center;width:180px;height:180px;border-radius:50%;background:#ffffff77;color:#2d6635;font-size:70px}
        .ms-footer{background:#052d22;color:#fff;padding:48px 0 20px}
        .ms-footer-brand{color:#fff!important}.ms-footer-description{max-width:300px;margin-top:16px;color:#c5d4ca;font-size:12px;line-height:1.8}
        .ms-footer-title{margin-bottom:17px;color:#fff;font-size:13px;font-weight:800}
        .ms-footer-links{display:grid;gap:11px}.ms-footer-links a{color:#c2d2c7;font-size:12px;transition:color .2s}.ms-footer-links a:hover{color:#b8ec7b}
        .ms-footer-contact{color:#c2d2c7;font-size:12px;line-height:2}.ms-footer-contact i{margin-right:8px;color:#a5df70}
        .ms-footer-bottom{display:flex;justify-content:space-between;gap:12px;align-items:center;border-top:1px solid #ffffff25;margin-top:35px;padding-top:18px;color:#b7cabe;font-size:11px}
        .ms-footer-social{display:flex;gap:8px}.ms-footer-social a{display:grid;place-items:center;width:32px;height:32px;border:1px solid #ffffff30;border-radius:50%;color:#fff}.ms-footer-social a:hover{background:#2a7c3b}
        .ms-mobile-quick{display:none}
        .ms-toast{position:fixed;right:18px;bottom:18px;z-index:2000;display:none;max-width:calc(100% - 36px);padding:14px 18px;border-radius:12px;background:#073b2d;color:#fff;box-shadow:0 14px 34px #001b1280;font-size:13px;font-weight:700}
        .ms-toast.show{display:block;animation:ms-toast-in .22s ease}
        @keyframes ms-toast-in{from{opacity:0;transform:translateY(9px)}to{opacity:1;transform:translateY(0)}}
        @media(max-width:1100px){.ms-navbar-inner{gap:16px}.ms-nav-links{gap:14px}.ms-search{max-width:220px}.ms-brand{font-size:23px}.ms-product-image{height:205px}}
        @media(max-width:900px){.ms-nav-links,.ms-search,.ms-account-btn{display:none}.ms-navbar-inner{min-height:68px;justify-content:space-between}.ms-mobile-menu{display:grid}.ms-hero{padding:48px 0 38px}.ms-hero-visual{min-height:300px}.ms-trust-item{justify-content:flex-start}.ms-sale-copy{padding-left:30px}}
        @media(max-width:575px){.ms-topbar{font-size:10px}.ms-navbar-inner{gap:10px}.ms-brand{font-size:22px}.ms-brand-mark{width:34px;height:34px}.ms-nav-actions{gap:7px}.ms-icon-btn{width:38px;height:38px}.ms-hero{padding:29px 0 28px}.ms-hero-copy{padding:10px 0 0}.ms-hero h1{font-size:42px;letter-spacing:-2px;margin-top:18px}.ms-hero-text{font-size:13px;line-height:1.75}.ms-hero-actions{gap:9px;margin-top:22px}.ms-primary-btn,.ms-outline-btn{min-height:44px;padding:0 15px;font-size:12px}.ms-hero-visual{min-height:250px;margin-top:7px}.ms-showcase{min-height:250px}.ms-showcase-device.phone{height:200px;border-width:4px}.ms-phone-lens{grid-template-columns:repeat(2,11px);gap:4px;top:13px;left:12px}.ms-phone-lens span{width:11px;height:11px}.ms-showcase-device.watch{height:115px;width:32%;border-width:8px;font-size:35px}.ms-showcase-device.watch:before,.ms-showcase-device.watch:after{width:24px;height:42px;left:calc(50% - 12px)}.ms-showcase-device.watch:before{top:-45px}.ms-showcase-device.watch:after{bottom:-45px}.ms-float-offer{width:78px;height:78px;right:0;top:0}.ms-float-offer strong{font-size:23px}.ms-float-offer small,.ms-float-offer span{font-size:8px}.ms-trust-item{padding:12px 5px;gap:8px}.ms-trust-item i{width:34px;height:34px;border-radius:10px;font-size:16px}.ms-trust-item strong{font-size:10px}.ms-trust-item span{font-size:9px}.ms-products-section{padding:43px 0 38px}.ms-section-head{margin-bottom:23px}.ms-section-head h2{font-size:31px;letter-spacing:-1px}.ms-section-head p{font-size:12px}.ms-stock-filters{justify-content:flex-start;flex-wrap:nowrap;overflow-x:auto;padding-bottom:7px;margin-bottom:18px}.ms-filter-btn{flex:none;padding:9px 13px;font-size:11px}.ms-product-image{height:145px;margin:6px 6px 0;border-radius:10px}.ms-product-image img{padding:7px}.ms-product-info{padding:10px 9px 11px}.ms-product-category{font-size:7px;letter-spacing:.6px}.ms-product-name{min-height:38px;font-size:12px;margin-bottom:7px}.ms-stock-info{font-size:9px;gap:4px;margin-bottom:9px}.ms-product-price{font-size:15px;margin-bottom:11px}.ms-add-cart{min-height:38px;border-radius:9px;font-size:10px;gap:5px;padding:0 4px}.ms-add-cart i{font-size:13px}.ms-stock-label{top:7px;left:7px;padding:5px 6px;font-size:7px}.ms-see-more-wrap{margin-top:25px}.ms-see-more{padding:12px 19px;font-size:12px}.ms-sale-section{padding:10px 0 42px}.ms-sale-panel{grid-template-columns:1fr;border-radius:18px}.ms-sale-copy{padding:28px 23px 10px}.ms-sale-copy h2{font-size:35px}.ms-sale-copy p{font-size:12px}.ms-sale-visual{min-height:205px}.ms-sale-visual img{height:230px;padding:8px}.ms-sale-visual:before{width:180px;height:180px}.ms-sale-visual .ms-sale-fallback{width:125px;height:125px;font-size:55px}.ms-footer{padding:37px 0 18px}.ms-footer .row>div{margin-bottom:25px}.ms-footer-bottom{align-items:flex-start;flex-direction:column}.ms-mobile-quick{position:fixed;z-index:990;bottom:0;left:0;right:0;display:flex;align-items:center;justify-content:space-around;padding:8px 8px calc(8px + env(safe-area-inset-bottom));background:#fff;border-top:1px solid #e4eae4;box-shadow:0 -6px 22px #193b230c}.ms-mobile-quick a{display:flex;flex-direction:column;align-items:center;gap:3px;color:#5c6f62;font-size:9px;font-weight:700}.ms-mobile-quick a i{font-size:19px;color:var(--ms-green)}body{padding-bottom:63px}}
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}}
    </style>
</head>
<body>

<div class="ms-topbar">
    <i class="bi bi-truck me-1">
    </i> Great finds, great prices — 
    <strong>shop MiniStore today</strong>
</div>

<!-- NAVIGATION -->
<header class="ms-navbar">
    <div class="container-fluid px-3 px-lg-5">
        <div class="ms-navbar-inner">
            <a class="ms-brand" href="./home.php" aria-label="MiniStore home">
                <span class="ms-brand-mark"><i class="bi bi-bag-heart-fill"></i></span>
                MiniStore<span style="color:#69b83c">.</span>
            </a>

            <nav class="ms-nav-links" aria-label="Main navigation">
                <a href="./index.php">Home</a>
                <a href="#products">Products</a>
               <a href="#sale">Sales</a>
                <a href="#why-ministore">Why MiniStore</a>
            </nav>

          

            <div class="ms-nav-actions">
                <a class="ms-icon-btn" href="./frontend/update.php" aria-label="Shopping cart">
                    <i class="bi bi-cart3"></i>
                    <span class="ms-cart-count badge" id="cart_count"><?=  $cart_count ?></span>
                </a>
                <?php if ($reg_id1 && $reg): ?>
                    <a href="" class="text-dark m-0 p-0" data-bs-toggle="offcanvas" data-bs-target="#drop"  >
                          <?php if ($profileImageUrl): ?>

                <img id="navarProfileImage" class="profile-avatar"
                     src="<?= htmlspecialchars($profileImageUrl) ?>"
                     alt="Profile">
            <?php else: ?>
                <span id="navbarProfileImage" class="profile-avatar profile-initial">
                    <?= strtoupper(substr(trim($reg['fullname']), 0, 1)) ?>
                </span>
            <?php endif; ?>
                </a>
                <?php else: ?>
                      <a href="./frontend/login.php" class="ms-account-btn">
                        <i class="bi bi-box-arrow-in-right me-2 text-success"></i>
                      Register/login</a>

<?php  endif;  ?>
<button class="ms-icon-btn ms-mobile-menu" type="button" data-bs-toggle="offcanvas" data-bs-target="#msMobileMenu" aria-controls="msMobileMenu" aria-label="Open menu">
                    <i class="bi bi-list"></i>
                </button>

                            </div>
        </div>
    </div>
</header>

<!-- MOBILE MENU -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="msMobileMenu" aria-labelledby="msMobileMenuLabel">
    <div class="offcanvas-header border-bottom">
        <a class="ms-brand" href="index.php"><span class="ms-brand-mark"><i class="bi bi-bag-heart-fill"></i></span>MiniStore<span style="color:#69b83c">.</span></a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-3">
        <a class="text-dark fw-bold" href="./index.php"><i class="bi bi-house me-2 text-success"></i>Home</a>
        <a class="text-dark fw-bold" href="./frontend/stock.php"><i class="bi bi-grid me-2 text-success"></i>Products</a>
        <a class="text-dark fw-bold" href="#sale" data-bs-dismiss="offcanvas"><i class="bi bi-tag me-2 text-success"></i>Special Offers</a>
        

        <div class="mt-auto p-3 rounded-4" style="background:#f1f7ed;color:#41644a;font-size:13px"><i class="bi bi-shield-check me-2"></i>Shop confidently with MiniStore.</div>
    </div>
</div>





<!-- OFFCANVAS -->
<div class="offcanvas offcanvas-end w-35 profile-offcanvas" id="drop">

    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold" id="profileOffcanvasLabel">My Account</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body">

        <div class="profile-cover"></div>

        <div class="text-center" style="margin-top:-55px;">
            <?php if ($profileImageUrl): ?>

                <img id="offcanvasProfileImage"
                     class="profile-avatar-lg"
                     src="<?= htmlspecialchars($profileImageUrl) ?>"
                     alt="Profile">
            <?php else: ?>
                <span id="offcanvasProfileImage" class="profile-initial-lg">
                    <?= strtoupper(substr(trim($reg['fullname']), 0, 1)) ?>
                </span>
            <?php endif; ?>

            <h6 class="fw-bold mt-3 mb-1"><?= htmlspecialchars($reg['fullname']) ?></h6>
            <p class="text-secondary small mb-4"><?= htmlspecialchars($reg['email']) ?></p>
        </div>

            <a href="./frontend/profile_dashboard.php"
           class="d-flex align-items-center justify-content-between text-decoration-none text-dark border rounded-3 bg-white shadow-sm p-3">

            <span class="d-flex align-items-center gap-3">
                <span class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center"
                      style="width:38px;height:38px;">
                    <i class="bi bi-speedometer2"></i>
                </span>
                <span class="fw-semibold">Go to profile</span>
            </span>

            <i class="bi bi-chevron-right"></i>
        </a>

        <!-- DASHBOARD -->
        <a href="./frontend/index.php"
           class="d-flex align-items-center justify-content-between text-decoration-none text-dark border rounded-3 bg-white shadow-sm p-3">

            <span class="d-flex align-items-center gap-3">
                <span class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center"
                      style="width:38px;height:38px;">
                    <i class="bi bi-speedometer2"></i>
                </span>
                <span class="fw-semibold">Go to Dashboard</span>
            </span>

            <i class="bi bi-chevron-right"></i>
        </a>

    </div>
</div>


<!-- HERO / LANDING SECTION -->
<section class="ms-hero">
    <div class="container-fluid px-3 px-lg-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <div class="ms-hero-copy">
                    <span class="ms-eyebrow">
                        <i class="bi bi-stars">
                        </i> YOUR EVERYDAY SHOPPING SPOT</span>
                   
                        <h1>Smart shopping.<br><span>Better deals.</span></h1>
                    <p class="ms-hero-text">Discover useful products, explore new favourites, and shop with confidence — all in one place at MiniStore.</p>
                    <div class="ms-hero-actions">
                        <a href="#products" class="ms-primary-btn">Shop Products <i class="bi bi-arrow-right"></i></a>
                        <a href="#sale" class="ms-outline-btn"><i class="bi bi-tag"></i> Explore Offers</a>
                    </div>
                    <div class="ms-hero-note"><i class="bi bi-check-circle-fill"></i> Great finds. Easy shopping. One happy cart.</div>
                </div>
            </div>   
            <div class="col-lg-6">
                <div class="ms-hero-visual" aria-label="Illustration of shopping technology products">
                    <div class="ms-visual-orb"></div>
                    <div class="ms-showcase">
                        <div class="ms-showcase-device phone">
                            <div class="ms-phone-lens">
                                <span></span><span></span><span></span><span></span></div>
                        </div>
                        <div class="ms-showcase-device watch"><i class="bi bi-clock-history"></i></div>
                    </div>
                    <div class="ms-float-offer"><small>SHOP SMART</small><strong>10%</strong><span>SALE PICKS</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

   
<!-- TRUST STRIP -->
<section class="ms-trust-row" id="why-ministore">
    <div class="container-fluid px-3 px-lg-5">
        <div class="row">
            <div class="col-6 col-lg-3"><div class="ms-trust-item"><i class="bi bi-truck"></i><div><strong>Reliable Delivery</strong><span>Convenient shopping</span></div></div></div>
            <div class="col-6 col-lg-3"><div class="ms-trust-item"><i class="bi bi-shield-check"></i><div><strong>Secure Checkout</strong><span>Protected payments</span></div></div></div>
            <div class="col-6 col-lg-3"><div class="ms-trust-item"><i class="bi bi-headset"></i><div><strong>Customer Support</strong><span>We're here to help</span></div></div></div>
            <div class="col-6 col-lg-3"><div class="ms-trust-item"><i class="bi bi-arrow-repeat"></i><div><strong>Simple Shopping</strong><span>Browse with ease</span></div></div></div>
        </div>
    </div>





<!-- LATEST STOCK / PRODUCT SECTION -->
<section class="ms-products-section" id="products">
    <div class="container-fluid px-3 px-lg-5">
        <div class="ms-section-head">
            <span class="ms-section-tag"><i class="bi bi-lightning-charge-fill"></i> TOP PRODUCTS</span>
            <h2>Our Latest <span>Stock</span></h2>
            <p>Explore products picked for your everyday needs.</p>
        </div>

        <div class="row g-3 g-lg-4" id="msProductGrid">
            <?php while ($row = $select_exc->fetch_assoc()):  ?>
            
                    <?php
                   $productImage = array_filter(array_map('trim', explode(',', $row['image'] ?? '')));
$firstImage = $productImage[0] ?? '';
$productStock = (int)$row['product_stock'];
                    $state = $productStock <= 0 ? 'out' : ($productStock < 5 ? 'low' : 'in');
                    ?>
                    <div class="col-6 col-lg-3 ms-product-item" data-stock-state="<?= $state ?>" data-product-name="<?= ms_h(mb_strtolower($productName, 'UTF-8')) ?>">
                        <article class="ms-product-card">
                             <a href="./frontend/product_details.php?id=<?= $row['id'] ?>" class="text-decoration-none">
                            <div class="ms-product-image">
                                <div class="ms-product-placeholder"><i class="bi bi-image"></i></div>
                                <?php if ($state === 'out'): ?>
                                    <span class="ms-stock-label out">OUT OF STOCK</span>
                                <?php elseif ($state === 'low'): ?>
                                    <span class="ms-stock-label low">LOW STOCK</span>
                                <?php else: ?>
                                    <span class="ms-stock-label in">IN STOCK</span>
                                <?php endif; ?>
                               
                               <?php  if (!empty($firstImage)): ?>
                                <img src="./assets/image/<?= $firstImage  ?>" alt="<?= $row['name'] ?>" loading="lazy" <?= $firstImage === '' ? 'hidden' : '' ?> onerror="this.style.display='none'" class="product-image img-fluid" >
                                 <?php else:  ?>
  <div class="product-image d-flex align-items-center justify-content-center text-muted">
                                <i class="bi bi-image fs-1"></i>
                            </div>
<?php endif;  ?>
                            </div>
                            <div class="ms-product-info">
                                <span class="ms-product-category">MINISTORE COLLECTION</span>
                                <h3 class="ms-product-name"><?= $row['name'] ?></h3>
                                <div class="ms-stock-info <?= $stock ?>">
                                    <i class="bi <?= $state === 'out' ? 'bi-x-circle-fill' : ($state === 'low' ? 'bi-exclamation-circle-fill' : 'bi-check-circle-fill') ?>"></i>
                                    <?php if ($state === 'out'): ?>
                                        <span>Currently unavailable</span>
                                    <?php elseif ($state === 'low'): ?>
                                        <span>Only <?= $productStock ?> left</span>
                                    <?php else: ?>
                                        <span>Available now</span>
                                    <?php endif; ?>
                                </div>
                                <div class="ms-product-price">₦<?= number_format($row['product_price'], 2 ) ?></div>
                                </a>
                                 <button class="ms-add-cart add_cart" data-product-id="<?= (int) $row['id'] ?>">
                                    <i class="bi bi-cart3"></i>
                                 Add to cart</button>
                            </div>
                        </article>
                    </div>
               
            <?php endwhile; ?>
        </div>

        <div id="msNoFilteredProducts" class="text-center text-muted py-4 d-none">No products match your search or stock filter.</div>
        <div class="ms-see-more-wrap"><a class="ms-see-more" href="./frontend/stock.php">See More Products <i class="bi bi-arrow-right"></i></a></div>
    </div>
</section>

</div>


<!-- SALE PROMOTION SECTION -->
<section class="ms-sale-section" id="sale">
    <div class="container-fluid px-3 px-lg-5">
        <div class="ms-sale-panel">
            <div class="ms-sale-copy">
                <span class="ms-sale-kicker"><i class="bi bi-stars me-1"></i> SPECIAL OFFER</span>
                <h2>Save 10%.<br><span>Love your next find.</span></h2>
                <p>Take a look at the latest products and discover something useful for your home, work, or everyday life.</p>
                <a href="./frontend/stock.php" class="ms-primary-btn">Shop the Sale <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="ms-sale-visual">
                <div class="ms-sale-fallback">
                    <i class="bi bi-bag-check">

                    </i></div>
                     <?php while ($row = $select1_exc->fetch_assoc()):  ?>
                <?php      
 $productImage = array_filter(array_map('trim', explode(',', $row['image'] ?? '')));
$firstImage = $productImage[0] ?? '';
  ?>
                        <img src="./assets/image/<?=  $firstImage  ?>" alt="Featured MiniStore products" loading="lazy" onerror="this.style.display='none'">
            <?php endwhile; ?>
                    </div>
        </div>
        <p class="small text-secondary text-center mt-3 mb-0">Offer messaging is promotional. The 10% discount is not automatically deducted from product prices by this page.</p>
    </div>
</section>


<!-- FOOTER -->
<footer class="ms-footer">
    <div class="container-fluid px-3 px-lg-5">
        <div class="row g-4">
            <div class="col-12 col-md-6 col-lg-4">
                <a class="ms-brand ms-footer-brand" href="./home.php"><span class="ms-brand-mark"><i class="bi bi-bag-heart-fill"></i></span>MiniStore<span style="color:#a5df70">.</span></a>
                <p class="ms-footer-description">Your everyday shopping spot for useful finds, great value, and a smoother shopping experience.</p>
                <div class="ms-footer-social mt-3">
                    <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h3 class="ms-footer-title">Quick Links</h3>
                <div class="ms-footer-links"><a href="./index.php">Home</a><a href="#products">Products</a><a href="#sale">Special Offers</a><a href="./frontend/stock.php">Browse Stock</a></div>
            </div>
            <div class="col-6 col-lg-2">
                <h3 class="ms-footer-title">My Account</h3>
                <div class="ms-footer-links">
                    <a href="./frontend/login.php">Login / Register</a><a href="<?= ms_h($dashboardTarget) ?>">My Dashboard</a><a href="<?= ms_h($cartTarget) ?>">My Cart</a><a href="<?= ms_h($dashboardTarget) ?>">My Orders</a></div>
            </div>
            <div class="col-12 col-lg-4">
                <h3 class="ms-footer-title">Contact & Support</h3>
                <div class="ms-footer-contact">
                    <div><i class="bi bi-headset">
                    </i>Need help with your order? call: +2347046292966</div>
                    <div><i class="bi bi-shield-check"></i>Shop securely and confidently</div>
                    <div><i class="bi bi-envelope"></i>email: henrychimuanya00@gmail</div></div>
            </div>
        </div>
        <div class="ms-footer-bottom"><span>© <?= date('Y') ?> MiniStore. All rights reserved.</span><span>Made for easier everyday shopping.</span></div>
    </div>
</footer>



    <div id="toast_img"></div>
     
         



<script src="./frontend/isset/cart.js"></script>


<script>
(() => {
    const form = document.getElementById('profileForm');
    const input = document.getElementById('profileImageInput');
    const button = document.getElementById('updateProfileBtn');
    const message = document.getElementById('profileMessage');

    const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
    const maxSize = 2 * 1024 * 1024;

    function showMessage(type, text) {
        message.innerHTML = `<div class="alert alert-${type} py-2 mb-0">${text}</div>`;
    }

    function updateAvatar(id, imageUrl, large = false) {
        let el = document.getElementById(id);
        if (!el) return;

        const src = imageUrl + (imageUrl.includes('?') ? '&' : '?') + 't=' + Date.now();

        if (el.tagName === 'IMG') {
            el.src = src;
            return;
        }

        const img = document.createElement('img');
        img.id = id;
        img.src = src;
        img.alt = 'Profile';

        img.className = large ? 'profile-avatar-lg' : 'profile-avatar';
        img.style.objectFit = 'cover';

        el.replaceWith(img);
    }

    input.addEventListener('change', () => {
        const file = input.files[0];
        if (!file) return;

        if (!validTypes.includes(file.type)) {
            showMessage('warning', 'Please select a JPG, PNG, or WEBP image.');
            input.value = '';
            return;
        }

        if (file.size > maxSize) {
            showMessage('warning', 'Image must be 2MB or smaller.');
            input.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = (e) => {
            const current = document.getElementById('profilePreview');

            if (current.tagName === 'IMG') {
                current.src = e.target.result;
                return;
            }

            const img = document.createElement('img');
            img.id = 'profilePreview';
            img.src = e.target.result;
            img.alt = 'Preview';
            img.className = 'rounded-circle';
            img.style.width = '82px';
            img.style.height = '82px';
            img.style.objectFit = 'cover';

            current.replaceWith(img);
        };

        reader.readAsDataURL(file);
        showMessage('info', 'Image selected. Click Update Profile to save it.');
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const file = input.files[0];

        if (!file) {
            showMessage('warning', 'Please choose an image first.');
            return;
        }

        if (!validTypes.includes(file.type) || file.size > maxSize) {
            showMessage('warning', 'Please choose a JPG, PNG, or WEBP image up to 2MB.');
            return;
        }

        const formData = new FormData();
        formData.append('profile_image', file);

        const oldButtonHtml = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Updating...';
        message.innerHTML = '';

        try {
            const response = await fetch('./update_profile.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json' }
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Profile update failed.');
            }

            updateAvatar('navbarProfileImage', data.image, false);
            updateAvatar('offcanvasProfileImage', data.image, true);
            updateAvatar('profilePreview', data.image, false);

            input.value = '';
            showMessage('success', 'Profile picture updated successfully.');

        } catch (error) {
            console.error(error);
            showMessage('danger', error.message || 'Something went wrong. Please try again.');
        } finally {
            button.disabled = false;
            button.innerHTML = oldButtonHtml;
        }
    });

    const details = document.getElementById('myProfileDetails');
    const chevron = document.getElementById('profileChevron');

    if (details && chevron) {
        details.addEventListener('show.bs.collapse', () => {
            chevron.classList.remove('bi-chevron-down');
            chevron.classList.add('bi-chevron-up');
        });

        details.addEventListener('hide.bs.collapse', () => {
            chevron.classList.remove('bi-chevron-up');
            chevron.classList.add('bi-chevron-down');
        });
    }




})();



</script>


<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>
<script src="./bootstrap.bundle.min.js"></script>

<!-- Put these before </body> -->
<link rel="stylesheet" href="./assets/css/search.css">
<script src="./assets/js/search.js"></script>



</body>
</html>






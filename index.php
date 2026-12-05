<?php
/**
 * ANSH THRIFTS — Home Page (index.php)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/Database.php';

$pageTitle = APP_NAME . ' · ' . APP_TAGLINE;
$activeNav = 'home';

try {
    $products = getActiveProducts();
} catch (\Throwable $e) {
    $products = [];
}
$cartCount = getCartCount();
$isAdmin = isAdminLoggedIn();

$videoLeft = 'https://d8j0ntlcm91z4.cloudfront.net/user_39ca84eAE1ODL9hbR5VhoEj8tBf/hf_20260625_154433_532a85d3-dabf-4265-b8bd-19ac6af31842.mp4';
$videoRight = 'https://d8j0ntlcm91z4.cloudfront.net/user_39ca84eAE1ODL9hbR5VhoEj8tBf/hf_20260625_154401_a664f076-b971-4557-8728-40ef9ea4c49b.mp4';

$galleryProducts = array_slice($products, 0, 10);
$featuredProduct = $products[0] ?? null;
$viewHref = $featuredProduct ? '/product.php?slug=' . urlencode($featuredProduct['Slug']) : '/shop.php';

$jsProducts = [];
if (!empty($galleryProducts)) {
    foreach ($galleryProducts as $p) {
        $jsProducts[] = [
            'name' => $p['Name'] ?? '',
            'slug' => $p['Slug'] ?? '',
            'img'  => '/' . resolveProductImage($p['Image File'] ?? ''),
        ];
    }
} else {
    $fallbackImages = [
        'https://images.higgs.ai/?default=1&output=webp&url=https%3A%2F%2Fd8j0ntlcm91z4.cloudfront.net%2Fuser_38xzZboKViGWJOttwIXH07lWA1P%2Fhf_20260629_104530_521b2f85-c0f3-4d0e-9704-b578315b4cb9.png&w=1920&q=85',
        'https://images.higgs.ai/?default=1&output=webp&url=https%3A%2F%2Fd8j0ntlcm91z4.cloudfront.net%2Fuser_38xzZboKViGWJOttwIXH07lWA1P%2Fhf_20260629_103711_76ccdb8b-5043-4f47-9c54-4379713393ea.png&w=1920&q=85',
        'https://images.higgs.ai/?default=1&output=webp&url=https%3A%2F%2Fd8j0ntlcm91z4.cloudfront.net%2Fuser_38xzZboKViGWJOttwIXH07lWA1P%2Fhf_20260629_103728_394f6a1b-85e2-4386-a4f6-408472a0a5b7.png&w=1920&q=85',
        'https://images.higgs.ai/?default=1&output=webp&url=https%3A%2F%2Fd8j0ntlcm91z4.cloudfront.net%2Fuser_38xzZboKViGWJOttwIXH07lWA1P%2Fhf_20260629_103739_86743e0e-16a7-4bee-bf38-dd67985344dc.png&w=1920&q=85',
        'https://images.higgs.ai/?default=1&output=webp&url=https%3A%2F%2Fd8j0ntlcm91z4.cloudfront.net%2Fuser_38xzZboKViGWJOttwIXH07lWA1P%2Fhf_20260629_103748_b2215dc8-a3a7-470d-b19a-5b87fa7d0c37.png&w=1920&q=85',
        'https://images.higgs.ai/?default=1&output=webp&url=https%3A%2F%2Fd8j0ntlcm91z4.cloudfront.net%2Fuser_38xzZboKViGWJOttwIXH07lWA1P%2Fhf_20260629_103758_e919ce72-5c9d-4b87-9be6-d7647b34825c.png&w=1920&q=85',
        'https://images.higgs.ai/?default=1&output=webp&url=https%3A%2F%2Fd8j0ntlcm91z4.cloudfront.net%2Fuser_38xzZboKViGWJOttwIXH07lWA1P%2Fhf_20260629_103808_013583d0-3386-4547-9832-37c7d8edb3ac.png&w=1920&q=85',
        'https://images.higgs.ai/?default=1&output=webp&url=https%3A%2F%2Fd8j0ntlcm91z4.cloudfront.net%2Fuser_38xzZboKViGWJOttwIXH07lWA1P%2Fhf_20260629_103937_a0c49d0a-33eb-4ead-aea6-c1baf241acbc.png&w=1920&q=85',
        'https://images.higgs.ai/?default=1&output=webp&url=https%3A%2F%2Fd8j0ntlcm91z4.cloudfront.net%2Fuser_38xzZboKViGWJOttwIXH07lWA1P%2Fhf_20260629_103956_d18ed8fd-7b6f-4b86-91f9-20010fe38670.png&w=1920&q=85',
        'https://images.higgs.ai/?default=1&output=webp&url=https%3A%2F%2Fd8j0ntlcm91z4.cloudfront.net%2Fuser_38xzZboKViGWJOttwIXH07lWA1P%2Fhf_20260629_104034_ba5a9963-87ff-4008-a545-6bd686c088b5.png&w=1920&q=85',
    ];
    foreach ($fallbackImages as $idx => $imgUrl) {
        $jsProducts[] = [
            'name' => 'ARCHIVE ITEM ' . ($idx + 1),
            'slug' => '',
            'img'  => $imgUrl,
        ];
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= e(APP_NAME) ?> — <?= e(APP_TAGLINE) ?>">
  <link rel="shortcut icon" href="/static/images/favicon.png">
  <title><?= e($pageTitle) ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@500&display=swap" rel="stylesheet">
  <link href="/static/css/prmpt.css" rel="stylesheet">
</head>
<body>
  <div id="scroll-spacer">
    <!-- Custom Cursor (Desktop Only) -->
    <div id="custom-cursor" aria-hidden="true">
      <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="24" cy="24" r="22.75" stroke="#FFFFFF" stroke-width="2.5" />
        <path d="M17.5 19.5H30.5M24 15.5V32.5M19 25.5C21 24 23 21.5 24 19.5C25 21.5 27 24 29 25.5" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
      </svg>
    </div>

    <!-- Video Background -->
    <div id="main-canvas">
      <video id="video-left" src="<?= e($videoLeft) ?>" muted playsinline preload="auto"></video>
      <video id="video-right" src="<?= e($videoRight) ?>" muted playsinline preload="auto"></video>
    </div>

    <!-- Black Panel (Gallery) -->
    <div id="black-panel">
      <div id="black-panel-wrap">
        <div id="gallery-grid"></div>
      </div>
    </div>

    <!-- White Outro Overlay -->
    <div id="outro-overlay" aria-hidden="true"></div>

    <!-- Logo (Top Left) -->
    <a id="prmpt-logo" href="/" class="anim-logo">
      <span><?= e(APP_NAME) ?></span><span class="logo-reg">&reg;</span>
    </a>

    <!-- Caption (Below Logo) -->
    <p id="prmpt-caption" class="anim-caption"><?= e(APP_TAGLINE) ?></p>

    <!-- Header Navigation (Top Right) -->
    <nav id="prmpt-nav" class="anim-nav" aria-label="Main navigation">
      <a class="nav-about" href="/about.php">ABOUT</a>
      <div class="nav-right-group">
        <button id="menu-open-btn" class="nav-hamburger" type="button" aria-label="Open menu">
          <svg width="100%" height="100%" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 14H40" stroke="#FFFFFF" stroke-width="2.5" />
            <path d="M0 26H40" stroke="#FFFFFF" stroke-width="2.5" />
          </svg>
        </button>
        <a class="nav-cart" href="/cart.php">[ CART<?= $cartCount > 0 ? ' (' . (int)$cartCount . ')' : '' ?> ]</a>
      </div>
    </nav>

    <!-- Product Info (Bottom Right) -->
    <div id="outro-info" class="anim-info">
      <div class="info-top">
        <div class="circle-wrap">
          <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="20" cy="20" r="18.75" stroke="#FFFFFF" stroke-width="2.5" />
          </svg>
          <span id="circle-symbol">8</span>
        </div>
        <div class="info-label"><?= $featuredProduct ? e($featuredProduct['Name']) : 'ARCHIVE COLLECTION<br>"PROMPT"' ?></div>
      </div>
      <div class="info-price"><?= $featuredProduct ? '&#8377;' . e($featuredProduct['Price']) : '$97,33' ?></div>
    </div>

    <!-- "view" CTA Button (Bottom Right, Initially Hidden) -->
    <a id="outro-buy" href="<?= e($viewHref) ?>">
      <span>view</span>
    </a>

    <!-- Footer -->
    <footer id="outro-footer">
      <span><?= e(APP_NAME) ?> (R) 2026</span>
      <a href="/privacy-policy.php">PRIVACY POLICY</a>
    </footer>
  </div>

  <!-- Fullscreen Navigation Menu Overlay -->
  <div id="prmpt-menu-overlay" aria-hidden="true">
    <div class="menu-header">
      <span class="menu-brand"><?= e(APP_NAME) ?></span>
      <button id="menu-close-btn" class="menu-close" type="button">CLOSE [X]</button>
    </div>

    <div class="menu-links">
      <a href="/index.php">Home</a>
      <a href="/shop.php">Shop</a>
      <a href="/about.php">About</a>
      <a href="/contact.php">Contact</a>
      <a href="<?= $isAdmin ? '/admin/index.php' : '/login.php' ?>"><?= $isAdmin ? 'Admin Panel' : 'Account / Login' ?></a>
      <?php if ($isAdmin): ?>
        <a href="/logout.php">Logout</a>
      <?php endif; ?>
      <a href="/cart.php">Cart<?= $cartCount > 0 ? ' (' . (int)$cartCount . ')' : '' ?></a>
    </div>

    <div class="menu-policies">
      <a href="/refund-policy.php">Refund Policy</a>
      <a href="/shipping-policy.php">Shipping Policy</a>
      <a href="/cancellation-policy.php">Cancellation Policy</a>
      <a href="/payment-policy.php">Payment Policy</a>
      <a href="/privacy-policy.php">Privacy Policy</a>
      <a href="/terms.php">Terms</a>
      <a href="/grievance.php">Grievance</a>
      <a href="/contact-info.php">Contact Info</a>
    </div>
  </div>

  <noscript>
    <div class="noscript-grid">
      <?php if (empty($galleryProducts)): ?>
        <p>No thrift items available right now.</p>
      <?php else: ?>
        <?php foreach ($galleryProducts as $product): ?>
          <a class="noscript-card" href="/product.php?slug=<?= urlencode($product['Slug']) ?>">
            <img src="/<?= e(resolveProductImage($product['Image File'] ?? '')) ?>" alt="<?= e($product['Name']) ?>" loading="lazy">
            <p><?= e($product['Name']) ?> — &#8377;<?= e($product['Price']) ?></p>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </noscript>

  <script>
    window.PRMPT_PRODUCTS = <?= json_encode($jsProducts, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  </script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
  <script src="/static/js/prmpt.js" defer></script>
</body>
</html>

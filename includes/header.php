<?php
$pageTitle = $pageTitle ?? 'Açıkhavada — Şehrin görünen yüzü.';
$isAbout = $isAbout ?? false;
$isContact = $isContact ?? false;
$isBlog = $isBlog ?? false;
$pageDescription = $pageDescription ?? 'Markaları şehirlerin en görünür noktalarıyla buluşturan açıkhava medya çözümleri. Billboard, Digital OOH ve şehir medyası.';
$navigation = ['./#top' => 'Anasayfa', 'hakkimizda.php' => 'Hakkımızda', './#calismalar' => 'Çalışmalarımız', 'blog.php' => 'Blog', 'iletisim.php' => 'İletişim'];
$hasLogo = is_file(__DIR__ . '/../assets/images/logo.svg');
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111111">
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:type" content="website">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script defer src="assets/js/main.js"></script>
</head>
<body<?= $isAbout ? ' class="about-page"' : ($isContact ? ' class="contact-page-body"' : ($isBlog ? ' class="blog-page-body"' : '')) ?>>
<a class="skip-link" href="#main">İçeriğe geç</a>
<header class="site-header" data-tone="dark">
    <a class="brand" href="./#top" aria-label="Açıkhavada — ana sayfa">
        <?php if ($hasLogo): ?>
            <span class="brand-symbol" aria-hidden="true"><?php include __DIR__ . '/../assets/images/logo.svg'; ?></span>
        <?php endif; ?>
        <span>açıkhava<span class="brand-ending">da</span><span class="brand-dot">®</span></span>
    </a>
    <a class="panel-home" href="./#top">ANA SAYFA</a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-navigation" aria-label="Menüyü aç"><span></span><span></span></button>
    <nav id="main-navigation" aria-label="Ana menü">
        <?php foreach ($navigation as $id => $label): ?>
            <a href="<?= $id ?>"<?= (($isAbout && $id === 'hakkimizda.php') || ($isContact && $id === 'iletisim.php') || ($isBlog && $id === 'blog.php')) ? ' aria-current="page"' : '' ?>><?= $label ?><?= $id === 'iletisim.php' ? '<span aria-hidden="true"> ↗</span>' : '' ?></a>
        <?php endforeach; ?>
        <div class="panel-channels"><span>SOSYAL</span><p>INSTAGRAM <small>Yakında</small></p><p>LINKEDIN <small>Yakında</small></p></div>
        <span class="mobile-menu-note">Şehrin görünen yüzü.</span>
    </nav>
</header>

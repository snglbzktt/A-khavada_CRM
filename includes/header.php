<?php
$pageTitle = $pageTitle ?? 'Açıkhavada CRM | Açık hava reklamcılığı için CRM';
$isAbout = $isAbout ?? false;
$isContact = $isContact ?? false;
$isBlog = $isBlog ?? false;
$pageDescription = $pageDescription ?? 'Açık hava reklamcılığının tüm iş süreçlerini yapay zekâ destekli tek bir platformdan yönetin.';
$navigation = ['./#top' => 'Ana Sayfa', './#sistem-nasil-calisir' => 'Ürün', './#satis-dongusu' => 'Özellikler', './#kimler-icin' => 'Çözümler', 'hakkimizda.php' => 'Hakkımızda', 'blog.php' => 'Blog', 'iletisim.php' => 'İletişim'];
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FEF2DC">
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:type" content="website">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/crm.css">
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script defer src="assets/js/main.js"></script>
</head>
<body<?= $isAbout ? ' class="about-page"' : ($isContact ? ' class="contact-page-body"' : ($isBlog ? ' class="blog-page-body"' : '')) ?>>
<a class="skip-link" href="#main">İçeriğe geç</a>
<header class="site-header">
    <div class="crm-shell crm-header">
        <a class="brand" href="./#top" aria-label="Açıkhavada CRM ana sayfa">
            <span class="crm-brand-symbol" aria-hidden="true"></span>açıkhavada<span class="crm-brand-label">CRM</span>
        </a>
        <nav id="main-navigation" aria-label="Ana menü">
            <?php foreach ($navigation as $id => $label): ?>
                <a href="<?= $id ?>"<?= (($isAbout && $id === 'hakkimizda.php') || ($isContact && $id === 'iletisim.php') || ($isBlog && $id === 'blog.php')) ? ' aria-current="page"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
        </nav>
        <a class="crm-button crm-header-demo" href="./#demo-talebi">Demo Talep Et</a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-navigation" aria-label="Menüyü aç"><span></span><span></span></button>
    </div>
</header>

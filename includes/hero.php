<?php
require_once __DIR__ . '/digital-ad-screen.php';

// Coordinates are percentages of the original 1536 × 1024 image. Timings are in milliseconds.
$ads = [
    ['id' => 'AD-01', 'x' => 43.33, 'y' => 29, 'portraitX' => 36.7, 'portraitY' => 28, 'width' => 6.04, 'portraitWidth' => 5.62, 'aspectRatio' => '2 / 3', 'zIndex' => 2, 'images' => ['natura-bakim', 'noire-parfum', 'dershane', 'mira-atelier'], 'interval' => 2400, 'initialDelay' => 100, 'tablet' => true],
    ['id' => 'AD-02', 'x' => 35.52, 'y' => 47, 'width' => 14.36, 'portraitWidth' => 13.36, 'aspectRatio' => '16 / 9', 'zIndex' => 4, 'images' => ['terrahome-seramik', 'lavina', 'naturale', 'torku-lezzet'], 'interval' => 3000, 'initialDelay' => 163],
    ['id' => 'AD-03', 'x' => 32.83, 'y' => 24, 'portraitX' => 43.5, 'portraitY' => 29, 'width' => 7.64, 'portraitWidth' => 7.1, 'aspectRatio' => '1 / 1', 'zIndex' => 5, 'images' => ['doga-granola', 'sonora-audio', 'roast-root', 'pulse-ayakkabi'], 'interval' => 2550, 'initialDelay' => 226, 'tablet' => true, 'mobile' => true],
    ['id' => 'AD-04', 'x' => 23.58, 'y' => 23, 'portraitX' => 52.2, 'portraitY' => 22, 'width' => 6.84, 'portraitWidth' => 6.36, 'aspectRatio' => '2 / 3', 'zIndex' => 1, 'images' => ['luna-moda', 'natura-bakim', 'galata-canta', 'mira-atelier'], 'interval' => 3300, 'initialDelay' => 289, 'tablet' => true, 'mobile' => true, 'hideShort' => true],
    ['id' => 'AD-05', 'x' => 23.2, 'y' => 44, 'portraitX' => 46, 'portraitY' => 43, 'width' => 11.51, 'portraitWidth' => 10.71, 'aspectRatio' => '16 / 9', 'zIndex' => 6, 'images' => ['aurel-motors', 'vantage-saat', 'kahve-duragi', 'mavi-rota'], 'interval' => 2350, 'initialDelay' => 352, 'tablet' => true, 'mobile' => true],
    ['id' => 'AD-06', 'x' => 13.47, 'y' => 31, 'portraitX' => 62.4, 'portraitY' => 30, 'width' => 6.95, 'portraitWidth' => 6.47, 'aspectRatio' => '2 / 3', 'zIndex' => 3, 'images' => ['noire-parfum', 'mira-atelier', 'yatak', 'luna-moda'], 'interval' => 3500, 'initialDelay' => 415, 'tablet' => true],
    ['id' => 'AD-07', 'x' => 7.5, 'y' => 22, 'width' => 5.47, 'portraitWidth' => 5.09, 'aspectRatio' => '2 / 3', 'zIndex' => 0, 'images' => ['mira-atelier', 'luna-moda', 'natura-bakim', 'kahve'], 'interval' => 2650, 'initialDelay' => 478, 'hideShort' => true],
    ['id' => 'AD-08', 'x' => 7.73, 'y' => 50, 'width' => 14.14, 'portraitWidth' => 13.14, 'aspectRatio' => '16 / 9', 'zIndex' => 7, 'images' => ['naturepeak', 'mavi-rota', 'torku-lezzet', 'naturale'], 'interval' => 2900, 'initialDelay' => 541],
    ['id' => 'AD-09', 'x' => 7.04, 'y' => 65, 'width' => 9.01, 'portraitWidth' => 8.37, 'aspectRatio' => '1 / 1', 'zIndex' => 8, 'images' => ['sonora-audio', 'pulse-ayakkabi', 'doga-granola', 'roast-root'], 'interval' => 3150, 'initialDelay' => 604],
    ['id' => 'AD-10', 'x' => 24.31, 'y' => 67, 'width' => 20.98, 'portraitWidth' => 19.5, 'aspectRatio' => '16 / 9', 'zIndex' => 9, 'images' => ['tas-firin', 'kahve-duragi', 'vitalia', 'terrahome-seramik'], 'interval' => 2750, 'initialDelay' => 667],
    ['id' => 'AD-11', 'x' => 49.8, 'y' => 24, 'width' => 4.6, 'aspectRatio' => '1 / 1', 'zIndex' => 10, 'images' => ['roast-root', 'doga-granola', 'pulse-ayakkabi', 'sonora-audio'], 'interval' => 2850, 'initialDelay' => 745, 'hideShort' => true],
    ['id' => 'AD-12', 'x' => 46.35, 'y' => 66.5, 'width' => 8.5, 'aspectRatio' => '16 / 9', 'zIndex' => 11, 'images' => ['vitalia', 'lavina', 'vantage-saat', 'kahve-duragi'], 'interval' => 2450, 'initialDelay' => 810],
];
?>
<section class="hero crm-hero" id="top" data-nav-section="top" aria-labelledby="hero-title">
    <div class="crm-hero-scene" role="group" aria-label="Dijital reklam ekranları">
        <img class="crm-hero-city" src="assets/images/istanbul-hero.webp" srcset="assets/images/istanbul-hero-1056.webp 1056w, assets/images/istanbul-hero.webp 1536w" sizes="max(100vw, 150svh)" width="1536" height="1024" alt="" fetchpriority="high">
        <?php foreach ($ads as $ad) renderDigitalAdScreen($ad); ?>
    </div>


    <div class="crm-hero-inner crm-shell">
        <div class="crm-hero-copy">
            <p class="hero-kicker crm-kicker">AÇIK HAVA REKLAMCILIĞI İÇİN CRM</p>
            <h1 id="hero-title">
                <span class="text-mask"><span>BİR ŞEHİR,</span></span>
                <span class="text-mask crm-hero-outline"><span>BİNLERCE REKLAM,</span></span>
                <span class="text-mask"><span>TEK SİSTEM.</span></span>
            </h1>
            <p class="crm-hero-description">Açıkhava reklamcılığının tüm iş süreçlerini yapay zekâ destekli tek bir platformdan yönetin.</p>
            <div class="crm-hero-actions">
                <a class="crm-button" href="#demo-talebi">Demo Talep Et</a>
                <a class="crm-text-link" href="#sistem-nasil-calisir">Ürünü Keşfet</a>
            </div>
        </div>
    </div>
</section>

<script defer src="assets/js/digital-ad-screen.js"></script>

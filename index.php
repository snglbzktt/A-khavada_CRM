<?php
// Medya dosyaları eklendiğinde placeholder otomatik olarak görsele dönüşür.
$channels = [
    ['Billboard', 'Şehrin ana arterlerinde yüksek görünürlük.', 'billboard.jpg'],
    ['Megaboard', 'Büyük fikirler için büyük ölçekli yüzeyler.', 'megaboard.jpg'],
    ['CLP / Raket', 'Gündelik hayatın akışında, göz hizasında.', 'clp-raket.jpg'],
    ['Digital OOH', 'Şehrin ritmine uyum sağlayan dinamik iletişim.', 'digital-ooh.jpg'],
    ['LED Ekranlar', 'Günün her anında canlı, güçlü ve dikkat çekici.', 'led-ekranlar.jpg'],
    ['Özel Uygulamalar', 'Mekânı markanızın fikrine dönüştüren çözümler.', 'ozel-uygulamalar.jpg'],
];
$projects = [
    ['İstanbul', 'Billboard Campaign', '2026', 'istanbul.jpg'],
    ['Ankara', 'Digital Outdoor', '2026', 'ankara.jpg'],
    ['İzmir', 'City Media', '2026', 'izmir.jpg'],
];
function media(string $path, string $alt, string $label = 'IMAGE'): void {
    $safeAlt = htmlspecialchars($alt, ENT_QUOTES, 'UTF-8');
    echo '<div class="media-placeholder">';
    if (is_file(__DIR__ . '/' . $path)) {
        echo '<img src="' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8') . '" alt="' . $safeAlt . '" loading="lazy" width="1600" height="1000">';
    } else {
        echo '<span class="placeholder-label" role="img" aria-label="' . $safeAlt . ' — medya alanı">' . $label . '</span>';
    }
    echo '</div>';
}
require __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="hero" id="top" data-header-tone="dark" aria-labelledby="hero-title">
        <div class="hero-media">
            <video autoplay muted loop playsinline preload="metadata" aria-hidden="true">
                <?php if (is_file(__DIR__ . '/assets/videos/hero.mp4')): ?>
                    <source src="assets/videos/hero.mp4" type="video/mp4">
                <?php endif; ?>
            </video>
        </div>
        <div class="hero-kicker"><span class="status-dot"></span> AÇIKHAVA. GERÇEK ETKİ.</div>
        <div class="hero-bottom">
            <h1 id="hero-title"><span class="text-mask"><span>Şehrin</span></span><span class="text-mask"><span>Görünen Yüzü<span class="red">.</span></span></span></h1>
            <a class="scroll-link" href="#intro"><span>KEŞFET</span><span class="long-arrow" aria-hidden="true">↓</span></a>
        </div>
        <button class="motion-toggle" type="button" aria-pressed="false" hidden>Hareketi durdur <span aria-hidden="true">Ⅱ</span></button>
    </section>

    <section class="intro section-pad" id="intro" data-header-tone="light">
        <h2 class="display reveal">Şehri<br>markalarla<br>buluşturuyoruz<span class="red">.</span></h2>
        <div class="intro-meta reveal"><p class="eyebrow">01 / AÇIKHAVADA</p><div><p class="body-large">Markaları şehirlerin en görünür noktalarıyla buluşturan, yüksek etkili açıkhava medya çözümleri üretiyoruz.</p><p class="muted">Hayatın aktığı yerde. Her gün, yeniden.</p></div></div>
    </section>

    <figure class="full-media media-reveal" data-header-tone="light">
        <?php media('assets/images/sehir.jpg', 'Şehir ve açıkhava medyası', 'VIDEO / IMAGE'); ?>
        <figcaption><span>ŞEHİR BİR İLETİŞİM ALANI.</span><span>HER YERDE BİR OLASILIK.</span></figcaption>
    </figure>

    <section class="channels section-pad" id="mecralar" data-header-tone="light" aria-labelledby="channels-title">
        <div class="section-heading reveal"><p class="eyebrow">02 / MECRALAR</p><span class="eyebrow">6 FARKLI YÜZEY. SINIRSIZ OLASILIK.</span></div>
        <h2 class="display reveal" id="channels-title">Şehrin<br>her noktasında.</h2>
        <div class="editorial-projects">
            <?php foreach ($channels as $i => [$title, $description, $file]): ?>
                <article class="project-item channel-<?= $i + 1 ?>">
                    <div class="project-media media-reveal"><?php media('assets/images/mecralar/' . $file, $title); ?></div>
                    <div class="project-info reveal"><span class="project-index"><?= sprintf('%02d', $i + 1) ?></span><h3><?= $title ?></h3><p><?= $description ?></p></div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="statement" data-header-tone="red" aria-labelledby="statement-title">
        <p class="eyebrow">BİZİM ALANIMIZ, HAYATIN İÇİ.</p>
        <h2 id="statement-title"><span>SOKAK.</span><span>HAREKET.</span><span>GÖRÜNÜRLÜK.</span></h2>
        <div class="statement-bottom"><span>AÇIKHAVADA</span><span aria-hidden="true">↗</span><span>ETKİSİ BÜYÜK.</span></div>
    </section>

    <section class="selected section-pad" id="projeler" data-header-tone="light" aria-labelledby="work-title">
        <div class="section-heading reveal"><p class="eyebrow">03 / SEÇİLİ İŞLER</p><span class="eyebrow">2026</span></div>
        <h2 class="display reveal" id="work-title">Şehirde<br>iz bırakanlar.</h2>
        <p class="sample-note">Örnek proje alanları — gerçek çalışmalar yakında.</p>
        <?php foreach ($projects as $i => [$city, $type, $year, $file]): ?>
            <figure class="work-item">
                <div class="project-media media-reveal"><?php media('assets/images/projeler/' . $file, $city . ' — ' . $type); ?></div>
                <figcaption class="work-info"><span class="project-index"><?= sprintf('%02d', $i + 1) ?></span><h3><?= $city ?></h3><span><?= $type ?></span><span><?= $year ?></span></figcaption>
            </figure>
        <?php endforeach; ?>
    </section>

    <section class="marquee" data-header-tone="dark" aria-label="Açıkhava, Billboard, Digital OOH, City Media">
        <div class="marquee-track" aria-hidden="true"><?php for ($i = 0; $i < 2; $i++): ?><span>AÇIKHAVA <b>↗</b> BILLBOARD — DIGITAL OOH — CITY MEDIA —&nbsp;</span><?php endfor; ?></div>
    </section>

    <section class="about section-pad" id="hakkimizda" data-header-tone="light">
        <p class="eyebrow reveal">04 / YAKLAŞIMIMIZ</p>
        <h2 class="display reveal">Doğru yer.<br>Doğru zaman.<br>Maksimum<br class="mobile-break"> görünürlük.</h2>
        <div class="intro-meta reveal"><span class="eyebrow">ŞEHRİ TANIYORUZ.</span><div><p class="body-large">Her şehrin bir ritmi, her markanın bir hikâyesi var. İkisini doğru noktada buluşturuyor; fikirleri hayatın bir parçası haline getiriyoruz.</p><details class="about-details"><summary>Bizi Tanıyın <span aria-hidden="true">↗</span></summary><p>Lokasyon seçiminden mecra planlamasına, üretimden uygulamaya kadar markanızın açıkhavadaki yolculuğunu bir bütün olarak ele alıyoruz. Odağımız, doğru mesajı doğru yerde görünür kılmak.</p></details></div></div>
    </section>

    <section class="contact section-pad" id="iletisim" data-header-tone="light">
        <div class="section-heading"><p class="eyebrow">05 / YENİ BİR BAŞLANGIÇ</p><span aria-hidden="true">↙</span></div>
        <h2 class="display reveal">BİRLİKTE<br><span class="red">GÖRÜNÜR</span><br>OLALIM.</h2>
        <a class="email-link" href="mailto:hello@acikhavada.com">hello@acikhavada.com <span aria-hidden="true">↗</span></a>
        <div class="contact-meta"><div><p class="eyebrow">TELEFON</p><p>Yakında paylaşılacak.</p></div><div><p class="eyebrow">ADRES</p><p>Yakında paylaşılacak.</p></div><div><p class="eyebrow">SOSYAL</p><p>Instagram / LinkedIn <span class="muted">— yakında</span></p></div></div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="hero" id="top" data-nav-section="top" data-header-tone="dark" aria-labelledby="hero-title">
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
            <a class="scroll-link" href="hakkimizda.php"><span>KEŞFET</span><span class="long-arrow" aria-hidden="true">↓</span></a>
        </div>
        <button class="motion-toggle" type="button" aria-pressed="false" hidden>Hareketi durdur <span aria-hidden="true">Ⅱ</span></button>
    </section>

<section class="intro section-pad" id="intro" data-nav-section="top" data-header-tone="light">
        <h2 class="display reveal">Şehri<br>markalarla<br>buluşturuyoruz<span class="red">.</span></h2>
        <div class="intro-meta reveal"><p class="eyebrow">AÇIKHAVADA</p><div><p class="body-large">Markaları şehirlerin en görünür noktalarıyla buluşturan, yüksek etkili açıkhava medya çözümleri üretiyoruz.</p><p class="muted">Hayatın aktığı yerde. Her gün, yeniden.</p></div></div>
    </section>

    <figure class="full-media media-reveal" data-header-tone="light">
        <video class="cityscape-video" autoplay muted loop playsinline preload="metadata" poster="assets/videos/istanbul-cityscape-poster.jpg" width="1280" height="720" aria-label="İstanbul ve açıkhava medyası filmi">
            <source src="assets/videos/istanbul-cityscape.mp4" type="video/mp4">
            Tarayıcınız video oynatmayı desteklemiyor. <a href="assets/videos/istanbul-cityscape.mp4">Videoyu açın.</a>
        </video>
        <figcaption><span>ŞEHİR BİR İLETİŞİM ALANI.</span><span>HER YERDE BİR OLASILIK.</span></figcaption>
    </figure>

    <section class="channels section-pad" id="calismalar" data-nav-section="calismalar" data-header-tone="light" aria-labelledby="channels-title">
        <div class="section-heading reveal"><p class="eyebrow">03 / ÇALIŞMALARIMIZ</p><span class="eyebrow">ŞEHRİN İÇİNDE. HAYATIN AKIŞINDA.</span></div>
        <h2 class="display reveal" id="channels-title">Şehrin<br>her noktasında.</h2>

        <article class="pepsi-project" aria-labelledby="pepsi-title">
            <div class="pepsi-video media-reveal">
                <video autoplay muted loop playsinline preload="metadata" poster="assets/videos/pepsi-poster.jpg" aria-label="Pepsi açıkhava reklam filmi">
                    <source src="assets/videos/pepsi-billboard.mp4" type="video/mp4">
                    Tarayıcınız video oynatmayı desteklemiyor. <a href="assets/videos/pepsi-billboard.mp4">Videoyu açın.</a>
                </video>
            </div>
            <div class="pepsi-copy reveal">
                <p class="eyebrow">PEPSI / AÇIKHAVA</p>
                <h3 id="pepsi-title">Şehrin ritmine<br>Pepsi enerjisi.</h3>
                <p>Pepsi’nin ikonik mavisi, şehrin hareketiyle buluşuyor. Işık, hareket ve ferahlık hissini bir araya getiren bu açıkhava filmi, markanın enerjisini sokağa taşıyor.</p>
                <span class="eyebrow">BILLBOARD · REKLAM FİLMİ</span>
            </div>
        </article>

        <article class="pepsi-project flo-project" aria-labelledby="flo-title">
            <div class="pepsi-copy reveal">
                <p class="eyebrow">FLO / AÇIKHAVA</p>
                <h3 id="flo-title">Şehrin her adımında<br>FLO.</h3>
                <p>FLO’nun enerjisi, şehrin akışına eşlik ediyor. İstanbul silueti ve hareketli yollarla buluşan bu billboard filmi, günlük yaşamın içindeki her adımı markanın dünyasına taşıyor.</p>
                <span class="eyebrow">BILLBOARD · REKLAM FİLMİ</span>
            </div>
            <div class="pepsi-video media-reveal">
                <video autoplay muted loop playsinline preload="metadata" poster="assets/videos/flo-poster.jpg" aria-label="FLO açıkhava reklam filmi">
                    <source src="assets/videos/flo-billboard.mp4" type="video/mp4">
                    Tarayıcınız video oynatmayı desteklemiyor. <a href="assets/videos/flo-billboard.mp4">Videoyu açın.</a>
                </video>
            </div>
        </article>

        <article class="pepsi-project lg-project" aria-labelledby="lg-title">
            <div class="pepsi-video media-reveal">
                <video autoplay muted loop playsinline preload="metadata" poster="assets/videos/lg-poster.jpg" aria-label="LG açıkhava reklam filmi">
                    <source src="assets/videos/lg-billboard.mp4" type="video/mp4">
                    Tarayıcınız video oynatmayı desteklemiyor. <a href="assets/videos/lg-billboard.mp4">Videoyu açın.</a>
                </video>
            </div>
            <div class="pepsi-copy reveal">
                <p class="eyebrow">LG / AÇIKHAVA</p>
                <h3 id="lg-title">İstanbul’a daha<br>parlak bir bakış.</h3>
                <p>LG’nin ekran dünyası, İstanbul’un gün batımıyla buluşuyor. Galata silueti ve şehrin hareketiyle bütünleşen bu açıkhava filmi, ışığı ve renkleri büyük ölçekli bir billboard deneyimine taşıyor.</p>
                <span class="eyebrow">BILLBOARD · REKLAM FİLMİ</span>
            </div>
        </article>

        <article class="pepsi-project lcw-project" aria-labelledby="lcw-title">
            <div class="pepsi-copy reveal">
                <p class="eyebrow">LC WAIKIKI / AÇIKHAVA</p>
                <h3 id="lcw-title">Hayatın her anında,<br>şehrin içinde.</h3>
                <p>LC Waikiki’nin günlük yaşamdan ilham alan dünyası, İstanbul’un sokaklarıyla buluşuyor. Tarihi siluet boyunca uzanan açıkhava yüzeyleri, stilin ve şehrin hareketini aynı hikâyede bir araya getiriyor.</p>
                <span class="eyebrow">BILLBOARD · REKLAM FİLMİ</span>
            </div>
            <div class="pepsi-video media-reveal">
                <video autoplay muted loop playsinline preload="metadata" poster="assets/videos/lc-waikiki-poster.jpg" aria-label="LC Waikiki açıkhava reklam filmi">
                    <source src="assets/videos/lc-waikiki-billboard.mp4" type="video/mp4">
                    Tarayıcınız video oynatmayı desteklemiyor. <a href="assets/videos/lc-waikiki-billboard.mp4">Videoyu açın.</a>
                </video>
            </div>
        </article>

        <article class="pepsi-project vodafone-project" aria-labelledby="vodafone-title">
            <div class="pepsi-video media-reveal">
                <video autoplay muted loop playsinline preload="metadata" poster="assets/videos/vodafone-poster.jpg" aria-label="Vodafone açıkhava reklam filmi">
                    <source src="assets/videos/vodafone-billboard.mp4" type="video/mp4">
                    Tarayıcınız video oynatmayı desteklemiyor. <a href="assets/videos/vodafone-billboard.mp4">Videoyu açın.</a>
                </video>
            </div>
            <div class="pepsi-copy reveal">
                <p class="eyebrow">VODAFONE / AÇIKHAVA</p>
                <h3 id="vodafone-title">Şehrin akışında,<br>hayatla bağlantıda.</h3>
                <p>Vodafone’un kırmızısı, İstanbul’un günlük yolculuklarına eşlik ediyor. İstasyonun hareketi ve şehir manzarasıyla buluşan ışıklı reklam panosu, markanın bağlantı dünyasını hayatın aktığı yere taşıyor.</p>
                <span class="eyebrow">METRO · IŞIKLI PANO · REKLAM FİLMİ</span>
            </div>
        </article>

        <article class="pepsi-project toyota-project" aria-labelledby="toyota-title">
            <div class="pepsi-copy reveal">
                <p class="eyebrow">TOYOTA / AÇIKHAVA</p>
                <h3 id="toyota-title">Şehirle birlikte,<br>daima ileri.</h3>
                <p>Toyota’nın hareket dünyası, İstanbul’un akşam ritmiyle buluşuyor. Şehrin siluetine eşlik eden büyük ölçekli reklam yüzeyi, otomobilin güçlü duruşunu ışık ve hareketle bir araya getiriyor.</p>
                <span class="eyebrow">BILLBOARD · REKLAM FİLMİ</span>
            </div>
            <div class="pepsi-video media-reveal">
                <video autoplay muted loop playsinline preload="metadata" poster="assets/videos/toyota-poster.jpg" aria-label="Toyota açıkhava reklam filmi">
                    <source src="assets/videos/toyota-billboard.mp4" type="video/mp4">
                    Tarayıcınız video oynatmayı desteklemiyor. <a href="assets/videos/toyota-billboard.mp4">Videoyu açın.</a>
                </video>
            </div>
        </article>

    </section>

    <section class="statement" data-header-tone="red" aria-labelledby="statement-title">
        <p class="eyebrow">BİZİM ALANIMIZ, HAYATIN İÇİ.</p>
        <h2 id="statement-title"><span>SOKAK.</span><span>HAREKET.</span><span>GÖRÜNÜRLÜK.</span></h2>
        <div class="statement-bottom"><span>AÇIKHAVADA</span><span aria-hidden="true">↗</span><span>ETKİSİ BÜYÜK.</span></div>
    </section>

<section class="marquee brand-marquee" id="markalar" data-header-tone="dark" aria-label="Markalar">
        <button class="brand-marquee-toggle" type="button" aria-pressed="false" aria-label="Logo akışını durdur">Durdur <span aria-hidden="true">Ⅱ</span></button>
        <div class="marquee-track">
            <ul class="brand-marquee-group">
                <li class="brand-marquee-item brand-flo"><img class="brand-logo" src="assets/images/brands/flo.svg" alt="FLO" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-lcw"><img class="brand-logo brand-logo--light" src="assets/images/brands/lcw.svg" alt="LC Waikiki" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-enpara"><img class="brand-logo" src="assets/images/brands/enpara-display.svg" alt="Enpara.com" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-pepsi"><img class="brand-logo brand-logo--compact" src="assets/images/brands/pepsi.svg" alt="Pepsi" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-loreal"><img class="brand-logo brand-logo--light" src="assets/images/brands/loreal.svg" alt="L’Oréal" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-bilfen"><img class="brand-logo brand-logo--compact" src="assets/images/brands/bilfen.png" alt="Bilfen" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-turkcell"><img class="brand-logo brand-logo--compact" src="assets/images/brands/turkcell-display.svg" alt="Turkcell" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-vodafone"><img class="brand-logo" src="assets/images/brands/vodafone.svg" alt="Vodafone" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-ikea"><img class="brand-logo" src="assets/images/brands/ikea.svg" alt="IKEA" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-colins"><img class="brand-logo brand-logo--light" src="assets/images/brands/colins-display.svg" alt="Colin’s" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-lg"><img class="brand-logo brand-logo--light" src="assets/images/brands/lg.svg" alt="LG" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-finish"><img class="brand-logo" src="assets/images/brands/finish-display.svg" alt="Finish" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-toyota"><img class="brand-logo" src="assets/images/brands/toyota.svg" alt="Toyota" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-got"><img class="brand-logo" src="assets/images/brands/got-display.svg" alt="HBO / Game of Thrones" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-acibadem"><img class="brand-logo" src="assets/images/brands/acibadem.png" alt="Acıbadem" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-snickers"><img class="brand-logo" src="assets/images/brands/snickers.svg" alt="Snickers" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-lays"><img class="brand-logo brand-logo--compact" src="assets/images/brands/lays.png" alt="Lay’s" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-ariel"><img class="brand-logo brand-logo--compact" src="assets/images/brands/ariel-display.svg" alt="Ariel" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-mercedes"><img class="brand-logo brand-logo--light brand-logo--compact" src="assets/images/brands/mercedes.svg" alt="Mercedes-Benz" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-sarar"><img class="brand-logo brand-logo--light brand-logo--compact" src="assets/images/brands/sarar-display.svg" alt="Sarar" width="180" height="80" decoding="async"></li>
            </ul>
            <ul class="brand-marquee-group" aria-hidden="true">
                <li class="brand-marquee-item brand-flo"><img class="brand-logo" src="assets/images/brands/flo.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-lcw"><img class="brand-logo brand-logo--light" src="assets/images/brands/lcw.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-enpara"><img class="brand-logo" src="assets/images/brands/enpara-display.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-pepsi"><img class="brand-logo brand-logo--compact" src="assets/images/brands/pepsi.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-loreal"><img class="brand-logo brand-logo--light" src="assets/images/brands/loreal.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-bilfen"><img class="brand-logo brand-logo--compact" src="assets/images/brands/bilfen.png" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-turkcell"><img class="brand-logo brand-logo--compact" src="assets/images/brands/turkcell-display.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-vodafone"><img class="brand-logo" src="assets/images/brands/vodafone.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-ikea"><img class="brand-logo" src="assets/images/brands/ikea.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-colins"><img class="brand-logo brand-logo--light" src="assets/images/brands/colins-display.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-lg"><img class="brand-logo brand-logo--light" src="assets/images/brands/lg.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-finish"><img class="brand-logo" src="assets/images/brands/finish-display.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-toyota"><img class="brand-logo" src="assets/images/brands/toyota.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-got"><img class="brand-logo" src="assets/images/brands/got-display.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-acibadem"><img class="brand-logo" src="assets/images/brands/acibadem.png" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-snickers"><img class="brand-logo" src="assets/images/brands/snickers.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-lays"><img class="brand-logo brand-logo--compact" src="assets/images/brands/lays.png" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-ariel"><img class="brand-logo brand-logo--compact" src="assets/images/brands/ariel-display.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-mercedes"><img class="brand-logo brand-logo--light brand-logo--compact" src="assets/images/brands/mercedes.svg" alt="" width="180" height="80" decoding="async"></li>
                <li class="brand-marquee-item brand-sarar"><img class="brand-logo brand-logo--light brand-logo--compact" src="assets/images/brands/sarar-display.svg" alt="" width="180" height="80" decoding="async"></li>
            </ul>
        </div>
    </section>

<section class="contact section-pad" id="iletisim" data-nav-section="iletisim" data-header-tone="light">
        <div class="section-heading"><p class="eyebrow">04 / İLETİŞİM</p><span aria-hidden="true">↙</span></div>
        <h2 class="display reveal"><span class="contact-parallax-line">BİRLİKTE</span> <span class="contact-parallax-line red">GÖRÜNÜR</span> <span class="contact-parallax-line">OLALIM.</span></h2>
        <a class="email-link" href="mailto:iletisim@acikhavada.com">iletisim@acikhavada.com <span aria-hidden="true">↗</span></a>
        <a class="contact-home-link" href="iletisim.php">İletişim sayfasına git <span aria-hidden="true">↗</span></a>
        <div class="contact-meta"><div><p class="eyebrow">TELEFON</p><p><a href="tel:05444520571">0544 452 05 71</a></p></div><div><p class="eyebrow">ADRES</p><p>İ.Ü. Entertech Teknokent<br>Sarıgül Sok. No:35/3/24<br>Avcılar / İstanbul</p></div><div><p class="eyebrow">SOSYAL</p><p>Instagram / LinkedIn <span class="muted">— yakında</span></p></div></div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

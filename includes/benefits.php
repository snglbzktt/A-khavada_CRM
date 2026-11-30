<?php
$benefits = [
    ['central', 'Tüm süreçler tek merkezde', 'Dağınık dosyalar ve farklı sistemler yerine bütün iş süreçlerinizi tek platformdan yönetin.', 'M3 4h18v12H3z M12 16v4m-4 0h8 M7 8h10m-10 4h6'],
    ['time', 'Zaman kazanın', 'Tekrarlayan işlemleri azaltın, iş süreçlerinizi hızlandırın ve zamanınızı daha verimli kullanın.', 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0z M12 6v6l4 2'],
    ['sales', 'Satış verimliliği', 'Satış fırsatlarınızı daha etkin yönetin ve satış süreçlerinizi kolaylaştırın.', 'M3 19h18 M5 15l5-5 4 3 6-8 M15 5h5v5'],
    ['team', 'Güçlü ekip iletişimi', 'Ekipleriniz arasındaki bilgi akışını güçlendirin ve koordinasyonu artırın.', 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M22 21v-2a4 4 0 0 0-3-4 M13 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0z M17 3a4 4 0 0 1 0 8'],
    ['visibility', 'Tam görünürlük', 'İş süreçlerinizi bütüncül olarak takip edin ve ihtiyaç duyduğunuz bilgilere kolayca ulaşın.', 'M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z'],
];
?>
<section class="crm-benefits" id="neden-crm" aria-labelledby="crm-benefits-title">
    <div class="crm-shell">
        <div class="crm-benefits-heading">
            <p class="crm-kicker">NEDEN AÇIKHAVADA CRM?</p>
            <h2 id="crm-benefits-title">Daha az karmaşa. <span>Daha fazla kontrol.</span></h2>
            <p>Açıkhava reklamcılığının tüm süreçlerini tek platformda birleştirerek işinizi daha verimli, düzenli ve kontrollü yönetin.</p>
        </div>
        <div class="crm-benefits-grid">
            <?php foreach ($benefits as $index => [$variant, $title, $description, $icon]): ?>
                <article class="crm-benefit crm-benefit--<?= $variant ?>" style="--benefit-order:<?= $index ?>">
                    <div class="crm-benefit-copy">
                        <svg viewBox="0 0 24 24" width="32" height="32" aria-hidden="true"><path d="<?= $icon ?>"/></svg>
                        <h3><?= $title ?></h3>
                        <p><?= $description ?></p>
                    </div>
                    <?php if ($variant === 'central'): ?>
                        <figure class="crm-benefit-screen">
                            <img src="assets/images/crm-overview/campaign.webp" width="1673" height="940"
                                alt="Açıkhavada CRM kampanya takvimi ve rezervasyon ekranı" loading="lazy" decoding="async">
                            <figcaption>Örnek arayüz</figcaption>
                        </figure>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<script defer src="assets/js/benefits.js"></script>

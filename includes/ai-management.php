<?php
$aiFeatures = [
    ['Akıllı Reklam Alanı Önerileri', 'Kampanya ihtiyaçlarına uygun reklam alanlarının belirlenmesini destekleyin.', 'M12 22s6-5 6-11a6 6 0 1 0-12 0c0 6 6 11 6 11z M14 11a2 2 0 1 1-4 0 2 2 0 0 1 4 0z'],
    ['Satış Fırsatlarının Analizi', 'Satış verilerini değerlendirerek yeni fırsatları keşfedin.', 'M3 19h18 M5 15l5-5 4 3 6-8 M15 5h5v5'],
    ['Kampanya Performans Analizi', 'Kampanya sonuçlarını analiz ederek performansınızı değerlendirin.', 'M3 3v18h18 M7 16v-3m5 3V8m5 8V5'],
    ['Veri Odaklı Karar Desteği', 'İş süreçlerinizde veriye dayalı kararlar alın.', 'M12 3l8 4v5c0 5-4 8-8 10-4-2-8-5-8-10V7z M8 12l3 3 5-6'],
];
?>
<section class="crm-ai" id="yapay-zeka" aria-labelledby="crm-ai-title">
    <div class="crm-ai-copy">
        <div class="crm-ai-intro">
            <p class="crm-kicker">YAPAY ZEKÂ DESTEKLİ YÖNETİM</p>
            <h2 id="crm-ai-title">Şehrin verisini, <span>işinizin gücüne dönüştürün.</span></h2>
            <p>Yapay zekâ destekli analizlerle açıkhava reklamcılığında verilerinizi anlamlandırın, yeni fırsatları keşfedin ve daha bilinçli kararlar alın.</p>
        </div>
        <ul class="crm-ai-features">
            <?php foreach ($aiFeatures as $index => [$title, $description, $path]): ?>
                <li style="--ai-step:<?= $index ?>">
                    <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path d="<?= $path ?>"/></svg>
                    <div><h3><?= $title ?></h3><p><?= $description ?></p></div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="crm-ai-media">
        <img src="assets/images/crm-ai/istanbul-ai.webp"
            srcset="assets/images/crm-ai/istanbul-ai-mobile.webp 960w, assets/images/crm-ai/istanbul-ai.webp 1828w"
            sizes="(max-width: 850px) 100vw, 60vw"
            width="1828" height="860" alt="İstanbul gece manzarasında turuncu Açıkhavada CRM ve yapay zekâ reklam ekranları"
            loading="lazy" decoding="async">
    </div>
</section>
<script defer src="assets/js/ai-management.js"></script>

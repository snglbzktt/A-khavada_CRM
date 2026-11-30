<?php
$slides = [
    ['reporting.webp', 1672, 941, 'Raporlama ve analiz', 'Satışları, kampanyaları ve envanter doluluğunu tek ekranda takip edin.'],
    ['campaign-analysis.webp', 1635, 962, 'Kampanya performansı', 'Kampanya sonuçlarını karşılaştırın ve satış detaylarını inceleyin.'],
    ['revenue-analysis.webp', 1635, 962, 'Gelir ve dönem karşılaştırması', 'Gelirin reklam alanlarına göre dağılımını görün ve dönemler arasındaki değişimi karşılaştırın.'],
];
?>
<section class="crm-system-tour crm-shell" id="sistem-nasil-calisir" data-nav-section="sistem-nasil-calisir" aria-labelledby="crm-system-tour-title">
    <p class="crm-kicker">Sistem Nasıl Çalışır?</p>
    <h2 id="crm-system-tour-title">Açıkhava reklamcılığında yönetimin yeni standardı.</h2>

    <div class="crm-system-slider">
        <button class="crm-system-arrow" type="button" data-step="-1" aria-label="Önceki ekran" aria-controls="crm-system-slides" aria-disabled="true">
            <svg viewBox="0 0 32 32" width="32" height="32" aria-hidden="true"><path d="M26 16H6m8-8-8 8 8 8"/></svg>
        </button>

        <div class="crm-system-viewport">
            <div class="crm-system-track" id="crm-system-slides">
                <?php foreach ($slides as $index => [$image, $width, $height, $title, $description]): ?>
                    <figure class="crm-system-slide"<?= $index ? ' inert aria-hidden="true"' : '' ?>>
                        <div class="crm-system-media">
                            <img src="assets/images/crm-system/<?= $image ?>" width="<?= $width ?>" height="<?= $height ?>" alt="<?= $title ?> örnek ekranı" loading="lazy" decoding="async">
                        </div>
                        <figcaption>
                            <h3><?= $title ?></h3>
                            <p><?= $description ?></p>
                        </figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        </div>

        <button class="crm-system-arrow" type="button" data-step="1" aria-label="Sonraki ekran" aria-controls="crm-system-slides">
            <svg viewBox="0 0 32 32" width="32" height="32" aria-hidden="true"><path d="M6 16h20m-8-8 8 8-8 8"/></svg>
        </button>
        <span class="crm-system-status" role="status" aria-atomic="true"></span>
    </div>
</section>
<script defer src="assets/js/system-tour.js"></script>

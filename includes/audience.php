<?php
$audiences = [
    ['agencies', 'Reklam Ajansları', 'Ofiste reklam tasarımları üzerinde çalışan ekip', 'Müşterilerinizi, tekliflerinizi ve reklam kampanyalarınızı tek platformdan yönetin.'],
    ['media-owners', 'Medya Sahipleri', 'Şehirdeki billboardlar ve dijital reklam ekranları', 'Reklam envanterinizi, müsaitlik durumlarını, rezervasyonlarınızı ve satışlarınızı yönetin.'],
    ['media-planners', 'Medya Planlama Firmaları', 'Dijital şehir haritasında reklam alanlarını inceleyen ekip', 'Doğru reklam alanlarını seçin, kampanyalarınızı planlayın ve sonuçlarını değerlendirin.'],
];
?>
<section class="crm-audience" id="kimler-icin" data-nav-section="kimler-icin" aria-labelledby="crm-audience-title">
    <div class="crm-shell">
        <div class="crm-audience-heading">
            <p class="crm-kicker">KİMLER İÇİN?</p>
            <h2 id="crm-audience-title">Açıkhavanın her paydaşı için <span>tek platform.</span></h2>
            <p>İşletmenizin ihtiyaçlarına uygun, açıkhava reklamcılığına özel yönetim çözümleri.</p>
        </div>
        <div class="crm-audience-grid">
            <?php foreach ($audiences as [$image, $title, $alt, $description]): ?>
                <article class="crm-audience-item">
                    <div class="crm-audience-photo">
                        <img src="assets/images/crm-audience/<?= $image ?>-480.webp"
                            srcset="assets/images/crm-audience/<?= $image ?>-480.webp 480w, assets/images/crm-audience/<?= $image ?>-960.webp 960w"
                            sizes="(max-width: 640px) 92vw, 30vw"
                            width="960" height="1280" alt="<?= $alt ?>" loading="lazy" decoding="async">
                    </div>
                    <h3><?= $title ?></h3>
                    <p><?= $description ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

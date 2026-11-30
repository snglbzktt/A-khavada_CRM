<?php
$salesSteps = [
    ['Reklam Envanteri', 'Reklam alanlarını konum, mecra tipi ve müsaitlik durumuna göre karşılaştırın. Satışa uygun alanları seçip teklif hazırlığına aktarın.', 'M3 4h18v12H3z M8 21h8m-4-5v5'],
    ['Müşteri Yönetimi', 'Müşterinin ihtiyaçlarını, görüşme geçmişini ve taleplerini tek kayıtta tutun. Her görüşmeden sonra sonraki adımı planlayın.', 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M22 21v-2a4 4 0 0 0-3-4 M13 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0z M17 3a4 4 0 0 1 0 8'],
    ['Satış Yönetimi', 'Satış fırsatlarını aşamalarına göre izleyin. Öncelikli fırsatları belirleyip görüşmeden anlaşmaya kadar ilerlemeyi takip edin.', 'M3 19h18 M5 15l5-5 4 3 6-8 M15 5h5v5'],
    ['Teklif Yönetimi', 'Reklam alanlarını, yayın tarihlerini ve fiyatları bir araya getirerek müşteriye özel teklif hazırlayın. Teklifin durumunu takip edin.', 'M6 3h8l4 4v14H6z M14 3v5h4 M9 12h6m-6 4h6'],
    ['Rezervasyon', 'Seçilen reklam alanlarının tarih bazında müsaitliğini kontrol edin. Uygun alanları kampanya takviminde rezerve edin.', 'M4 6h16v14H4z M8 3v6m8-6v6M4 10h16 M9 15l2 2 4-4'],
    ['Kampanya Yönetimi', 'Kampanyanın hangi alanlarda, hangi tarihlerde yayınlanacağını planlayın. Hazırlık ve yayın takvimini tek yerden takip edin.', 'M3 9v6h5l10 4V5L8 9H3z M8 15l2 5 m11-9h2m-2 4h2'],
    ['Operasyon Yönetimi', 'Reklamın kurulumu, yayın başlangıcı ve saha görevlerini izleyin. Tamamlanan işleri ve bekleyen görevleri birlikte görün.', 'M8 5H5v16h14V5h-3 M9 3h6v5H9z M8 13l2 2 4-4m-6 7h8'],
    ['Performans Takibi', 'Kampanya hedeflerini gerçekleşen sonuçlarla karşılaştırın. Hangi reklam alanlarının daha iyi performans verdiğini inceleyin.', 'M3 3v18h18 M7 16v-3m5 3V8m5 8V5'],
    ['Raporlama ve Analiz', 'Satış ve kampanya sonuçlarını dönem, müşteri veya mecra bazında analiz edin. Sonraki planlamada kullanmak için sonuçları raporlayın.', 'M11 3a9 9 0 1 0 10 10H11z M14 3v7h7a8 8 0 0 0-7-7z'],
];
?>
<div class="crm-sales-cycle" id="satis-dongusu" data-nav-section="satis-dongusu">
    <div class="crm-shell">
        <h2 id="crm-sales-title">Tam Satış Döngüsü Yönetimi</h2>
        <p>İlk müşteri temasından son rapora kadar tüm süreçler tek sistemde.</p>
        <ol class="crm-sales-steps" aria-labelledby="crm-sales-title">
            <?php foreach ($salesSteps as $index => [$title, $description, $icon]): ?>
                <li>
                    <button class="crm-sales-card" type="button" aria-pressed="false" aria-label="<?= $title ?>" aria-describedby="crm-sales-detail-<?= $index ?>">
                        <span class="crm-sales-card-inner">
                            <span class="crm-sales-face crm-sales-front" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="28" height="28"><path d="<?= $icon ?>"/></svg>
                                <strong><?= $title ?></strong>
                            </span>
                            <span class="crm-sales-face crm-sales-back">
                                <span id="crm-sales-detail-<?= $index ?>"><?= $description ?></span>
                            </span>
                        </span>
                    </button>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</div>
<script defer src="assets/js/sales-cycle.js"></script>

<?php
$questions = [
    ['Açıkhavada CRM nedir?', 'Açıkhavada CRM, açıkhava reklamcılığı sektörüne özel geliştirilen ve müşteri, reklam envanteri, satış, teklif, kampanya ve operasyon süreçlerini tek platformda birleştiren bir yönetim sistemidir.'],
    ['Açıkhavada CRM kimler için uygundur?', 'Reklam ajansları, medya sahipleri ve medya planlama firmalarının iş süreçlerini merkezi olarak yönetmelerine yönelik tasarlanmıştır.'],
    ['Hangi süreçleri tek platformdan yönetebilirim?', 'Müşteri ilişkileri, reklam envanteri, satış, teklif, rezervasyon, kampanya, operasyon, raporlama ve analiz süreçlerini tek platform üzerinden yönetebilirsiniz.'],
    ['Yapay zekâ desteği ne sağlar?', 'Yapay zekâ desteği, verilerin anlamlandırılmasını, satış fırsatlarının değerlendirilmesini ve veri odaklı karar alma süreçlerinin desteklenmesini amaçlar.'],
    ['Sistemi mobil cihazlardan kullanabilir miyim?', 'Mobil cihaz desteği ve erişim seçenekleri hakkında detaylı bilgi almak için ekibimizle iletişime geçebilirsiniz.'],
    ['Demo talebinde nasıl bulunabilirim?', 'Demo talep formu üzerinden iletişim bilgilerinizi paylaşarak Açıkhavada CRM hakkında detaylı bilgi ve ürün tanıtımı talep edebilirsiniz.'],
];
?>
<section class="crm-faq" id="sss" aria-labelledby="crm-faq-title">
    <div class="crm-shell crm-faq-layout">
        <div class="crm-faq-copy">
            <p class="crm-kicker">SIKÇA SORULAN SORULAR</p>
            <h2 id="crm-faq-title">Aklınıza takılan <span>her şey.</span></h2>
            <p>Açıkhavada CRM hakkında merak ettiğiniz soruların yanıtlarını keşfedin.</p>
            <svg class="crm-faq-illustration" viewBox="0 0 200 164" width="200" height="164" aria-hidden="true">
                <circle cx="95" cy="80" r="69" class="crm-faq-orbit"/>
                <circle cx="95" cy="80" r="56" class="crm-faq-orbit"/>
                <path d="M51 43h89a13 13 0 0 1 13 13v37a13 13 0 0 1-13 13h-26l-22 18v-18H51a13 13 0 0 1-13-13V56a13 13 0 0 1 13-13Z"/>
                <path d="M84 65a12 12 0 1 1 20 9c-5 4-8 5-8 10m0 9h.01"/>
            </svg>
        </div>
        <div class="crm-faq-accordion">
            <?php foreach ($questions as $index => [$question, $answer]): ?>
                <div class="crm-faq-item">
                    <h3>
                        <button type="button" id="crm-faq-question-<?= $index ?>" aria-controls="crm-faq-answer-<?= $index ?>" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>">
                            <span><?= $question ?></span><span class="crm-faq-icon" aria-hidden="true"></span>
                        </button>
                    </h3>
                    <div class="crm-faq-answer" id="crm-faq-answer-<?= $index ?>" role="region" aria-labelledby="crm-faq-question-<?= $index ?>"<?= $index ? ' inert' : '' ?>>
                        <div><p><?= $answer ?></p></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<script defer src="assets/js/faq.js"></script>

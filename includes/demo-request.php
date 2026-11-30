<?php
$demoFields = [
    ['name', 'Ad Soyad', 'text', 'name', true, 'Adınızı ve soyadınızı girin.'],
    ['company', 'Firma Adı', 'text', 'organization', true, 'Firma adını girin.'],
    ['email', 'Kurumsal E-posta', 'email', 'email', true, 'Kurumsal e-posta adresinizi girin.'],
    ['phone', 'Telefon Numarası', 'tel', 'tel', false, ''],
];
$demoSectors = ['Reklam Ajansı', 'Medya Sahibi', 'Medya Planlama Firması', 'Reklamveren', 'Diğer'];
$demoBenefits = ['İşletmenize özel ürün tanıtımı', 'CRM özelliklerini yakından keşfetme', 'İhtiyaçlarınıza yönelik çözüm değerlendirmesi'];
?>
<section class="crm-demo" id="demo-talebi" aria-labelledby="crm-demo-title">
    <div class="crm-shell crm-demo-layout">
        <div class="crm-demo-copy">
            <p class="crm-kicker">DEMO TALEBİ</p>
            <h2 id="crm-demo-title">Açıkhava reklamcılığında <span>yeni bir döneme başlayın.</span></h2>
            <p>Açıkhavada CRM ile tanışın. İş süreçlerinizi nasıl tek platformdan yönetebileceğinizi keşfedin ve işletmenize özel çözümler hakkında bilgi alın.</p>
            <ul>
                <?php foreach ($demoBenefits as $benefit): ?>
                    <li><svg viewBox="0 0 24 24" width="23" height="23" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg><?= $benefit ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <form class="crm-demo-form" method="post" novalidate aria-labelledby="crm-demo-form-title" aria-describedby="crm-demo-availability">
            <div class="crm-demo-form-intro">
                <h3 id="crm-demo-form-title">Demo Talep Edin</h3>
                <p>Bilgilerinizi paylaşın, ekibimiz sizinle iletişime geçsin.</p>
            </div>
            <?php foreach ($demoFields as [$id, $label, $type, $autocomplete, $required, $message]): ?>
                <div class="crm-demo-field">
                    <label for="crm-demo-<?= $id ?>"><?= $label ?><?= $required ? ' <span aria-hidden="true">*</span>' : ' <small>(isteğe bağlı)</small>' ?></label>
                    <input id="crm-demo-<?= $id ?>" name="<?= $id ?>" type="<?= $type ?>" autocomplete="<?= $autocomplete ?>"
                        <?= $required ? 'required data-required-message="' . $message . '" ' : '' ?>aria-describedby="crm-demo-<?= $id ?>-error">
                    <p class="crm-demo-error" id="crm-demo-<?= $id ?>-error"></p>
                </div>
            <?php endforeach; ?>
            <div class="crm-demo-field crm-demo-full">
                <label for="crm-demo-sector">Faaliyet Alanı <span aria-hidden="true">*</span></label>
                <select id="crm-demo-sector" name="sector" required data-required-message="Faaliyet alanınızı seçin." aria-describedby="crm-demo-sector-error">
                    <option value="">Faaliyet alanı seçin</option>
                    <?php foreach ($demoSectors as $sector): ?><option><?= $sector ?></option><?php endforeach; ?>
                </select>
                <p class="crm-demo-error" id="crm-demo-sector-error"></p>
            </div>
            <div class="crm-demo-field crm-demo-full">
                <label for="crm-demo-message">Mesajınız <small>(isteğe bağlı)</small></label>
                <textarea id="crm-demo-message" name="message" rows="3"></textarea>
            </div>
            <div class="crm-demo-form-notes crm-demo-full">
                <p><strong>Kişisel verilerin işlenmesi</strong> · KVKK aydınlatma metni henüz yayımlanmadı.</p>
                <p id="crm-demo-availability">Gönderim bağlantısı henüz hazır değil. Bu form yalnızca alanları doğrular.</p>
            </div>
            <button class="crm-demo-submit crm-demo-full" type="submit" disabled>
                Demo Talep Et <span aria-hidden="true">→</span>
            </button>
            <p class="crm-demo-status crm-demo-full" role="status" aria-live="polite"></p>
        </form>
    </div>
</section>
<script defer src="assets/js/demo-request.js"></script>

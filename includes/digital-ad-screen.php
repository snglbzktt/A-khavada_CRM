<?php
function renderDigitalAdScreen(array $ad): void
{
    $classes = 'crm-hero-ad'
        . (empty($ad['tablet']) ? '' : ' crm-hero-ad--tablet')
        . (empty($ad['mobile']) ? '' : ' crm-hero-ad--mobile')
        . (empty($ad['hideShort']) ? '' : ' crm-hero-ad--hide-short');
    $style = sprintf(
        '--ad-x:%s%%;--ad-y:%s%%;--ad-width:%s%%;--ad-ratio:%s;--ad-z:%d;--ad-portrait-x:%s%%;--ad-portrait-y:%s%%;--ad-portrait-width:%s%%',
        $ad['x'], $ad['y'], $ad['width'], $ad['aspectRatio'], $ad['zIndex'],
        $ad['portraitX'] ?? $ad['x'], $ad['portraitY'] ?? $ad['y'], $ad['portraitWidth'] ?? $ad['width']
    );
    $images = array_map(static fn (string $name): string => 'assets/images/hero-ads/' . $name . '.webp', $ad['images']);
    ?>
    <button type="button" id="<?= $ad['id'] ?>" class="<?= $classes ?>"
        aria-label="Bu ekrandaki reklamı değiştir"
        data-images="<?= htmlspecialchars(json_encode($images, JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8') ?>"
        data-interval="<?= $ad['interval'] ?>" data-initial-delay="<?= $ad['initialDelay'] ?>" style="<?= $style ?>">
        <span class="crm-hero-ad-face"><span class="crm-hero-ad-display">
            <img src="<?= $images[0] ?>" alt="" loading="lazy" decoding="async" fetchpriority="low">
        </span></span>
    </button>
    <?php
}

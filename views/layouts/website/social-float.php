<?php

/**
 * Floating contact / social buttons, shown on mobile only (see css/social-float.css).
 * A link with an empty URL is not rendered.
 */

use yii\helpers\Html;

$links = [
    [
        'key' => 'whatsapp',
        'label' => 'Scrie-ne pe WhatsApp',
        'url' => 'https://wa.me/37369620677',
        'icon' => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" d="M12 3.2a8.8 8.8 0 0 0-7.6 13.2L3.2 20.8l4.5-1.2A8.8 8.8 0 1 0 12 3.2z"/><path fill="currentColor" d="M9.3 7.9c-.2-.4-.4-.4-.6-.4h-.5c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3.2 5 4.4 2.5 1 3 .8 3.5.7.5-.1 1.7-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.4l-1.8-.9c-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.6.1-.3-.1-1.2-.4-2.2-1.3-.8-.7-1.4-1.6-1.5-1.9-.2-.3 0-.4.1-.5l.4-.5.3-.4c.1-.2 0-.3 0-.5l-.8-2z"/>',
    ],
    [
        'key' => 'facebook',
        'label' => 'Facebook',
        'url' => 'https://www.facebook.com/anaCatan98/',
        'icon' => '<path fill="currentColor" d="M13.4 21v-7.6H16l.4-3h-3V8.5c0-.9.3-1.5 1.5-1.5h1.6V4.3c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.7v3h2.6V21h3.1z"/>',
    ],
    [
        'key' => 'instagram',
        'label' => 'Instagram',
        'url' => 'https://www.instagram.com/anna_accesorii_nunta/',
        'icon' => '<rect x="4" y="4" width="16" height="16" rx="4.5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3.7" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="16.8" cy="7.2" r="1.1" fill="currentColor"/>',
    ],
    [
        'key' => 'tiktok',
        'label' => 'TikTok',
        'url' => 'https://www.tiktok.com/@anna_acceorii_nunta',
        'icon' => '<path fill="currentColor" d="M15.6 3c.3 2.3 1.7 3.8 4 4v3.1a7 7 0 0 1-4-1.2v6.3A5.8 5.8 0 1 1 9.8 9.4v3.2a2.7 2.7 0 1 0 2.7 2.7V3h3.1z"/>',
    ],
];

$links = array_filter($links, static fn (array $link): bool => $link['url'] !== '');

if ($links === []) {
    return;
}
?>

<nav class="anna-social-float" aria-label="Contact și rețele sociale">
    <?php foreach ($links as $link): ?>
        <a class="anna-social-float__link anna-social-float__link--<?= Html::encode($link['key']) ?>"
           href="<?= Html::encode($link['url']) ?>"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="<?= Html::encode($link['label']) ?>">
            <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><?= $link['icon'] ?></svg>
        </a>
    <?php endforeach; ?>
</nav>

<?php /** Jemné ružové video za sekciou; hrá len keď je na obrazovke (motion.js). Sekcia potrebuje triedu "glow". */ ?>
<?php if (is_file(SITE_ROOT . '/assets/video/cta.mp4')): ?>
<video class="ambient" data-ambient muted loop playsinline preload="none" aria-hidden="true" tabindex="-1"><source src="/assets/video/cta.mp4" type="video/mp4"></video>
<?php endif; ?>

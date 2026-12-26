<?php
/**
 * Poďakovanie po odoslaní formulára: slovo poskladané z guličiek v 3D (assets/js/thanks.js).
 * Očakáva $thanksText — veta pod nápisom. Bez JavaScriptu ostane skryté, správa na stránke sa zobrazí aj tak.
 */
?>
<div class="thanks" data-thanks data-word="<?= h(t('thanks.word')) ?>" role="dialog" aria-modal="true" aria-label="<?= h(t('thanks.word')) ?>" data-lenis-prevent hidden>
  <canvas aria-hidden="true"></canvas>
  <div class="thanks__text">
    <?php // veta nezačína druhým "Ďakujeme" — to už je veľký nápis ?>
    <?php $rest = preg_replace('/^' . preg_quote(t('thanks.word'), '/') . '[!,.]?\s*/u', '', $thanksText); ?>
    <p><?= h(mb_strtoupper(mb_substr($rest, 0, 1)) . mb_substr($rest, 1)) ?></p>
    <button type="button" class="btn btn--primary" data-thanks-close><?= h(t('a11y.close')) ?></button>
  </div>
</div>
<script src="<?= h(asset('/assets/js/thanks.js')) ?>" defer></script>

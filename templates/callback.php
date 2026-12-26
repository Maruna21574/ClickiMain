<?php
/**
 * "Zavoláme vám späť": stačí telefón, téma je nepovinná. Spracúva zavolajte.php.
 * Voliteľne $ctaTopic — predvybraná téma.
 */
?>
<form class="callback" method="post" action="/zavolajte" id="spat" data-async="reset">
  <?= csrf_field() ?>
  <?= spam_fields('volanie') ?>
  <p class="callback__title"><?= icon('phone') ?> <?= h(t('cb.title')) ?></p>
  <div class="callback__row">
    <input type="tel" name="phone" required minlength="9" maxlength="20" autocomplete="tel" inputmode="tel" placeholder="<?= h(t('cb.phone')) ?>" aria-label="<?= h(t('cb.phone')) ?>">
    <select name="tema" data-select aria-label="<?= h(t('cb.topic')) ?>">
      <option value=""><?= h(t('cb.topic')) ?></option>
      <?php foreach (contact_topics() as $cbKey => $cbTopic): ?>
      <option value="<?= h($cbKey) ?>"<?= ($ctaTopic ?? '') === $cbKey ? ' selected' : '' ?>><?= h($cbTopic['label']) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn--primary"><?= h(t('cb.button')) ?></button>
  </div>
  <p class="callback__note"><?= h(t('cb.note')) ?> <a href="/gdpr" target="_blank" rel="noopener"><?= h(t('cb.privacy')) ?></a></p>
</form>

<ul class="ask__list">
  <?php foreach (contact_topics() as $askKey => $askItem): ?>
  <li><a href="<?= h(topic_url($askKey)) ?>"><?= icon($askItem['icon']) ?> <?= h($askItem['label']) ?></a></li>
  <?php endforeach; ?>
  <li><a href="<?= h(topic_url('')) ?>"><?= icon('mail') ?> <?= h(t('nav.ask_other')) ?></a></li>
</ul>

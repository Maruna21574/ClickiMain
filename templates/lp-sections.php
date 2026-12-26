<?php
/**
 * Obsah vstupnej stránky po častiach, každá podľa toho, čo v nej je:
 * porovnanie ("A vs. B") → dva stĺpce vedľa seba, zoznam → mriežka, text → hlavná veta a zvyšok na rozbalenie.
 * Očakáva $lp.
 */
?>
<div class="container lp">
  <?php foreach ($lp['sections'] as $s):
      $list = $s['ul'] ?? [];
      $rows = [];
      foreach ($list as $li) {
          if (preg_match('/^\*\*(.+?):?\*\*\s*(.+?)\s+vs\.\s+(.+)$/u', $li, $m)) $rows[] = [$m[1], $m[2], $m[3]];
      }
      $isVersus = count($rows) >= 3;
      // bod bez "vs." v porovnaní je poznámka na našej strane
      if ($isVersus) {
          foreach ($list as $li) {
              if (!str_contains($li, ' vs. ') && preg_match('/^\*\*(.+?):?\*\*\s*(.+)$/u', $li, $m)) $rows[] = [$m[1], $m[2], ''];
          }
      }
      $type = $isVersus ? 'versus' : ($list ? 'grid' : 'text');
  ?>
  <section class="lp-part lp-part--<?= $type ?>" data-reveal>
    <h2><?= h($s['h']) ?></h2>
    <?php if ($type === 'text'):
        $sentences = preg_split('/(?<=[.!?])\s+(?=\p{Lu})/u', implode(' ', $s['p'] ?? []));
        $first = array_shift($sentences);
        $rest = implode(' ', $sentences);
    ?>
    <div class="lp-part__text">
      <p class="lp-part__lead"><?= legal_inline($first) ?></p>
      <?php if ($rest !== '' && mb_strlen($rest) > 90): ?>
      <details class="lp-more">
        <summary><?= h(t('lp.read_more')) ?> <?= icon('chevron-down') ?></summary>
        <p><?= legal_inline($rest) ?></p>
      </details>
      <?php elseif ($rest !== ''): ?>
      <p><?= legal_inline($rest) ?></p>
      <?php endif; ?>
    </div>
    <?php else: ?>
      <?php foreach ($s['p'] ?? [] as $para): ?><p class="lp-part__intro"><?= legal_inline($para) ?></p><?php endforeach; ?>
      <?php if ($type === 'versus'): $heads = array_pad(explode(' vs. ', $s['h'], 2), 2, ''); ?>
      <table class="versus">
        <thead><tr><td></td><th scope="col"><?= h($heads[0]) ?></th><th scope="col"><?= h(mb_strtoupper(mb_substr($heads[1], 0, 1)) . mb_substr($heads[1], 1)) ?></th></tr></thead>
        <tbody>
          <?php foreach ($rows as [$label, $ours, $theirs]): ?>
          <tr>
            <th scope="row"><?= h($label) ?></th>
            <td class="versus__ours"><?= icon('check') ?> <span><?= h(rtrim($ours, '.')) ?></span></td>
            <td class="versus__theirs"><?php if ($theirs !== ''): ?><?= icon('x') ?> <span><?= h(rtrim($theirs, '.')) ?></span><?php endif; ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
      <ul class="lp-grid">
        <?php foreach ($list as $li): ?><li><?= icon('check') ?> <span><?= legal_inline(rtrim($li, '.')) ?></span></li><?php endforeach; ?>
      </ul>
      <?php endif; ?>
    <?php endif; ?>
  </section>
  <?php endforeach; ?>
</div>

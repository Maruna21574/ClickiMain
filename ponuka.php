<?php
require_once __DIR__ . '/inc/functions.php';

$pageTitle = t('meta.quote_title');
$pageDesc = t('meta.quote_desc');
$activeNav = '';
$bodyClass = 'page-quote';

$cfg = pricing();
$errors = [];
$success = isset($_GET['odoslane']);

// predvolený stav konfigurátora (alebo to, čo používateľ poslal)
$sel = [
    'type' => 'web',
    'pagelist' => array_keys(array_filter($cfg['page_list'], fn($p) => !empty($p['default']))),
    'pages_extra' => 0,
    'pages_unsure' => 0,
    'products' => 'small',
    'features' => [],
    'languages' => 0,
    'care' => 'none',
    'express' => 0,
];
$old = ['name' => '', 'email' => '', 'phone' => '', 'website' => '', 'note' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($sel as $k => $v) {
        if (isset($_POST[$k])) {
            $sel[$k] = is_array($v) ? array_map('strval', (array)$_POST[$k]) : (string)$_POST[$k];
        }
    }
    $sel['express'] = !empty($_POST['express']) ? 1 : 0;
    $sel['pages_unsure'] = !empty($_POST['pages_unsure']) ? 1 : 0;
    $sel['pagelist'] = array_map('strval', (array)($_POST['pagelist'] ?? [])); // nič nezakliknuté = prázdne
    foreach ($old as $k => $v) {
        $old[$k] = trim((string)($_POST[$k] ?? ''));
    }

    if (!csrf_verify()) {
        $errors['form'] = t('contact.form.error');
    } else {
        // honeypot, časová pasca, limit odoslaní a filter obsahu (inc/antispam.php)
        $spam = spam_check('ponuka', [$old['name'], $old['note'], $old['website'], $old['phone']]);
        if ($spam === 'silent') {
            redirect('/ponuka?odoslane=1');
        }
        if ($spam === 'limit') {
            $errors['form'] = t('contact.form.too_many');
        }
    }
    if ($old['name'] === '') {
        $errors['name'] = true;
    }
    if ($old['email'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = true;
    }
    $website = normalize_url($old['website']);
    if ($website === null) {
        $errors['website'] = true;
    }
    if (empty($_POST['consent'])) {
        $errors['consent'] = true;
    }

    if (!$errors) {
        // klientov výber + interný odhad z cenníka (klient ho na webe nevidí)
        $est = quote_estimate($sel);
        $range = format_price($est['min']) . ' – ' . format_price($est['max']);
        $lines = ['DOPYT Z KONFIGURÁTORA (Získať ponuku)', '', 'Výber klienta:'];
        foreach (quote_selection($sel) as $label) {
            $lines[] = '• ' . $label;
        }
        if ($old['note'] !== '') {
            $lines[] = '';
            $lines[] = 'Poznámka klienta:';
            $lines[] = $old['note'];
        }
        $lines[] = '';
        $lines[] = '— Interný odhad podľa cenníka (klient ho nevidel) —';
        foreach ($est['items'] as $it) {
            $lines[] = '  ' . $it['label'] . ': ' . ($it['from'] ? 'od ' : '') . format_price($it['price']);
        }
        $lines[] = '  Spolu jednorazovo: ' . $range . ($est['monthly'] ? ' + ' . format_price($est['monthly']) . ' / mes.' : '');
        $message = implode("\n", $lines);
        $budget = 'Odhad: ' . $range . ($est['monthly'] ? ' + ' . format_price($est['monthly']) . '/mes.' : '');

        db()->prepare('INSERT INTO messages (name, email, phone, budget, website, message) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$old['name'], $old['email'], $old['phone'], $budget, $website, $message]);

        spam_done('ponuka');
        redirect_then('/ponuka?odoslane=1#quote-contact', function () use ($sel, $est, $range, $old, $website) {
            $selectionNow = quote_selection($sel);
            $estimateRows = [];
            foreach ($est['items'] as $it) {
                $estimateRows[$it['label']] = ($it['from'] ? 'od ' : '') . format_price($it['price']);
            }
            $estimateRows['Spolu'] = $range . ($est['monthly'] ? ' + ' . format_price($est['monthly']) . ' / mes.' : '');
            mail_admin('Nový dopyt z konfigurátora: ' . $old['name'], [
                'Meno' => $old['name'], 'E-mail' => $old['email'], 'Telefón' => $old['phone'], 'Aktuálny web' => $website, 'Výber' => implode("\n", $selectionNow),
            ], $old['note'], $old['email'], $old['phone'], $estimateRows);
            mail_client('quote', $old['email'], ['name' => $old['name'], 'selection' => $selectionNow]);
        });
    }
}

$selection = quote_selection($sel);

// konfigurácia pre JS — iba texty, žiadne ceny
$jsCfg = [
    'types' => array_map(fn($t) => ['label' => pl($t['label']), 'pages' => isset($t['pages']) ? ['max' => $t['pages']['max']] : null, 'products' => !empty($t['products'])], $cfg['types']),
    'pageList' => array_map(fn($p) => pl($p['label']), $cfg['page_list']),
    'products' => array_map(fn($p) => pl($p['label']), $cfg['products']),
    'groups' => array_map(fn($g) => ['types' => $g['types'], 'items' => array_map(fn($i) => pl($i['label']), $g['items'])], $cfg['feature_groups']),
    'languages' => array_map('pl', $cfg['languages']['options']),
    'care' => array_map(fn($c) => pl($c['label']), $cfg['care']),
    'careNone' => array_key_first($cfg['care']),
    'express' => pl($cfg['express']['label']),
    'i18n' => ['pages' => t('quote.pages_item'), 'more' => t('quote.pages_more_item'), 'unsure' => t('quote.pages_unsure_item'), 'languages' => t('quote.languages')],
];

require __DIR__ . '/templates/header.php';
?>

<?php
$typeShapes = ['web' => pl($cfg['types'][array_keys($cfg['types'])[1]]['label'] ?? ''), 'cart' => 'E-shop', 'app' => t('hero.morph.app'), 'code' => pl($cfg['types'][array_keys($cfg['types'])[3]]['label'] ?? '')];
$hero = ['eyebrow' => t('quote.hero.eyebrow'), 'title' => h(t('quote.hero.title')), 'lead' => t('quote.hero.subtitle'), 'shapes' => $typeShapes];
require __DIR__ . '/templates/sub-hero.php';
?>

<section class="section section--tight">
  <div class="container">
    <form method="post" action="/ponuka#quote-contact" class="quote" id="quote-form" data-async="reload" novalidate>
      <?= csrf_field() ?>
      <?= spam_fields('ponuka') ?>

      <div class="quote__layout">
        <div class="quote__steps">

          <fieldset class="quote-step" data-reveal>
            <legend class="quote-step__title"><?= h(t('quote.step.type')) ?></legend>
            <div class="opt-grid opt-grid--types">
              <?php foreach ($cfg['types'] as $key => $type): ?>
              <label class="opt">
                <input type="radio" name="type" value="<?= h($key) ?>" <?= $sel['type'] === $key ? 'checked' : '' ?>>
                <span class="opt__body opt__body--type">
                  <span class="opt__icon"><?= icon($type['icon']) ?></span>
                  <strong><?= h(pl($type['label'])) ?></strong>
                  <small><?= h(pl($type['desc'])) ?></small>
                </span>
              </label>
              <?php endforeach; ?>
            </div>
          </fieldset>

          <fieldset class="quote-step" data-reveal>
            <legend class="quote-step__title"><?= h(t('quote.step.scope')) ?></legend>

            <div class="quote-field" data-show-for="<?= h(implode(' ', array_keys(array_filter($cfg['types'], fn($t) => !empty($t['pages']))))) ?>" data-pages>
              <p class="quote-field__label"><?= h(t('quote.pages')) ?></p>
              <p class="quote-field__hint quote-field__hint--top"><?= h(t('quote.pages_hint')) ?></p>
              <div class="pill-group" data-page-pills>
                <?php foreach ($cfg['page_list'] as $key => $page): ?>
                <label class="opt opt--pill opt--page">
                  <input type="checkbox" name="pagelist[]" value="<?= h($key) ?>" <?= in_array($key, $sel['pagelist'], true) ? 'checked' : '' ?>>
                  <span class="opt__body"><?= h(pl($page['label'])) ?></span>
                </label>
                <?php endforeach; ?>
              </div>
              <div class="quote-pages__foot">
                <label class="quote-pages__extra"><?= h(t('quote.pages_other')) ?>
                  <span class="stepper">
                    <button type="button" data-step="-1" aria-label="−" hidden>−</button>
                    <input type="number" name="pages_extra" min="0" max="20" value="<?= (int)$sel['pages_extra'] ?>" inputmode="numeric">
                    <button type="button" data-step="1" aria-label="+" hidden>+</button>
                  </span>
                </label>
                <label class="opt opt--pill">
                  <input type="checkbox" name="pages_unsure" value="1" <?= $sel['pages_unsure'] ? 'checked' : '' ?>>
                  <span class="opt__body"><?= h(t('quote.pages_unsure')) ?></span>
                </label>
              </div>
            </div>

            <div class="quote-field" data-show-for="<?= h(implode(' ', array_keys(array_filter($cfg['types'], fn($t) => !empty($t['products']))))) ?>">
              <p class="quote-field__label"><?= h(t('quote.products')) ?></p>
              <p class="quote-field__hint quote-field__hint--top"><?= h(t('quote.products_hint')) ?></p>
              <div class="pill-group">
                <?php foreach ($cfg['products'] as $key => $p): ?>
                <label class="opt opt--pill">
                  <input type="radio" name="products" value="<?= h($key) ?>" <?= $sel['products'] === $key ? 'checked' : '' ?>>
                  <span class="opt__body"><?= h(pl($p['label'])) ?></span>
                </label>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="quote-field">
              <p class="quote-field__label"><?= h(t('quote.languages')) ?></p>
              <p class="quote-field__hint quote-field__hint--top"><?= h(t('quote.languages_hint')) ?></p>
              <div class="pill-group">
                <?php foreach ($cfg['languages']['options'] as $n => $labels): ?>
                <label class="opt opt--pill">
                  <input type="radio" name="languages" value="<?= (int)$n ?>" <?= (int)$sel['languages'] === $n ? 'checked' : '' ?>>
                  <span class="opt__body"><?= h(pl($labels)) ?></span>
                </label>
                <?php endforeach; ?>
              </div>
            </div>
          </fieldset>

          <?php foreach ($cfg['feature_groups'] as $group): ?>
          <fieldset class="quote-step" data-types="<?= h(implode(' ', $group['types'])) ?>" data-reveal>
            <legend class="quote-step__title"><?= h(pl($group['label'])) ?> <em class="quote-step__opt"><?= h(t('quote.optional')) ?></em></legend>
            <div class="quote-step__tools">
              <p><?= h(t('quote.skip_hint')) ?></p>
              <div data-bulk hidden>
                <button type="button" class="btn btn--ghost btn--sm" data-bulk-set="1"><?= h(t('quote.all')) ?></button>
                <button type="button" class="btn btn--ghost btn--sm" data-bulk-set="0"><?= h(t('quote.none')) ?></button>
              </div>
            </div>
            <div class="opt-grid">
              <?php foreach ($group['items'] as $key => $item): ?>
              <label class="opt">
                <input type="checkbox" name="features[]" value="<?= h($key) ?>" <?= in_array($key, $sel['features'], true) ? 'checked' : '' ?>>
                <span class="opt__body opt__body--check">
                  <span class="opt__tick"><?= icon('check') ?></span>
                  <span class="opt__label"><strong><?= h(pl($item['label'])) ?></strong><small><?= h(pl($item['desc'])) ?></small></span>
                </span>
              </label>
              <?php endforeach; ?>
            </div>
          </fieldset>
          <?php endforeach; ?>

          <fieldset class="quote-step" data-reveal>
            <legend class="quote-step__title"><?= h(t('quote.step.care')) ?> <em class="quote-step__opt"><?= h(t('quote.optional')) ?></em></legend>
            <div class="quote-step__tools"><p><?= h(t('quote.care_hint')) ?></p></div>
            <div class="opt-grid opt-grid--care">
              <?php foreach ($cfg['care'] as $key => $c): ?>
              <label class="opt">
                <input type="radio" name="care" value="<?= h($key) ?>" <?= $sel['care'] === $key ? 'checked' : '' ?>>
                <span class="opt__body opt__body--type">
                  <strong><?= h(pl($c['label'])) ?></strong>
                  <small><?= h(pl($c['desc'])) ?></small>
                </span>
              </label>
              <?php endforeach; ?>
            </div>
            <label class="opt opt--inline">
              <input type="checkbox" name="express" value="1" <?= $sel['express'] ? 'checked' : '' ?>>
              <span class="opt__body opt__body--check">
                <span class="opt__tick"><?= icon('check') ?></span>
                <span class="opt__label"><?= h(pl($cfg['express']['label'])) ?></span>
              </span>
            </label>
          </fieldset>

          <div class="quote-contact" id="quote-contact">
            <h2><?= h(t('quote.form.title')) ?></h2>
            <p class="quote-contact__sub"><?= h(t('quote.form.subtitle')) ?></p>

            <?php if ($success): ?>
            <div class="form-alert form-alert--success"><?= h(t('quote.form.success')) ?></div>
            <?php elseif (!empty($errors['form'])): ?>
            <div class="form-alert form-alert--error"><?= h($errors['form']) ?></div>
            <?php elseif ($errors): ?>
            <div class="form-alert form-alert--error"><?= h(t('contact.form.validation')) ?></div>
            <?php endif; ?>

            <div class="field-row">
              <div class="field">
                <label for="q-name"><?= h(t('contact.form.name')) ?> *</label>
                <input type="text" id="q-name" name="name" value="<?= h($old['name']) ?>" required autocomplete="name">
                <?php if (!empty($errors['name'])): ?><p class="field-error"><?= h(t('contact.form.validation')) ?></p><?php endif; ?>
              </div>
              <div class="field">
                <label for="q-email"><?= h(t('contact.form.email')) ?> *</label>
                <input type="email" id="q-email" name="email" value="<?= h($old['email']) ?>" required autocomplete="email">
                <?php if (!empty($errors['email'])): ?><p class="field-error"><?= h(t('contact.form.validation')) ?></p><?php endif; ?>
              </div>
            </div>
            <div class="field-row">
              <div class="field">
                <label for="q-phone"><?= h(t('contact.form.phone')) ?></label>
                <input type="tel" id="q-phone" name="phone" value="<?= h($old['phone']) ?>" autocomplete="tel">
              </div>
              <div class="field">
                <label for="q-website"><?= h(t('contact.form.website')) ?></label>
                <input type="text" inputmode="url" id="q-website" name="website" value="<?= h($old['website']) ?>" placeholder="<?= h(t('contact.form.website_placeholder')) ?>" autocomplete="url">
                <?php if (!empty($errors['website'])): ?><p class="field-error"><?= h(t('contact.form.website_invalid')) ?></p><?php else: ?><p class="field-hint"><?= h(t('contact.form.website_hint')) ?></p><?php endif; ?>
              </div>
            </div>
            <div class="field">
              <label for="q-note"><?= h(t('quote.form.note')) ?></label>
              <textarea id="q-note" name="note" placeholder="<?= h(t('quote.form.note_placeholder')) ?>"><?= h($old['note']) ?></textarea>
            </div>
            <?php $consentChecked = !empty($_POST['consent']); $consentError = !empty($errors['consent']); require __DIR__ . '/templates/consent-field.php'; ?>
            <button type="submit" class="btn btn--primary btn--block"><?= h(t('quote.form.submit')) ?> <?= icon('arrow-right') ?></button>
          </div>
        </div>

        <aside class="quote__summary">
          <div class="quote-summary">
            <p class="quote-summary__eyebrow"><?= h(t('quote.summary.title')) ?></p>
            <?php $hasPages = !empty($cfg['types'][$sel['type']]['pages'] ?? null); ?>
            <ul class="quote-summary__items" data-items>
              <?php foreach ($selection as $i => $label):
                  // zoznam stránok "Stránky: 5 (Domov, …)" ukážeme ako štítky
                  $chips = ($hasPages && $i === 1 && preg_match('/^(.*?) \((.*)\)$/u', $label, $m)) ? explode(', ', $m[2]) : []; ?>
              <li><?= icon('check') ?><span><?= h($chips ? $m[1] : $label) ?><?php if ($chips): ?><span class="quote-summary__chips"><?php foreach ($chips as $chip): ?><i><?= h($chip) ?></i><?php endforeach; ?></span><?php endif; ?></span></li>
              <?php endforeach; ?>
            </ul>
            <a href="#quote-contact" class="btn btn--primary btn--block"><?= h(t('quote.summary.cta')) ?> <?= icon('arrow-right') ?></a>
            <p class="quote-summary__note"><?= h(t('cta.perk1.title')) ?> · <?= h(t('cta.perk2.title')) ?></p>
          </div>
        </aside>
      </div>

      <div class="quote-bar" aria-hidden="true">
        <div>
          <span class="quote-bar__label"><?= h(t('quote.bar.label')) ?></span>
          <strong class="quote-bar__value"><span data-bar-type><?= h($selection[0]) ?></span> <span class="quote-bar__count" data-bar-count<?= count($selection) > 1 ? '' : ' hidden' ?>>+<?= count($selection) - 1 ?></span></strong>
        </div>
        <a href="#quote-contact" class="btn btn--primary btn--sm" tabindex="-1"><?= h(t('quote.summary.cta')) ?></a>
      </div>
    </form>
  </div>
</section>

<script type="application/json" id="quote-config"><?= json_encode($jsCfg, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>

<?php $extraScripts = [asset('/assets/js/ponuka.js')]; ?>
<?php if ($success) { $thanksText = t('quote.form.success'); require __DIR__ . '/templates/thanks.php'; } ?>
<?php require __DIR__ . '/templates/footer.php'; ?>

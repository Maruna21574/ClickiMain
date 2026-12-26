<?php
require_once __DIR__ . '/inc/functions.php';

$pageTitle = t('meta.contact_title');
$pageDesc = t('meta.contact_desc');
$activeNav = 'contact';

$errors = [];
$old = ['name' => '', 'email' => '', 'phone' => '', 'budget' => '', 'website' => '', 'message' => ''];
$success = isset($_GET['odoslane']);
$successText = t(isset($_GET['volanie']) ? 'cb.success' : 'contact.form.success');
$cbError = ['chyba' => t('cb.error'), 'limit' => t('contact.form.too_many')][(string)(is_string($_GET['volanie'] ?? null) ? $_GET['volanie'] : '')] ?? '';
$topics = contact_topics();
// vybrané témy: z odkazu (?tema=seo) alebo z odoslaného formulára
$picked = array_values(array_intersect(array_keys($topics), array_filter((array)($_POST['temy'] ?? $_GET['tema'] ?? []), 'is_string')));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name'] = trim((string)($_POST['name'] ?? ''));
    $old['email'] = trim((string)($_POST['email'] ?? ''));
    $old['phone'] = trim((string)($_POST['phone'] ?? ''));
    $old['budget'] = trim((string)($_POST['budget'] ?? ''));
    $old['website'] = trim((string)($_POST['website'] ?? ''));
    $old['message'] = trim((string)($_POST['message'] ?? ''));

    if (!csrf_verify()) {
        $errors[] = t('contact.form.error');
    } else {
        $spam = spam_check('kontakt', [$old['name'], $old['message'], $old['website'], $old['phone']]);
        if ($spam === 'silent') {
            redirect('/kontakt?odoslane=1'); // roboty: tvárime sa, že prešlo
        }
        if ($spam === 'limit') {
            $errors[] = t('contact.form.too_many');
        }
    }
    if ($old['name'] === '') {
        $errors['name'] = true;
    }
    if ($old['email'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = true;
    }
    if ($old['message'] === '' || mb_strlen($old['message']) < 10) {
        $errors['message'] = true;
    }
    $website = normalize_url($old['website']);
    if ($website === null) {
        $errors['website'] = true;
    }
    if (empty($_POST['consent'])) {
        $errors['consent'] = true;
    }

    if (empty($errors)) {
        $interest = implode(', ', array_map(fn($key) => $topics[$key]['label'], $picked));
        $text = ($interest !== '' ? "Záujem o: $interest\n\n" : '') . $old['message'];

        $stmt = db()->prepare('INSERT INTO messages (name, email, phone, budget, website, message) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$old['name'], $old['email'], $old['phone'], $old['budget'], $website, $text]);

        mail_admin('Nový dopyt z webu: ' . $old['name'], [
            'Meno' => $old['name'], 'E-mail' => $old['email'], 'Telefón' => $old['phone'], 'Záujem o' => $interest, 'Rozpočet' => $old['budget'], 'Aktuálny web' => $website,
        ], $old['message'], $old['email'], $old['phone']);
        $budgets = array_map(fn($i) => t('contact.form.budget_' . $i), [1, 2, 3, 4]);
        mail_client('contact', $old['email'], ['name' => $old['name'], 'topics' => array_map(fn($key) => $topics[$key]['label'], $picked), 'budget' => in_array($old['budget'], $budgets, true) ? $old['budget'] : '']);

        spam_done('kontakt');
        redirect('/kontakt?odoslane=1');
    }
}

require __DIR__ . '/templates/header.php';
?>

<?php
$hero = ['eyebrow' => t('contact.hero.eyebrow'), 'title' => h(t('contact.hero.title')), 'lead' => t('contact.hero.subtitle'),
    'shapes' => ['chat' => t('nav.contact'), 'mail' => t('contact.info.email_label'), 'phone' => t('contact.info.phone_label')]];
require __DIR__ . '/templates/sub-hero.php';
?>

<section class="section section--tight contact-form" id="dopyt">
  <div class="container">
    <div class="contact-layout">
      <div data-reveal>
        <?php if ($success): ?>
          <div class="form-alert form-alert--success"><?= h($successText) ?></div>
        <?php endif; ?>
        <?php if (!empty($errors) && is_array($errors) && isset($errors[0])): ?>
          <div class="form-alert form-alert--error"><?= h($errors[0]) ?></div>
        <?php elseif (!empty($errors)): ?>
          <div class="form-alert form-alert--error"><?= h(t('contact.form.validation')) ?></div>
        <?php endif; ?>

        <form method="post" action="/kontakt" novalidate>
          <?= csrf_field() ?>
          <?= spam_fields('kontakt') ?>
          <fieldset class="topic-pick">
            <legend><?= h(t('contact.form.topics')) ?></legend>
            <div class="pill-group">
              <?php foreach ($topics as $key => $topic): ?>
              <label class="opt opt--pill">
                <input type="checkbox" name="temy[]" value="<?= h($key) ?>" <?= in_array($key, $picked, true) ? 'checked' : '' ?>>
                <span class="opt__body"><?= h($topic['label']) ?></span>
              </label>
              <?php endforeach; ?>
            </div>
          </fieldset>
          <div class="field-row">
            <div class="field">
              <label for="name"><?= h(t('contact.form.name')) ?> *</label>
              <input type="text" id="name" name="name" value="<?= h($old['name']) ?>" required>
              <?php if (!empty($errors['name'])): ?><p class="field-error"><?= h(t('contact.form.validation')) ?></p><?php endif; ?>
            </div>
            <div class="field">
              <label for="email"><?= h(t('contact.form.email')) ?> *</label>
              <input type="email" id="email" name="email" value="<?= h($old['email']) ?>" required>
              <?php if (!empty($errors['email'])): ?><p class="field-error"><?= h(t('contact.form.validation')) ?></p><?php endif; ?>
            </div>
          </div>
          <div class="field-row">
            <div class="field">
              <label for="phone"><?= h(t('contact.form.phone')) ?></label>
              <input type="tel" id="phone" name="phone" value="<?= h($old['phone']) ?>">
            </div>
            <div class="field">
              <label for="budget"><?= h(t('contact.form.budget')) ?></label>
              <select id="budget" name="budget" data-select>
                <option value=""><?= h(t('contact.form.budget_placeholder')) ?></option>
                <option value="<?= h(t('contact.form.budget_1')) ?>" <?= $old['budget'] === t('contact.form.budget_1') ? 'selected' : '' ?>><?= h(t('contact.form.budget_1')) ?></option>
                <option value="<?= h(t('contact.form.budget_2')) ?>" <?= $old['budget'] === t('contact.form.budget_2') ? 'selected' : '' ?>><?= h(t('contact.form.budget_2')) ?></option>
                <option value="<?= h(t('contact.form.budget_3')) ?>" <?= $old['budget'] === t('contact.form.budget_3') ? 'selected' : '' ?>><?= h(t('contact.form.budget_3')) ?></option>
                <option value="<?= h(t('contact.form.budget_4')) ?>" <?= $old['budget'] === t('contact.form.budget_4') ? 'selected' : '' ?>><?= h(t('contact.form.budget_4')) ?></option>
              </select>
            </div>
          </div>
          <div class="field">
            <label for="website"><?= h(t('contact.form.website')) ?></label>
            <input type="text" inputmode="url" id="website" name="website" value="<?= h($old['website']) ?>" placeholder="<?= h(t('contact.form.website_placeholder')) ?>" autocomplete="url">
            <?php if (!empty($errors['website'])): ?><p class="field-error"><?= h(t('contact.form.website_invalid')) ?></p><?php else: ?><p class="field-hint"><?= h(t('contact.form.website_hint')) ?></p><?php endif; ?>
          </div>
          <div class="field">
            <label for="message"><?= h(t('contact.form.message')) ?> *</label>
            <textarea id="message" name="message" placeholder="<?= h(t('contact.form.message_placeholder')) ?>" required><?= h($old['message']) ?></textarea>
            <?php if (!empty($errors['message'])): ?><p class="field-error"><?= h(t('contact.form.validation')) ?></p><?php endif; ?>
          </div>
          <?php $consentChecked = !empty($_POST['consent']); $consentError = !empty($errors['consent']); require __DIR__ . '/templates/consent-field.php'; ?>
          <button type="submit" class="btn btn--primary btn--block"><?= h(t('contact.form.submit')) ?> <?= icon('arrow-right') ?></button>
        </form>
      </div>
      <div class="card contact-info-card" data-reveal>
        <h3 style="font-size:var(--fs-lg);margin-bottom:.5rem;"><?= h(t('contact.info.title')) ?></h3>
        <div class="contact-info-row">
          <?= icon('mail') ?>
          <div><h4><?= h(t('contact.info.email_label')) ?></h4><a href="mailto:<?= h(ADMIN_EMAIL) ?>"><?= h(ADMIN_EMAIL) ?></a></div>
        </div>
        <div class="contact-info-row">
          <?= icon('phone') ?>
          <div><h4><?= h(t('contact.info.phone_label')) ?></h4><a href="tel:<?= h(CONTACT_PHONE) ?>"><?= h(CONTACT_PHONE_DISPLAY) ?></a></div>
        </div>
        <div class="contact-info-row">
          <?= icon('map-pin') ?>
          <div><h4><?= h(t('contact.info.location_label')) ?></h4><p><?= h(t('contact.info.location_value')) ?></p></div>
        </div>
        <div class="contact-info-row">
          <?= icon('clock') ?>
          <div><h4><?= h(t('contact.info.response_label')) ?></h4><p><?= h(t('contact.info.response_value')) ?></p></div>
        </div>
        <div class="contact-info-row" style="flex-wrap:wrap;gap:.6rem;">
          <a href="/konzultacia" class="btn btn--primary btn--sm"><?= icon('calendar') ?> <?= h(t('fab.book')) ?></a>
          <a href="https://wa.me/<?= h(CONTACT_WHATSAPP) ?>" target="_blank" rel="noopener" class="btn btn--ghost btn--sm"><?= icon('whatsapp') ?> WhatsApp</a>
        </div>
        <?php if ($cbError): ?><div class="form-alert form-alert--error"><?= h($cbError) ?></div><?php endif; ?>
        <?php require __DIR__ . '/templates/callback.php'; ?>
      </div>

      </div>
    </div>
  </div>
</section>

<section class="section glow contact-faq">
  <?php require __DIR__ . '/templates/ambient.php'; ?>
  <div class="container--narrow">
    <div class="section-head section-head--center" data-reveal>
      <p class="eyebrow" style="justify-content:center"><?= h(t('contact.faq.eyebrow')) ?></p>
      <h2><?= h(t('contact.faq.title')) ?></h2>
    </div>
    <div class="faq-list" data-reveal>
      <?php foreach (td('faq') as $item): ?>
      <div class="faq-item">
        <button type="button" class="faq-item__q" aria-expanded="false"><?= h($item['q']) ?> <?= icon('chevron-down') ?></button>
        <div class="faq-item__a"><p><?= h($item['a']) ?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($success) { $thanksText = $successText; require __DIR__ . '/templates/thanks.php'; } ?>

<?php require __DIR__ . '/templates/footer.php'; ?>

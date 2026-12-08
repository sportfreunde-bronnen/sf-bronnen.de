<?php
/**
 * Registration of young football players ("Anmeldung" below "Fußball > Jugend").
 *
 * The recipient of the registration is configured in the config.php (option sfb.youth.recipient, optional BCC:
 * sfb.youth.bcc), see plugin sfb-youth. The design is shared with the membership application (stylesheet membership.css),
 * youth.css adds the illustrations.
 *
 * @var Kirby\Cms\Page $page
 * @var Uniform\Form $form
 * @var int[] $birthYears
 */

$privacyUrl = '/home/datenschutz';
$imageUrl = '/assets/images/youth/';

// every message only once (a field can break several rules)
$errors = [];
foreach ($form->errors() as $messages) {
    foreach ((array) $messages as $message) {
        $errors[$message] = $message;
    }
}

$invalid = fn(string $field): string => $form->error($field) !== [] ? ' is-invalid' : '';

$selectedYear = (string) $form->old('jahrgang', '');

// "So geht's": what happens after the registration
$steps = [
    ['image' => 'step-form.svg', 'title' => 'Anmelden', 'text' => 'Tragen Sie Namen und Jahrgang des Kindes sowie Ihre Kontaktdaten ein.'],
    ['image' => 'step-mail.svg', 'title' => 'Wir melden uns', 'text' => 'Unsere Jugendleiter nehmen Kontakt mit Ihnen auf.'],
    ['image' => 'step-training.svg', 'title' => 'Ab aufs Feld', 'text' => 'Wir vermitteln Ihr Kind an die Trainer der passenden Mannschaft.'],
];
?>
<?php snippet('header', ['styles' => ['membership', 'youth']]); ?>
<div class="page template--membership template--youth">
    <section class="main-banner text-xs-center text-sm-center text-md-start">
        <div class="container text-lite-color ps-sm-0 pe-sm-0">
            <h1 class="text-weight-medium"><?= $page->title() . APPEND_TITLE;?></h1>
            <?php snippet('breadcrumb'); ?>
        </div>
    </section>
    <div class="main-container container ps-sm-0 pe-sm-0">
        <div class="row text-md-start">
            <div class="col-12">
                <div class="contact-form-wrap membership-wrap">
                    <?php if ($page->headline()->isNotEmpty()): ?>
                        <h2 class="main-heading-1 text-spl-color text-uppercase text-weight-normal text-center text-md-start"><?= $page->headline();?></h2>
                    <?php endif; ?>

                    <figure class="youth-hero">
                        <img src="<?= $imageUrl;?>youth-hero.svg" width="1200" height="320" alt="" loading="eager" decoding="async">
                    </figure>

                    <?php if ($page->text()->isNotEmpty()): ?>
                        <div class="membership-intro"><?= $page->text()->kirbytext();?></div>
                    <?php endif; ?>

                    <?php if ($form->success()): ?>
                        <div class="alert alert-success youth-success mt-4 mb-5" role="status">
                            <img class="youth-success__image" src="<?= $imageUrl;?>youth-success.svg" width="180" height="120" alt="" loading="lazy" decoding="async">
                            <div class="youth-success__text">
                                <strong>Vielen Dank für die Anmeldung!</strong><br/>
                                Wir haben Ihre Angaben erhalten. Die Jugendleiter melden sich in Kürze bei Ihnen und vermitteln Ihr Kind an die Trainer der passenden Mannschaft.
                            </div>
                        </div>
                    <?php else: ?>
                        <ol class="youth-steps list-unstyled">
                            <?php foreach ($steps as $number => $step): ?>
                                <li class="youth-step">
                                    <img class="youth-step__image" src="<?= $imageUrl . $step['image'];?>" width="120" height="120" alt="" loading="lazy" decoding="async">
                                    <div class="youth-step__body">
                                        <span class="youth-step__number"><?= $number + 1;?></span>
                                        <strong class="youth-step__title"><?= esc($step['title']);?></strong>
                                        <span class="youth-step__text"><?= esc($step['text']);?></span>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ol>

                        <hr/>

                        <?php if (option('debug') === true && YouthRegistration::recipient() === null): ?>
                            <div class="alert alert-warning" role="status">
                                Nur im Debug-Modus sichtbar: Die Empfängeradresse ist nicht eingestellt. Bitte <code>sfb.youth.recipient</code> in der <code>config.php</code> setzen, sonst wird keine Anmeldung versendet.
                            </div>
                        <?php endif; ?>

                        <?php if ($errors !== []): ?>
                            <div class="alert alert-danger" role="alert">
                                <strong>Ihre Anmeldung konnte noch nicht gesendet werden:</strong>
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?= esc($error);?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form id="youth-form" class="membership-form youth-form" name="youth-form" method="post" role="form">

                            <fieldset class="membership-section youth-section">
                                <legend>Das Kind</legend>
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label for="y-kind">Name des Kindes *</label>
                                            <input type="text" class="form-control flat<?= $invalid('kind');?>" id="y-kind" name="kind" value="<?= $form->old('kind');?>" maxlength="100" autocomplete="off" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="y-jahrgang">Jahrgang *</label>
                                            <select class="form-select flat<?= $invalid('jahrgang');?>" id="y-jahrgang" name="jahrgang" autocomplete="off" required>
                                                <option value="">Bitte wählen</option>
                                                <?php foreach ($birthYears as $year): ?>
                                                    <option value="<?= $year;?>"<?= $selectedYear === (string) $year ? ' selected' : '';?>><?= $year;?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="membership-section youth-section">
                                <legend>So erreichen wir Sie</legend>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="y-email">E-Mail Adresse *</label>
                                            <input type="email" class="form-control flat<?= $invalid('email');?>" id="y-email" name="email" value="<?= $form->old('email');?>" maxlength="200" autocomplete="email" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="y-telefon">Telefonnummer *</label>
                                            <input type="tel" class="form-control flat<?= $invalid('telefon');?>" id="y-telefon" name="telefon" value="<?= $form->old('telefon');?>" maxlength="30" autocomplete="tel" required>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="membership-section youth-section">
                                <legend>Fragen und Anmerkungen</legend>
                                <div class="mb-3">
                                    <label for="y-nachricht">Haben Sie Fragen oder möchten Sie uns etwas mitteilen? <span class="youth-optional">optional</span></label>
                                    <textarea class="form-control flat<?= $invalid('nachricht');?>" id="y-nachricht" name="nachricht" rows="5" maxlength="5000" autocomplete="off" placeholder="z. B. Fragen zum Training, bisherige Vereine oder Hinweise zu Ihrem Kind"><?= $form->old('nachricht');?></textarea>
                                </div>
                            </fieldset>

                            <fieldset class="membership-section youth-section">
                                <legend>Datenschutz</legend>
                                <div class="form-check membership-consent<?= $invalid('dataDeclaration');?>">
                                    <input type="checkbox" class="form-check-input" id="y-datenschutz" name="dataDeclaration" value="1" required>
                                    <label class="form-check-label" for="y-datenschutz">
                                        * Ich erkläre mich damit einverstanden, dass die Sportfreunde Bronnen 1949 e.V. die Angaben dieser Anmeldung (Name und Jahrgang des Kindes, E-Mail Adresse, Telefonnummer sowie meine optionalen Fragen und Anmerkungen)
                                        verwenden, um mit mir Kontakt aufzunehmen und mein Kind an die Trainer der passenden Jugendmannschaft zu vermitteln. Die Angaben werden dazu an die Jugendleiter und die zuständigen Trainer des Vereins weitergegeben.
                                        Eine Weitergabe an sonstige Dritte findet grundsätzlich nicht statt, es sei denn geltende Datenschutzvorschriften rechtfertigen eine Übertragung oder der Verein ist dazu gesetzlich verpflichtet.
                                        Ich kann meine Einwilligung jederzeit mit Wirkung für die Zukunft widerrufen. Im Falle des Widerrufs werden die Daten umgehend gelöscht.
                                        Weitere Informationen zum Datenschutz finden Sie auch in der <a href="<?= $privacyUrl;?>" target="_blank" rel="noopener" title="Zur Datenschutzerklärung der Sportfreunde Bronnen">Datenschutzerklärung</a> dieser Webseite.
                                    </label>
                                </div>
                            </fieldset>

                            <p class="membership-hint">
                                * = Pflichtfeld, alle anderen Angaben sind freiwillig
                            </p>

                            <div class="membership-turnstile mb-3">
                                <?php snippet('turnstile', ['action' => 'youth-registration']); ?>
                            </div>

                            <input type="submit" class="btn btn-1 btn-big animation col-12 col-md-4" value="Jetzt anmelden">

                            <?php echo csrf_field(); ?>
                            <?php echo honeypot_field(); ?>
                        </form>
                    <?php endif; ?>
                </div>
                <?php snippet('people'); ?>
            </div>
        </div>
    </div>
</div>
<?php snippet('footer'); ?><?php snippet('close'); ?>

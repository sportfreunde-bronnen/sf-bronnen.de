<?php

require_once __DIR__ . '/src/MembershipApplication.php';
require_once __DIR__ . '/src/MembershipPdf.php';

// The action extends the PhpMailerAction of the plugin uniform-actions, which is loaded after this plugin.
// Therefore the class is loaded on demand: Uniform checks with class_exists() before it runs an action.
spl_autoload_register(function (string $class): void {
    if ($class === 'Uniform\\Actions\\MembershipMailAction') {
        require_once __DIR__ . '/src/MembershipMailAction.php';
    }
});

Kirby::plugin('sfb/membership', [
    'options' => [
        // e-mail address(es) of the membership administration which receive the applications (page 'Mitglied werden'): a single address,
        // several addresses separated by comma or a list (all of them are recipients of the same e-mail, they see each other, unlike with bcc).
        // Set 'sfb.membership.recipient' in the (gitignored) site/config/config.php. As long as it is empty the form rejects every submission.
        'recipient' => null,
        // optional: e-mail address(es) which receive a blind copy (BCC) of every application, a single address,
        // several addresses separated by comma or a list. Set 'sfb.membership.bcc' in the (gitignored) site/config/config.php.
        'bcc' => null,
        // path of the PDF form which is filled in. Empty: data/beitrittserklarung_stand_03.2026.pdf in the project folder
        'template' => null,
    ],
    // rules of the form fields, see site/controllers/membership.php
    'validators' => [
        'membershipGroups' => fn ($value) => MembershipApplication::validGroups($value),
        'membershipPassive' => fn ($value) => MembershipApplication::validPassiveExclusive($value),
        'membershipFamily' => fn ($value) => MembershipApplication::validFamily($value),
        'membershipIban' => fn ($value) => MembershipApplication::validIban($value),
        'membershipBic' => fn ($value) => MembershipApplication::validBic($value),
        'membershipEntryDate' => fn ($value) => MembershipApplication::isEntryDate($value),
        'membershipBirthDate' => fn ($value) => MembershipApplication::isBirthDate($value),
    ],
]);

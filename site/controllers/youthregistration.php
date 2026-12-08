<?php
use Uniform\Form;

/**
 * Registration of young football players ("Anmeldung" below "Fußball > Jugend").
 *
 * Interested children or their parents leave name, year of birth and contact data. The registration is sent to the
 * e-mail address configured in the config.php (option sfb.youth.recipient, optional blind copy: sfb.youth.bcc),
 * see plugin sfb-youth (YouthRegistrationMailAction, YouthRegistration).
 */
return function ($site, $pages, $page) {
    $form = new Form([
        'kind' => [
            'rules' => ['required', 'maxLength' => 100],
            'message' => 'Bitte geben Sie den Namen des Kindes an.',
        ],
        'jahrgang' => [
            'rules' => ['required', 'youthBirthYear'],
            // one message per rule (same order as the rules above)
            'message' => [
                'Bitte wählen Sie den Jahrgang des Kindes aus.',
                'Bitte wählen Sie einen Jahrgang aus der Liste.',
            ],
        ],
        'email' => [
            'rules' => ['required', 'email', 'maxLength' => 200],
            'message' => 'Bitte geben Sie eine gültige E-Mail Adresse an.',
        ],
        'telefon' => [
            'rules' => ['required', 'match' => '/^[0-9 +\-\/().]{5,30}$/'],
            'message' => 'Bitte geben Sie eine gültige Telefonnummer an.',
        ],
        // optional: questions or remarks of the parents
        'nachricht' => [
            'rules' => ['maxLength' => 5000],
            'message' => 'Die Fragen bzw. Anmerkungen sind zu lang (höchstens 5000 Zeichen).',
        ],
        'dataDeclaration' => [
            'rules' => ['required'],
            'message' => 'Bitte bestätigen Sie die Einwilligung zur Verarbeitung der personenbezogenen Daten.',
        ],
    ]);

    if (r::is('POST')) {
        $form->guard()
            ->turnstileGuard(['action' => 'youth-registration'])
            ->youthRegistrationMailAction()
            ->done();
    }

    return [
        'form' => $form,
        'birthYears' => YouthRegistration::birthYears(),
    ];
};

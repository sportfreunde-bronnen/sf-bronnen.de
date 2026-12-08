<?php
use Uniform\Form;
return function ($site, $pages, $page) {
    $form = new Form([
        'vorname' => [
            'rules' => ['required'],
            'message' => 'Bitte geben Sie Ihren Namen an.',
        ],
        'nachname' => [],
        'empfaenger' => [
            'rules' => ['required'],
            'message' => 'Bitte wählen Sie einen Empfänger aus.',
        ],
        'email' => [
            'rules' => ['required', 'email'],
            'message' => 'Bitte geben Sie eine gültige E-Mail Adresse an.',
        ],
        'nachricht' => [
            'rules' => ['required'],
            'message' => 'Bitte geben Sie eine Anfrage ein.'
        ],
        'dataDeclaration' => [
            'rules' => ['required'],
            'message' => 'Bitte bestätigen Sie die Einwilligung zur Nutzung Ihrer personenbezogenen Daten'
        ]
    ]);

    if (r::is('POST')) {
        // Only the contact persons of the Panel (page 'Kontakt', field 'Ansprechpartner') are valid recipients.
        // The form submits an opaque id, the action looks up the address in this list and rejects every other value.
        $form->guard()->turnstileGuard(['action' => 'contact'])->phpMailerAction([
            'recipients' => ContactRecipients::emails($page),
        ]);
    }
    return compact('form');
};
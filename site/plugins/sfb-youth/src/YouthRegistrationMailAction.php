<?php

namespace Uniform\Actions;

use PHPMailer\PHPMailer\PHPMailer;
use Uniform\Exceptions\PerformerException;

/**
 * Sends a registration of a young football player (see site/controllers/youthregistration.php) to the youth leaders.
 *
 * The recipient(s) are not part of the form but configured in the config.php (option sfb.youth.recipient),
 * optional blind copies (BCC) go to the addresses of the option sfb.youth.bcc.
 *
 * This file is loaded on demand by the plugin sfb-youth, because it extends the PhpMailerAction
 * of the plugin uniform-actions, which is loaded after the plugin sfb-youth.
 */
class YouthRegistrationMailAction extends PhpMailerAction
{
    public function perform()
    {
        try {
            $recipients = \YouthRegistration::recipients();

            if ($recipients === []) {
                error_log('Youth registration: sfb.youth.recipient is not configured.');
                $this->fail('Die Anmeldung ist derzeit nicht verfügbar. Bitte versuchen Sie es später erneut.');
            }

            // raw (not HTML-escaped) data
            $registration = \YouthRegistration::fromFormData($this->form->data('', '', false));

            $mail = $this->createMailer('sf-bronnen.de - Jugendfußball');
            foreach ($recipients as $recipient) {
                $mail->addAddress($recipient);
            }

            foreach (\YouthRegistration::bcc() as $bcc) {
                $mail->addBCC($bcc);
            }

            $mail->addReplyTo($registration['email'], 'Eltern von ' . $registration['kind']);
            $mail->isHTML(true);
            $mail->Subject = $this->subject($registration);
            $mail->Body = $this->htmlBody($registration);
            $mail->AltBody = $this->textBody($registration);

            if (!$this->deliver($mail)) {
                throw new \Exception('Fehler beim Versenden der E-Mail: ' . $mail->ErrorInfo);
            }
        } catch (PerformerException $e) {
            throw $e;
        } catch (\Throwable $e) {
            error_log('Youth registration failed: ' . get_class($e) . ': ' . $e->getMessage());
            $this->fail('Leider ist ein technischer Fehler aufgetreten. Bitte versuchen Sie es später erneut.');
        }
    }

    /**
     * Send the e-mail
     */
    protected function deliver(PHPMailer $mail): bool
    {
        return $mail->send();
    }

    protected function subject(array $registration): string
    {
        // no line breaks in a header
        $child = trim(preg_replace('/\s+/', ' ', $registration['kind']));

        return 'Neue Jugend-Anmeldung: ' . $child . ' (Jahrgang ' . $registration['jahrgang'] . ')';
    }

    /**
     * Summary of the registration: list of sections, each with its lines (label => value)
     *
     * @return array<string, array<int, array{0: string, 1: string}>>
     */
    protected function summary(array $registration): array
    {
        $child = [
            ['Name des Kindes', $registration['kind']],
            ['Jahrgang', $registration['jahrgang']],
        ];

        if ($registration['altersklasse'] !== null) {
            $child[] = ['Voraussichtliche Altersklasse', $registration['altersklasse']];
        }

        $summary = [
            'Kind' => $child,
            'Kontakt' => [
                ['E-Mail', $registration['email']],
                ['Telefon', $registration['telefon'] !== '' ? $registration['telefon'] : '-'],
            ],
        ];

        // optional field of the form: only if the parents wrote something
        if ($registration['nachricht'] !== '') {
            $summary['Fragen und Anmerkungen'] = [['', $registration['nachricht']]];
        }

        $summary['Einwilligung'] = [
            ['Datenschutz', 'Einwilligung zur Verarbeitung der personenbezogenen Daten erteilt am ' . $registration['datum']],
        ];

        return $summary;
    }

    protected function htmlBody(array $registration): string
    {
        $escape = fn (string $text): string => htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

        $html = '<p>Hallo,</p>'
            . '<p>über das Formular &quot;Anmeldung&quot; im Bereich Jugendfußball auf sf-bronnen.de ging eine neue Anmeldung ein. '
            . 'Bitte nehmt Kontakt mit den Eltern auf und vermittelt das Kind an den passenden Trainer.</p>';

        foreach ($this->summary($registration) as $title => $lines) {
            $html .= '<h3 style="margin:1.2em 0 0.4em;font-size:1.05em;">' . $escape($title) . '</h3>'
                . '<table cellpadding="3" cellspacing="0" style="border-collapse:collapse;">';

            foreach ($lines as [$label, $value]) {
                $html .= '<tr>';

                // a line without label (free text) only has the value
                if ($label !== '') {
                    $html .= '<td style="vertical-align:top;color:#555;padding-right:1em;white-space:nowrap;">' . $escape($label) . '</td>';
                }

                $html .= '<td style="vertical-align:top;"><b>' . nl2br($escape($value)) . '</b></td></tr>';
            }

            $html .= '</table>';
        }

        $html .= '<hr style="margin-top:1.5em;"/>'
            . '<p>Ihr könnt direkt auf diese E-Mail antworten. Ihr antwortet dann direkt den Eltern.</p>';

        return $html;
    }

    protected function textBody(array $registration): string
    {
        $text = "Hallo,\n\n"
            . "über das Formular \"Anmeldung\" im Bereich Jugendfußball auf sf-bronnen.de ging eine neue Anmeldung ein. "
            . "Bitte nehmt Kontakt mit den Eltern auf und vermittelt das Kind an den passenden Trainer.\n";

        foreach ($this->summary($registration) as $title => $lines) {
            $text .= "\n" . $title . "\n" . str_repeat('-', mb_strlen($title)) . "\n";

            foreach ($lines as [$label, $value]) {
                // a line without label (free text): just the value, otherwise "label: value"
                $text .= ($label === '' ? '' : $label . ': ') . $value . "\n";
            }
        }

        $text .= "\nIhr könnt direkt auf diese E-Mail antworten. Ihr antwortet dann direkt den Eltern.\n";

        return $text;
    }
}

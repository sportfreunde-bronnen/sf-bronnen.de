<?php

namespace Uniform\Actions;

use C;
use PHPMailer\PHPMailer\PHPMailer;
use GuzzleHttp\Client;

class PhpMailerAction extends Action
{
    /**
     * Create a mailer which sends via the SMTP account configured in the config.php
     *
     * @param string $fromName Sender name
     * @return PHPMailer
     */
    protected function createMailer($fromName = 'sf-bronnen.de - Kontaktformular')
    {
        $mail = new PHPMailer;
        $mail->isSMTP();
        //$mail->SMTPDebug = true;
        $mail->Host = c::get('mailerHost');
        $mail->SMTPAuth = true;
        $mail->Username = c::get('mailerFrom');
        $mail->Password = c::get('mailerPassword');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = c::get('MailerSSLPort');
        $mail->CharSet = 'UTF-8';

        $mail->setFrom(c::get('mailerFrom'), $fromName);

        return $mail;
    }

    /**
     * E-mail address of the recipient which the visitor has chosen in the contact form.
     *
     * The form submits an id (see ContactRecipients), never an address. Only ids of the option 'recipients'
     * (id => e-mail address, the contact persons of the Panel) are accepted, everything else makes the action fail.
     * That prevents the use of the form as mail relay by manipulating the HTML.
     *
     * @param mixed $choice Submitted value of the field 'empfaenger'
     * @return string
     * @throws \Exception if the option 'recipients' is missing
     */
    protected function getRecipient($choice)
    {
        $allowed = $this->requireOption('recipients');

        if (!is_string($choice) || !array_key_exists($choice, $allowed) || !is_string($allowed[$choice])) {
            $this->fail('Der gewählte Empfänger ist ungültig. Bitte laden Sie die Seite neu und wählen Sie den Empfänger erneut aus.', 'empfaenger');
        }

        return $allowed[$choice];
    }

    public function perform()
    {
        // raw data, the recipient is resolved before anything else and must never be taken over from the form
        $rawData = $this->form->data('', '', false);
        $recipient = $this->getRecipient($rawData['empfaenger'] ?? null);

        try {

            // HTML-escaped data for the HTML body, raw data for the addresses
            $data = $this->form->data();

            $mail = $this->createMailer();
            $mail->addAddress($recipient);
            $mail->addReplyTo($rawData['email']);

            $mail->isHTML(true);

            $body = <<<EOM
Hallo,

über das sf-bronnen.de Kontaktformular ging folgende Anfrage für Dich ein:
<hr/>
Von: {$data['vorname']} {$data['nachname']}
E-Mail Adresse: {$data['email']}

Anfrage:
{$data['nachricht']}
<hr/>

Du kannst direkt auf diese E-Mail antworten. Du antwortest dann direkt dem Anfragenden.
EOM;

            $mail->Subject = 'Neue Anfragen über das sf-bronnen.de Kontaktformular';

            $mail->Body = nl2br($body);

            if(!$mail->send()) {
                throw new \Exception('Fehler beim Versenden der E-Mail');
            }

        } catch (\Exception $e) {
            $this->fail($e->getMessage());
        }
    }
}

/**
 * Sends a request of the SVZ contact form (see site/controllers/svzcontact.php).
 *
 * The recipient(s) are not part of the form but configured in the config.php (option sfb.svz.recipient).
 */
class SvzMailAction extends PhpMailerAction
{
    public function perform()
    {
        try {

            $recipients = \SvzDomain::recipients();

            if ($recipients === []) {
                error_log('SVZ contact form: sfb.svz.recipient is not configured.');
                throw new \Exception('Das Kontaktformular ist derzeit nicht verfügbar. Bitte versuchen Sie es später erneut.');
            }

            // HTML-escaped data for the HTML body, raw data for the addresses and the subject
            $data = $this->form->data();
            $rawData = $this->form->data('', '', false);

            $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $rawData['datum']);
            $weekdays = ['Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag', 'Sonntag'];
            $dateText = $date->format('d.m.Y') . ' (' . $weekdays[(int) $date->format('N') - 1] . ')';
            $package = \SvzPage::PACKAGES[$rawData['paket']]['title'] ?? $data['paket'];
            $room = \SvzPage::ROOMS[$rawData['raum']]['title'] ?? $data['raum'];
            $yesNo = ['ja' => 'Ja', 'nein' => 'Nein'];
            $phone = $data['telefon'] !== '' ? $data['telefon'] : '-';
            $member = $yesNo[$rawData['mitglied']] ?? $data['mitglied'];
            $service = $yesNo[$rawData['servicekraft']] ?? $data['servicekraft'];

            $mail = $this->createMailer('sf-bronnen.de - SVZ Anfrage');
            foreach ($recipients as $recipient) {
                $mail->addAddress($recipient);
            }

            foreach (\SvzDomain::bcc() as $bcc) {
                $mail->addBCC($bcc);
            }

            $mail->addReplyTo($rawData['email'], trim($rawData['vorname'] . ' ' . $rawData['nachname']));

            $mail->isHTML(true);

            $body = <<<EOM
Hallo,

über das SVZ Kontaktformular ging folgende Anfrage für Dich ein:
<hr/>
Wunschtermin: <b>{$dateText}</b>
Paket: {$package}
Raum: {$room}
Aktives Mitglied: {$member}
Servicekraft gewünscht: {$service}

Von: {$data['vorname']} {$data['nachname']}
E-Mail Adresse: {$data['email']}
Telefon: {$phone}

Nachricht:
{$data['nachricht']}
<hr/>

Du kannst direkt auf diese E-Mail antworten. Du antwortest dann direkt dem Anfragenden.
EOM;

            $mail->Subject = 'Neue SVZ-Anfrage für den ' . $date->format('d.m.Y');

            $mail->Body = nl2br($body);

            if (!$mail->send()) {
                throw new \Exception('Fehler beim Versenden der E-Mail');
            }

        } catch (\Exception $e) {
            $this->fail($e->getMessage());
        }
    }
}

class CertificateAction extends Action
{
    public function perform()
    {
        try {

            $client = new Client(['base_uri' => c::get('backendApiUri')]);

            // raw (not HTML-escaped) data, because it is sent as JSON
            $data = $this->form->data('', '', false);

            $response = $client->request('POST', '/api/certificate', ['json' => [
                'address' => $data['address'],
                'email' => $data['email']
            ]]);

            if ($response->getStatusCode() !== 200) {
                throw new \Exception("Leider ist ein technischer Fehler aufgetreten. Bitte versuche es erneut!");
            }

        } catch (\Exception $e) {
            $this->fail($e->getMessage());
        }
    }
}

<?php

use Kirby\Cms\Page;
use Kirby\Toolkit\V;

/**
 * Recipients of the contact form (see site/controllers/contact.php, site/templates/contact.php).
 *
 * The visitor may only choose one of the contact persons which are maintained in the Kirby Panel (structure field
 * 'ansprechpartner' of the page 'Kontakt'). The form never contains an e-mail address: every contact person gets an
 * opaque id, the form submits that id and the server looks up the address again. Unknown ids are rejected, so it is not
 * possible to send e-mails to arbitrary addresses (mail relay) by manipulating the HTML of the form.
 *
 * The id is derived from name, task and address of the contact person. Changing one of them in the Panel invalidates
 * the id, a form which was opened before the change has to be reloaded.
 */
class ContactRecipients
{
    /**
     * Contact persons of the page with a valid e-mail address, indexed by their id.
     *
     * @return array<string, array{id: string, name: string, aufgabe: string, email: string, shortcut: string}>
     */
    public static function all(Page $page): array
    {
        $contacts = [];

        foreach ($page->ansprechpartner()->toStructure() as $item) {
            $email = trim((string) $item->email()->value());

            if ($email === '' || !V::email($email)) {
                continue;
            }

            $name = trim((string) $item->name()->value());
            $aufgabe = trim((string) $item->aufgabe()->value());
            $id = static::id($name, $aufgabe, $email);

            $contacts[$id] = [
                'id' => $id,
                'name' => $name,
                'aufgabe' => $aufgabe,
                'email' => $email,
                'shortcut' => trim((string) $item->shortcut()->value()),
            ];
        }

        return $contacts;
    }

    /**
     * E-mail addresses of the contact persons indexed by their id. This is the whitelist of the mail action.
     *
     * @return array<string, string>
     */
    public static function emails(Page $page): array
    {
        return array_map(fn (array $contact) => $contact['email'], static::all($page));
    }

    /**
     * Id of the contact person with the given shortcut (e.g. for the link '?rec=svz') or null.
     */
    public static function idByShortcut(Page $page, $shortcut): ?string
    {
        if (!is_string($shortcut) || trim($shortcut) === '') {
            return null;
        }

        foreach (static::all($page) as $id => $contact) {
            if ($contact['shortcut'] !== '' && strcasecmp($contact['shortcut'], trim($shortcut)) === 0) {
                return $id;
            }
        }

        return null;
    }

    /**
     * Opaque id of a contact person. It does not reveal the e-mail address.
     */
    protected static function id(string $name, string $aufgabe, string $email): string
    {
        return substr(hash('sha256', implode("\0", [$name, $aufgabe, strtolower($email)])), 0, 16);
    }
}

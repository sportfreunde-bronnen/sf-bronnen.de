<?php

use Kirby\Cms\App;
use Kirby\Toolkit\V;

/**
 * Definitions and validation of the registration of young football players ("Anmeldung" below "Fußball > Jugend").
 *
 * Interested children (or their parents) leave name, year of birth, contact data and optionally questions or remarks. The youth leaders get the
 * registration by e-mail, get in touch with the parents and bring the child together with the trainer of the matching team.
 *
 * Options (see sfb-youth/index.php):
 * - sfb.youth.recipient: e-mail address(es) which receive the registrations
 * - sfb.youth.bcc:       optional, e-mail address(es) which receive a blind copy of every registration
 */
class YouthRegistration
{
    /**
     * Youngest and oldest age (in years within the season, i.e. season year minus year of birth) which can be chosen as year of birth.
     * 18 is the oldest year of the A-Junioren.
     */
    public const MIN_AGE = 3;
    public const MAX_AGE = 18;

    /**
     * Age groups of the youth football: age within the season (season year minus year of birth) => name of the group.
     * The groups are the same as on the page "Jugend > Informationen" (season 2026/27: A-Junioren 2008/2009, ..., Bambini 2020/2021).
     * When the age groups of the youth football change, this list has to be adapted.
     */
    public const AGE_GROUPS = [
        [17, 18, 'A-Junioren'],
        [15, 16, 'B-Junioren'],
        [13, 14, 'C-Junioren'],
        [11, 12, 'D-Junioren'],
        [9, 10, 'E-Junioren'],
        [7, 8, 'F-Junioren'],
        [0, 6, 'Bambini'],
    ];

    /**
     * Read an option of the sfb-youth plugin.
     *
     * Kirby's option() does not find a value that is written as nested array in the config.php
     * ('sfb' => ['youth' => ['recipient' => ...]]) because the defaults of the plugin are
     * registered under the key 'sfb.youth' and shadow it. Therefore all notations are
     * supported (first match wins):
     * 1. flat key in the config.php: 'sfb.youth.recipient' => ...
     * 2. nested array in the config.php: 'sfb' => ['youth' => ['recipient' => ...]]
     * 3. default of the plugin (see sfb-youth/index.php)
     *
     * @param string $key Option name without the 'sfb.youth.' prefix
     * @param mixed $default
     * @return mixed
     */
    public static function option(string $key, $default = null)
    {
        $options = App::instance()->options();
        $flatKey = 'sfb.youth.' . $key;

        if (isset($options[$flatKey])) {
            return $options[$flatKey];
        }

        if (isset($options['sfb']) && is_array($options['sfb']) && isset($options['sfb']['youth'][$key])) {
            return $options['sfb']['youth'][$key];
        }

        if (isset($options['sfb.youth']) && is_array($options['sfb.youth']) && isset($options['sfb.youth'][$key])) {
            return $options['sfb.youth'][$key];
        }

        return $default;
    }

    /**
     * E-mail addresses which receive the registrations (option sfb.youth.recipient).
     * The option is a single address, several addresses separated by comma/semicolon or a list of addresses.
     * Invalid addresses are ignored, an empty list means that the option is not configured (or contains no valid address).
     *
     * @return string[]
     */
    public static function recipients(): array
    {
        return static::addresses(static::option('recipient'));
    }

    /**
     * E-mail addresses which receive a blind copy (BCC) of every registration (option sfb.youth.bcc).
     * The option is a single address, several addresses separated by comma/semicolon or a list of addresses.
     * Invalid addresses are ignored.
     *
     * @return string[]
     */
    public static function bcc(): array
    {
        return static::addresses(static::option('bcc'));
    }

    /**
     * Valid, unique e-mail addresses of an option value: a single address, several addresses separated
     * by comma/semicolon/whitespace or a list of addresses. Invalid addresses are ignored.
     *
     * @param mixed $value
     * @return string[]
     */
    protected static function addresses($value): array
    {
        if (is_string($value)) {
            $value = preg_split('/[\s,;]+/', $value, -1, PREG_SPLIT_NO_EMPTY);
        }

        if (!is_array($value)) {
            return [];
        }

        $addresses = [];

        foreach ($value as $address) {
            $address = is_string($address) ? trim($address) : '';

            if ($address !== '' && V::email($address)) {
                $addresses[strtolower($address)] ??= $address;
            }
        }

        return array_values($addresses);
    }

    /**
     * Years of birth which can be chosen (youngest first), calculated with the season of the date (default: today)
     *
     * @return int[]
     */
    public static function birthYears(?DateTimeInterface $date = null): array
    {
        $season = static::seasonYear($date);

        return range($season - static::MIN_AGE, $season - static::MAX_AGE);
    }

    /**
     * Is the value one of the years of birth which can be chosen?
     */
    public static function validBirthYear($value): bool
    {
        if (is_int($value)) {
            $value = (string) $value;
        }

        return is_string($value)
            && preg_match('/^\d{4}$/', $value) === 1
            && in_array((int) $value, static::birthYears(), true);
    }

    /**
     * First year of the season which includes the date: a season starts in July
     */
    public static function seasonYear(?DateTimeInterface $date = null): int
    {
        $date ??= new DateTimeImmutable();

        return (int) $date->format('Y') - ((int) $date->format('n') < 7 ? 1 : 0);
    }

    /**
     * Name of the age group (e.g. "D-Junioren") a child of the year of birth plays in during the current season,
     * null if the year of birth is outside of the youth football
     */
    public static function ageGroup(int $birthYear, ?DateTimeInterface $date = null): ?string
    {
        $age = static::seasonYear($date) - $birthYear;

        foreach (static::AGE_GROUPS as [$from, $to, $name]) {
            if ($age >= $from && $age <= $to) {
                return $name;
            }
        }

        return null;
    }

    /**
     * Normalized registration from the (raw, not HTML-escaped) data of the form
     *
     * @param array $data
     * @return array<string, mixed>
     */
    public static function fromFormData(array $data): array
    {
        $text = fn (string $key): string => trim((string) ($data[$key] ?? ''));
        $birthYear = $text('jahrgang');

        return [
            'kind' => $text('kind'),
            'jahrgang' => $birthYear,
            'altersklasse' => static::validBirthYear($birthYear) ? static::ageGroup((int) $birthYear) : null,
            'email' => $text('email'),
            'telefon' => $text('telefon'),
            'nachricht' => $text('nachricht'),
            'datum' => date('d.m.Y'),
        ];
    }
}

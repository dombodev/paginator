<?php

namespace Classes;

/**
 * Search and sort for the sources that hold their records in memory. Follows the rules
 * of the database: a match anywhere in the name or email, ignoring case and accents
 */
class RecordQuery
{
    /**
     * @param array<mixed> $records
     * @return array<mixed>
     */
    public static function apply(array $records, string $search, string $sort): array
    {
        if ($search !== '') {
            $needle = self::fold($search);
            $records = array_values(array_filter(
                $records,
                fn (array $record): bool => str_contains(self::fold(self::fullName($record)), $needle)
                    || str_contains(self::fold($record['email'] ?? ''), $needle)
            ));
        }

        if ($sort !== '') {
            $direction = $sort === 'nameDesc' ? -1 : 1;
            usort($records, fn (array $a, array $b): int => $direction * (self::sortKey($a) <=> self::sortKey($b)));
        }

        return $records;
    }

    /** @param array<mixed> $record */
    private static function fullName(array $record): string
    {
        return trim(($record['first_name'] ?? '') . ' ' . ($record['last_name'] ?? ''));
    }

    /**
     * @param array<mixed> $record
     * @return array{string, string}
     */
    private static function sortKey(array $record): array
    {
        return [self::fold($record['first_name'] ?? ''), self::fold($record['last_name'] ?? '')];
    }

    /**
     * Lower case without accents. An accented letter's HTML entity starts with the plain
     * letter (Š is &Scaron;), which avoids needing the intl extension
     */
    private static function fold(string $text): string
    {
        $entities = htmlentities($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = preg_replace(
            '/&([a-z]{1,2})(?:acute|breve|caron|cedil|circ|dblac|dot|grave|lig|macr|ogon|ring|slash|strok'
                . '|tilde|uml);/i',
            '$1',
            $entities
        );

        return mb_strtolower(html_entity_decode((string) $plain, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
}

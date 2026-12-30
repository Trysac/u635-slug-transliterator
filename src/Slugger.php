<?php

declare(strict_types=1);

namespace Trysac\SlugTransliterator;

/**
 * Converts text into URL-safe slugs using transliteration tables and optional language-specific rules.
 */
final class Slugger
{
    /**
     * Converts the given text into a slug.
     *
     * @param string $input the text to slugify, must be valid UTF-8
     * @param string|null $language optional language code (e.g. 'de') for language-specific transliteration; null uses default rules
     * @param int|null $maxLength optional maximum length of the resulting slug; when set, the slug is truncated at the last word boundary if possible, otherwise cut at exactly maxLength characters; must be positive if provided
     * @param string $fallback returned when the slug would be empty (after removing all characters); must not be empty
     *
     * @return string the slug consisting of lowercase ASCII letters, digits and single hyphens between words, or $fallback exactly as given (cut to $maxLength); never empty
     *
     * @throws \InvalidArgumentException if the input is not valid UTF-8, if maxLength is not positive, or if fallback is empty
     */
    public static function slug(string $input, ?string $language = null, ?int $maxLength = null, string $fallback = 'n-a'): string
    {
        if ($maxLength !== null && $maxLength <= 0) {
            throw new \InvalidArgumentException('maxLength must be greater than 0');
        }
        if ('' === $fallback) {
            throw new \InvalidArgumentException('fallback must not be empty');
        }

        $processed = self::process($input, $language);
        $slug = $processed['slug'];

        if ('' === $slug) {
            $slug = $fallback;
        }

        if ($maxLength !== null) {
            $slug = self::truncate($slug, $maxLength);
        }

        return $slug;
    }

    /**
     * Returns the list of characters from the input that had no transliteration rule and were therefore removed.
     *
     * @param string $input the text to analyse
     * @param string|null $language optional language code; null uses default rules
     *
     * @return list<string> the removed characters in input order; duplicates are preserved
     *
     * @throws \InvalidArgumentException if the input is not valid UTF-8
     */
    public static function explain(string $input, ?string $language = null): array
    {
        $processed = self::process($input, $language);
        return $processed['removed'];
    }

    /**
     * Generates a unique slug by appending a numeric suffix until the $exists callback returns false.
     *
     * @param string $base the base slug (should already be a slug); if empty, the $fallback is used
     * @param callable(string): bool $exists a callback that receives a candidate slug and returns true if it already exists; it must return false for some candidate, or the search does not end
     * @param int|null $maxLength optional maximum length of the final slug; the base part is truncated to fit the suffix; must be positive if provided
     * @param string $fallback used when $base is empty; must not be empty
     *
     * @return string a slug the callback reported as free: $base (cut to $maxLength), or $base with "-2", "-3", ... appended
     *
     * @throws \InvalidArgumentException if $maxLength is not positive, if $fallback is empty, or if $maxLength is too small to hold a suffix
     */
    public static function unique(string $base, callable $exists, ?int $maxLength = null, string $fallback = 'n-a'): string
    {
        if ($maxLength !== null && $maxLength <= 0) {
            throw new \InvalidArgumentException('maxLength must be greater than 0');
        }
        if ('' === $fallback) {
            throw new \InvalidArgumentException('fallback must not be empty');
        }

        if ('' === $base) {
            $base = $fallback;
        }

        $first = null === $maxLength ? $base : self::truncate($base, $maxLength);
        if (false === $exists($first)) {
            return $first;
        }

        $suffix = 2;
        while (true) {
            $candidate = self::makeUniqueCandidate($base, $suffix, $maxLength);
            if (false === $exists($candidate)) {
                return $candidate;
            }
            ++$suffix;
        }
    }

    /**
     * Internal: processes the input into a raw slug and a list of removed characters.
     *
     * @return array{slug: string, removed: list<string>}
     */
    private static function process(string $input, ?string $language): array
    {
        if (1 !== preg_match('//u', $input)) {
            throw new \InvalidArgumentException('invalid UTF-8');
        }

        $chars = preg_split('//u', $input, -1, PREG_SPLIT_NO_EMPTY);
        if (false === $chars) {
            $chars = [];
        }
        $mapping = LanguageRules::mapping($language);
        $slug = '';
        $removed = [];
        $separatorRun = false;

        $consumed = false;
        foreach ($chars as $index => $char) {
            if ($consumed) {
                $consumed = false;
                continue;
            }
            $pair = $char . ($chars[$index + 1] ?? '');
            if ($pair !== $char && isset($mapping[$pair])) {
                $slug .= $mapping[$pair];
                $separatorRun = false;
                $consumed = true;
                continue;
            }

            if (1 === preg_match('/^[\p{Z}\p{Pd}\s_]$/Du', $char)) {
                if ('' !== $slug && !$separatorRun) {
                    $slug .= '-';
                    $separatorRun = true;
                }
                continue;
            }

            if (ctype_alnum($char) && ord($char) < 128) {
                $slug .= strtolower($char);
                $separatorRun = false;
                continue;
            }

            if (isset($mapping[$char])) {
                $mapped = $mapping[$char];
                if ('' !== $mapped) {
                    $slug .= $mapped;
                    $separatorRun = false;
                }
                continue;
            }

            $removed[] = $char;
        }

        $slug = trim($slug, '-');
        $collapsed = preg_replace('/-{2,}/', '-', $slug);
        if (null !== $collapsed) {
            $slug = $collapsed;
        }

        return ['slug' => $slug, 'removed' => $removed];
    }

    /**
     * Truncates a slug to the given maximum length without cutting a word if possible.
     */
    private static function truncate(string $slug, int $maxLength): string
    {
        if (strlen($slug) <= $maxLength) {
            return $slug;
        }

        $truncated = substr($slug, 0, $maxLength);
        if ('-' === $slug[$maxLength]) {
            return $truncated;
        }

        $lastHyphen = strrpos($truncated, '-');

        if (false !== $lastHyphen && $lastHyphen > 0) {
            return substr($truncated, 0, $lastHyphen);
        }

        return $truncated;
    }

    /**
     * Builds a unique candidate by appending a suffix, truncating the base if necessary to respect maxLength.
     */
    private static function makeUniqueCandidate(string $base, int $suffix, ?int $maxLength): string
    {
        $candidate = $base . '-' . $suffix;
        if (null === $maxLength) {
            return $candidate;
        }

        $needed = strlen('-' . $suffix);
        if (strlen($candidate) > $maxLength) {
            $baseLength = $maxLength - $needed;
            if ($baseLength < 1) {
                throw new \InvalidArgumentException('maxLength is too small to append a unique suffix');
            }
            $basePart = substr($base, 0, $baseLength);
            $basePart = rtrim($basePart, '-');
            $candidate = $basePart . '-' . $suffix;
        }

        return $candidate;
    }
}

# Architecture

## Purpose

The `slug-transliterator` library converts arbitrary Unicode text into URL-safe slugs. It is designed to be deterministic, side-effect-free, and independent of server locale or external extensions (notably `intl`).

## Components

### `Slugger`

Static facade providing the main public API:

- `slug()` — transliterates, lowercases, normalizes separators, applies `maxLength` and `fallback`.
- `explain()` — returns the list of characters removed because they had no mapping.
- `unique()` — appends numeric suffixes to generate unique slugs, respecting `maxLength`.

### `LanguageRules`

Contains the transliteration tables:

- A default mapping that covers common Latin, Greek, and Cyrillic characters.
- Language-specific overrides (currently `'de'` for German umlauts and sharp s).
- Combining diacritical marks (U+0300–U+036F) are mapped to empty strings, and the pairs whose rule differs from the base letter have their own entry, so composed and decomposed forms produce the same slug.

## Algorithm

1. Validate input as UTF-8 using PCRE (`preg_match('//u', ...)`) and throw `InvalidArgumentException` on failure.
2. Split input into Unicode code points.
3. For each code point:
   - A letter and combining mark with a rule of their own (German umlauts, `й`) are replaced together.
   - Unicode whitespace, dashes and underscore are treated as word boundaries, collapsed into a single hyphen.
   - ASCII alphanumerics are lowercased and kept.
   - If a mapping exists, the mapped string (possibly empty) replaces the character.
   - If no mapping exists, the character is recorded as removed and skipped.
4. Trim leading/trailing hyphens and collapse consecutive hyphens.
5. If the result is empty, use the `fallback`.
6. Apply `maxLength` by keeping the whole words that fit; a single longer word is cut exactly at the limit.

## Design decisions

- **No external dependencies**: The transliteration tables are embedded to avoid locale or extension dependencies.
- **Static methods**: The library is stateless and pure; static methods make usage concise.
- **`explain()`**: Removed characters are collected during processing and exposed to help users debug unexpected removals.
- **`unique()` truncation**: When `maxLength` is set, the base part is truncated to accommodate the suffix; no attempt is made to cut at word boundaries because the suffix is a technical addition, not a semantic word.

## Testing

Unit tests cover all acceptance criteria and property-based invariants (1000 generated strings with fixed seed). See `docs/TESTING.md` for gate details.

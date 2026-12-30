# Project record

## Objective

Convert text in Latin, Greek and Cyrillic scripts into URL slugs in PHP, with explicit transliteration tables per language, length limits and unique suffixes.

## Scope

In scope:

- `Slugger::slug()` and `Slugger::explain()` for Latin, Greek and Cyrillic transliteration.
- `Slugger::unique()` for numeric suffix generation.
- German language rules (`de`) for ä, ö, ü and ß.
- `maxLength` truncation, fallback slugs, and removal of characters with no rule.
- `LanguageRules::mapping()` for returning the transliteration tables.

Out of scope:

- Chinese, Japanese, Arabic and Hebrew scripts.
- Translation and language detection.
- External dependencies; the library uses only PHP's standard functions.

## Timeline

| Date | Event               |
| ---- | ------------------- |
| 2026 | Repository created. |

## Effort metrics

| Metric                  | Value               |
| ----------------------- | ------------------- |
| Tokens (input / output) | 1117126 / 74186     |
| Hours (human)           | pending measurement |
| Cost (USD)              | 0.1155              |

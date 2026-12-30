# Use embedded transliteration tables instead of intl or external libraries

Status: accepted (generated, pending human review)

## Context

The slug transliterator must work without the intl extension and must be deterministic regardless of server locale. It needs to handle Latin, Greek, and Cyrillic scripts and provide language-specific rules.

## Decision

We embed explicit transliteration tables in the LanguageRules class. The default table covers common characters from Latin-1 Supplement, Latin Extended-A, Greek, and Cyrillic, plus combining diacritical marks mapped to empty strings. Language-specific overrides (currently only German) are applied on top of the default. The Slugger class processes input character by character using these tables.

## Consequences

Pros: no dependencies, deterministic, works on any PHP 8.4+ with standard extensions. Cons: the tables are large and must be maintained manually; coverage is limited to characters we explicitly include. Invalid UTF-8 is rejected via PCRE. Unmapped characters are removed and reported by explain().

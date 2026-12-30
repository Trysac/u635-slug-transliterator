# Security

The library is designed to process untrusted text without I/O.

## Threat model

Defended:

- Arbitrary Unicode input is handled character by character. Invalid UTF-8 is rejected before processing with `InvalidArgumentException` carrying exactly `invalid UTF-8`.
- Characters with no transliteration rule are removed; `Slugger::explain()` can list them.
- The library performs no file, network, database or external-service access, has no state between calls and stores no secrets.
- When `Slugger::slug()` does not use a caller-supplied fallback, the result is restricted to lowercase ASCII letters, digits and single hyphens.
- Exception messages for invalid configuration are fixed phrases and do not include the input text.

Not defended:

- `maxLength` limits the returned slug, not the size of the input; the whole input is read and processed in memory first.
- The `fallback` argument and the `$base` argument of `Slugger::unique()` are not validated or sanitised. They are returned or used as given (the fallback is truncated when `maxLength` is set), so the caller must pass safe values. A non-ASCII or uppercase fallback can appear in the output.
- The transliteration tables cover Latin, Greek and Cyrillic characters and combining diacritical marks only; other scripts, such as Chinese, Japanese, Arabic and Hebrew, are removed as unmapped characters.

## Limits

- `maxLength` must be greater than 0 in `slug()` and `unique()`; otherwise `InvalidArgumentException` is thrown.
- `fallback` must not be empty; otherwise `InvalidArgumentException` is thrown.
- In `unique()`, when `maxLength` is set and a suffix is needed, `maxLength` must leave at least one character for the base part; otherwise `InvalidArgumentException` is thrown.
- `unique()` calls the callback until it returns `false`; a callback that never does so never ends.
- `unique()` assumes `$base` is already a slug; it does not run `slug()` on it.
- `LanguageRules::mapping()` recognises `'de'` case-insensitively; other language values return the default map.

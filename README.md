# slug-transliterator

Removing accents is not enough for a URL: German writes ü as ue, and cutting at a length leaves half a word. This library uses explicit transliteration tables per language, with no dependence on the server's locale.

## Installation

The package is not published on Packagist. Install it from the repository:

```bash
composer config repositories.slug-transliterator vcs https://github.com/Trysac/u635-slug-transliterator
composer require trysac/u635-slug-transliterator:dev-main
```

## Usage

```php
use Trysac\SlugTransliterator\Slugger;

echo Slugger::slug('Ñandú y café'); // nandu-y-cafe
echo Slugger::slug('Über Größe', language: 'de'); // ueber-groesse
echo Slugger::slug('Привет мир'); // privet-mir
echo Slugger::slug('Καλημέρα'); // kalimera
echo Slugger::slug('hello big world', maxLength: 10); // hello-big
echo Slugger::unique('post', fn($s) => in_array($s, ['post', 'post-2'], true)); // post-3
```

## Public API

- `Slugger::slug(string $input, ?string $language = null, ?int $maxLength = null, string $fallback = 'n-a'): string`
  Returns a lowercase ASCII slug with single hyphens between words. `language` `'de'` applies German rules (ä→ae, ö→oe, ü→ue, ß→ss); `null` or any other value uses the default tables for Latin, Greek and Cyrillic characters, and combining diacritical marks are removed. With `maxLength`, only whole words that fit are kept; one word longer than the limit is cut at exactly `maxLength` characters. If no output remains, `$fallback` is returned and then limited by `maxLength`. Throws `InvalidArgumentException` for invalid UTF-8 (`invalid UTF-8`), `maxLength <= 0` (`maxLength must be greater than 0`), or an empty fallback (`fallback must not be empty`).
- `Slugger::explain(string $input, ?string $language = null): array`
  Returns the characters with no transliteration rule, in input order (duplicates preserved). Throws `InvalidArgumentException` for invalid UTF-8.
- `Slugger::unique(string $base, callable $exists, ?int $maxLength = null, string $fallback = 'n-a'): string`
  Cuts `$base` to `maxLength` and returns it if the callback says it is free, otherwise appends `-2`, `-3`, ... until the callback returns false; a callback that never returns false never ends. An empty `$base` uses `$fallback`. With `maxLength`, the base is shortened to fit the suffix. Throws `InvalidArgumentException` for `maxLength <= 0`, an empty fallback, or a `maxLength` too small to leave at least one base character next to a suffix.
- `LanguageRules::mapping(?string $language = null): array`
  Returns the transliteration map as `character => replacement`. `'de'` merges German overrides; other values return the default map.

## Transliteration tables

- Separators: Unicode spaces and line breaks, every kind of dash, and `_`. A run of them gives one hyphen.
- Latin: accented letters lose the accent (`é` → `e`, `ế` → `e`, `ș` → `s`). Special letters: æ ae, œ oe, ß ss, þ th, ð d, đ d, ø o, ł l, ŋ ng, ĳ ij, ı i, ə e, ƒ f.
- Greek, with or without accents: α a, β b, γ g, δ d, ε e, ζ z, η i, ι i, κ k, λ l, μ m, ν n, ξ x, ο o, π p, ρ r, σ s, ς s, τ t, υ y, φ f, ω o, θ th, χ ch, ψ ps.
- Cyrillic: а a, б b, в v, г g, д d, е e, ё e, ж zh, з z, и i, й y, к k, л l, м m, н n, о o, п p, р r, с s, т t, у u, ф f, х h, ц ts, ч ch, ш sh, щ sch, ъ (removed), ы y, ь (removed), э e, ю yu, я ya, ґ g, є ye, і i, ї i, ў u, ђ dj, ѓ g, ѕ dz, ј j, љ lj, њ nj, ћ c, ќ k, џ dz, ѐ e, ѝ i.
- German (`de`): ä ae, ö oe, ü ue, ß ss.

A letter followed by a combining accent gives the same result as the single accented letter.
Any other character, such as `漢` or punctuation, has no rule: it is removed without leaving a hyphen (`and/or` → `andor`) and `Slugger::explain()` lists it.

## How to verify

```bash
composer install
php vendor/bin/phpunit
```

## Security

See [docs/SECURITY.md](docs/SECURITY.md) for the threat model and limits.

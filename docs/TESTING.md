# Testing

## Running

```sh
php vendor/bin/phpunit
```

## Policy

- Tests are PHPUnit tests in `tests/` with namespace `Trysac\SlugTransliterator\Tests`.
- Tests call the public API and assert exact return values or `InvalidArgumentException` messages.
- `SluggerTest::acceptanceExamples()` provides the input/expected pairs used by `testSlugAcceptance`.
- `SluggerTest::testPropertyIdempotence()` generates 1000 strings with `mt_srand(42)` and checks the slug against `/^[a-z0-9]+(-[a-z0-9]+)*$/` and that slugging the slug again returns the same value.
- `TextPropertiesTest` repeats slug-shape and idempotence checks for fixed inputs.
- No test uses the network or an external service.

## Tiers

There are no separate tiers or external-tool conformance tests in the repository. All tests run with the command above.

## Layout

- `tests/SluggerTest.php` — `Slugger::slug()`, `explain()`, `unique()`, error cases, composed/decomposed `é`, and the seeded property test.
- `tests/LanguageRulesTest.php` — default mapping, German overrides, and fallback to the default map for an unsupported language.
- `tests/TextTest.php` — whitespace and punctuation collapsing, letter/digit retention, fallback for untransliterable input, and separator normalisation.
- `tests/TextPropertiesTest.php` — slug shape (no leading, trailing or repeated hyphens) and idempotence on fixed inputs.
- `tests/ReadmeTest.php` — runs the README example as written and compares its output with its comments.

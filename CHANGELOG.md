# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project
adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- Added `Slugger` and `LanguageRules` classes for transliterating Latin, Greek, and Cyrillic text into URL slugs, with language-specific rules, length limits, unique suffixes, and UTF-8 validation.
- Initial project structure from the factory utility template.
- Added letters for Ukrainian, Belarusian, Serbian, Macedonian, Romanian, Vietnamese and polytonic Greek, and Unicode spaces and dashes as separators.

### Fixed

- `maxLength` keeps a word that ends exactly at the limit.
- `Slugger::unique()` checks the shortened slug it returns, not the full base.
- A letter with a combining mark follows the rule of the composed letter (`ü` with `de`, `й`).

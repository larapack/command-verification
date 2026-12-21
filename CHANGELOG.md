# Changelog

All notable changes to `larapack/command-verification` are documented in this file.

## [1.1.0] - Unreleased

### Added
- Support for Laravel 6 – 10 and PHP 7.2 – 8.3.
- A guide for moving to Laravel Prompts' `confirm()` or `ConfirmableTrait`.
- Test suite and GitHub Actions CI for Laravel 6 – 10.
- README badges, compatibility table, CHANGELOG and CONTRIBUTING guide.

### Fixed
- Calling `verify()` on a command without a `$verify` property no longer throws an "undefined property" error.
- The question no longer shows two answer hints (`[y|N]` and Laravel's own `(yes/no)`).

### Changed
- The class now lives in `src/Verifiable.php` with a standard PSR-4 autoloader. The namespace is unchanged.

## [1.0.0] - 2017-01-13

- Initial release.

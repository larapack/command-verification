# Command Verification

[![Latest Version on Packagist](https://img.shields.io/packagist/v/larapack/command-verification.svg?style=flat-square)](https://packagist.org/packages/larapack/command-verification)
[![Total Downloads](https://img.shields.io/packagist/dt/larapack/command-verification.svg?style=flat-square)](https://packagist.org/packages/larapack/command-verification)
[![PHP Version](https://img.shields.io/packagist/dependency-v/larapack/command-verification/php.svg?style=flat-square)](https://packagist.org/packages/larapack/command-verification)
[![Laravel](https://img.shields.io/badge/laravel-6%20%E2%80%93%2010-FF2D20.svg?style=flat-square&logo=laravel&logoColor=white)](#compatibility)
[![Tests](https://img.shields.io/github/actions/workflow/status/larapack/command-verification/tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/larapack/command-verification/actions/workflows/tests.yml)
[![License](https://img.shields.io/packagist/l/larapack/command-verification.svg?style=flat-square)](LICENSE)

Show a warning and ask the user to confirm before an Artisan command does something it can't undo.

![Command line example](resources/command-line-example.png)

> [!IMPORTANT]
> **On Laravel 10.17 or newer? Use the built-in tools instead.** [Laravel Prompts](https://laravel.com/docs/prompts#confirm) gives you `confirm()`, and Laravel's `ConfirmableTrait` gives you `confirmToProceed()`. This package supports Laravel 6 – 10 for older apps. See [moving to the built-in tools](#moving-to-the-built-in-tools).

## Installation

```bash
composer require larapack/command-verification
```

## Usage

Add the `Verifiable` trait, set a `$verify` warning, call `verify()` and put the real work in `verified()`:

```php
use Illuminate\Console\Command;
use Larapack\CommandVerification\Verifiable;

class DestroySite extends Command
{
    use Verifiable;

    protected $signature = 'site:destroy';

    protected $verify = 'This command will destroy your entire site!';

    public function handle()
    {
        return $this->verify();
    }

    public function verified()
    {
        $this->info('We have destroyed your entire site. Thanks for using our command.');
    }
}
```

Or pass the warning and the work directly:

```php
public function handle()
{
    return $this->verify('This will delete every user.', function () {
        User::query()->delete();
    });
}
```

- If the user answers **no**, the command prints "Command stopped..." and does nothing else.
- With no warning given (no `$verify` property and no message), the work runs without asking.

## Moving to the built-in tools

**Laravel Prompts** (Laravel 10.17+):

```php
use function Laravel\Prompts\confirm;

public function handle()
{
    $this->components->warn('This will delete every user.');

    if (! confirm('Do you wish to continue?', default: false)) {
        return self::FAILURE;
    }

    User::query()->delete();
}
```

**`ConfirmableTrait`**, which by default only asks in production:

```php
use Illuminate\Console\ConfirmableTrait;

public function handle()
{
    if (! $this->confirmToProceed('This will delete every user.', fn () => true)) {
        return self::FAILURE;
    }

    User::query()->delete();
}
```

## Compatibility

| larapack/command-verification | Laravel | PHP |
|---|---|---|
| 1.1.x | 6 – 10 | 7.2 – 8.3 |
| 1.0.0 | 5.x | 5.5+ |

For Laravel 11 and newer, use [the built-in tools](#moving-to-the-built-in-tools).

## Testing

```bash
composer test
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for what changed between releases.

## Contributing

Contributions are welcome. See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

The MIT License (MIT). See [LICENSE](LICENSE) for details.

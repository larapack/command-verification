<?php

namespace Larapack\CommandVerification\Tests;

use Illuminate\Console\Command;
use Illuminate\Contracts\Console\Kernel;
use Larapack\CommandVerification\Verifiable;

class VerifiableTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $kernel = $this->app[Kernel::class];
        $kernel->registerCommand(new DestroyCommand());
        $kernel->registerCommand(new CustomCommand());
        $kernel->registerCommand(new QuietCommand());
    }

    public function testConfirmingRunsTheVerifiedMethod()
    {
        $this->artisan('destroy')
            ->expectsOutput('This command will destroy your entire site!')
            ->expectsQuestion('Do you wish to continue?', true)
            ->expectsOutput('Destroyed.')
            ->assertExitCode(0);
    }

    public function testDecliningStopsTheCommand()
    {
        DestroyCommand::$destroyed = false;

        $this->artisan('destroy')
            ->expectsQuestion('Do you wish to continue?', false)
            ->expectsOutput('Command stopped...')
            ->assertExitCode(0);

        $this->assertFalse(DestroyCommand::$destroyed);
    }

    public function testACustomMessageAndCallbackCanBeGiven()
    {
        $this->artisan('custom')
            ->expectsOutput('A custom warning')
            ->expectsQuestion('Do you wish to continue?', true)
            ->expectsOutput('Callback ran.')
            ->assertExitCode(0);
    }

    public function testWithoutAMessageItContinuesWithoutAsking()
    {
        $this->artisan('quiet')
            ->expectsOutput('Ran without asking.')
            ->assertExitCode(0);
    }
}

class DestroyCommand extends Command
{
    use Verifiable;

    protected $signature = 'destroy';
    protected $verify = 'This command will destroy your entire site!';

    public static $destroyed = false;

    public function handle()
    {
        $this->verify();

        return 0;
    }

    public function verified()
    {
        static::$destroyed = true;

        $this->info('Destroyed.');
    }
}

class CustomCommand extends Command
{
    use Verifiable;

    protected $signature = 'custom';

    public function handle()
    {
        $this->verify('A custom warning', function () {
            $this->info('Callback ran.');
        });

        return 0;
    }
}

class QuietCommand extends Command
{
    use Verifiable;

    protected $signature = 'quiet';

    public function handle()
    {
        $this->verify(null, function () {
            $this->info('Ran without asking.');
        });

        return 0;
    }
}

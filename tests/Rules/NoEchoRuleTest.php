<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Tests\Rules;

use Na\FunctionalPhp\Rules\NoEchoRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends RuleTestCase<NoEchoRule>
 */
final class NoEchoRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new NoEchoRule();
    }

    #[Test]
    public function detectsEcho(): void
    {
        $this->analyse([__DIR__ . '/data/echo.php'], [
            [
                'Echo is not allowed. Return values instead of outputting them directly.',
                5,
            ],
        ]);
    }

    #[Test]
    public function detectsPrint(): void
    {
        $this->analyse([__DIR__ . '/data/print.php'], [
            [
                'Print is not allowed. Return values instead of outputting them directly.',
                5,
            ],
        ]);
    }

    #[Test]
    public function detectsExit(): void
    {
        $this->analyse([__DIR__ . '/data/exit.php'], [
            [
                'exit() is not allowed. Return a result or throw an exception instead.',
                5,
            ],
        ]);
    }

    #[Test]
    public function detectsVarDump(): void
    {
        $this->analyse([__DIR__ . '/data/var-dump.php'], [
            [
                'Function var_dump() produces output. Return values instead.',
                5,
            ],
        ]);
    }
}

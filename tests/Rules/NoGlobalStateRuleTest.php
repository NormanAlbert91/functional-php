<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Tests\Rules;

use Na\FunctionalPhp\Rules\NoGlobalStateRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends RuleTestCase<NoGlobalStateRule>
 */
final class NoGlobalStateRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new NoGlobalStateRule();
    }

    #[Test]
    public function detectsGlobalKeyword(): void
    {
        $this->analyse([__DIR__ . '/data/global-keyword.php'], [
            [
                'Global variables are not allowed. Pass dependencies as function arguments.',
                7,
            ],
        ]);
    }

    #[Test]
    public function detectsSuperglobal(): void
    {
        $this->analyse([__DIR__ . '/data/superglobal.php'], [
            [
                'Superglobal $_GET is not allowed. Pass required data as function arguments.',
                7,
            ],
        ]);
    }

    #[Test]
    public function allowsPureFunctions(): void
    {
        $this->analyse([__DIR__ . '/data/pure-function.php'], []);
    }
}

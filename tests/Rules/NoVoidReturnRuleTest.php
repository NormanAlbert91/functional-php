<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Tests\Rules;

use Na\FunctionalPhp\Rules\NoVoidReturnRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends RuleTestCase<NoVoidReturnRule>
 */
final class NoVoidReturnRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new NoVoidReturnRule();
    }

    #[Test]
    public function detectsVoidReturn(): void
    {
        $this->analyse([__DIR__ . '/data/void-return.php'], [
            [
                'Function doSomething() returns void. Pure functions must return a value.',
                5,
            ],
        ]);
    }

    #[Test]
    public function detectsMissingReturnType(): void
    {
        $this->analyse([__DIR__ . '/data/missing-return-type.php'], [
            [
                'Function noReturnType() must have a return type. Functions without return values have side effects.',
                5,
            ],
        ]);
    }

    #[Test]
    public function allowsReturnValue(): void
    {
        $this->analyse([__DIR__ . '/data/with-return.php'], []);
    }
}

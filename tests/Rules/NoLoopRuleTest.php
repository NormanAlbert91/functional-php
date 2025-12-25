<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Tests\Rules;

use Na\FunctionalPhp\Rules\NoLoopRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends RuleTestCase<NoLoopRule>
 */
final class NoLoopRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new NoLoopRule();
    }

    #[Test]
    public function detectsForLoop(): void
    {
        $this->analyse([__DIR__ . '/data/for-loop.php'], [
            [
                'For loops are not allowed. Use array_map, array_filter, or array_reduce instead.',
                5,
            ],
        ]);
    }

    #[Test]
    public function detectsWhileLoop(): void
    {
        $this->analyse([__DIR__ . '/data/while-loop.php'], [
            [
                'While loops are not allowed. Use recursive functions or array functions instead.',
                6,
            ],
        ]);
    }

    #[Test]
    public function detectsDoWhileLoop(): void
    {
        $this->analyse([__DIR__ . '/data/do-while-loop.php'], [
            [
                'Do-while loops are not allowed. Use recursive functions or array functions instead.',
                6,
            ],
        ]);
    }

    #[Test]
    public function allowsForeach(): void
    {
        $this->analyse([__DIR__ . '/data/foreach-loop.php'], []);
    }
}

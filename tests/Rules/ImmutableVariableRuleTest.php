<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Tests\Rules;

use Na\FunctionalPhp\Rules\ImmutableVariableRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends RuleTestCase<ImmutableVariableRule>
 */
final class ImmutableVariableRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new ImmutableVariableRule();
    }

    #[Test]
    public function detectsReassignment(): void
    {
        $this->analyse([__DIR__ . '/data/reassignment.php'], [
            [
                'Variable $value is being reassigned. Variables should be immutable.',
                8,
            ],
        ]);
    }

    #[Test]
    public function detectsCompoundAssignment(): void
    {
        $this->analyse([__DIR__ . '/data/compound-assignment.php'], [
            [
                'Variable $counter is being reassigned. Variables should be immutable.',
                8,
            ],
        ]);
    }

    #[Test]
    public function allowsInitialAssignment(): void
    {
        $this->analyse([__DIR__ . '/data/initial-assignment.php'], []);
    }
}

<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Tests\Rules;

use Na\FunctionalPhp\Rules\NoStaticPropertyRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends RuleTestCase<NoStaticPropertyRule>
 */
final class NoStaticPropertyRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new NoStaticPropertyRule();
    }

    #[Test]
    public function detectsStaticProperty(): void
    {
        $this->analyse([__DIR__ . '/data/static-property.php'], [
            [
                'Static property $instance is not allowed. Static properties are global mutable state.',
                7,
            ],
            [
                'Accessing static properties is not allowed. Static properties are global mutable state.',
                11,
            ],
        ]);
    }

    #[Test]
    public function detectsStaticPropertyAccess(): void
    {
        $this->analyse([__DIR__ . '/data/static-property-access.php'], [
            [
                'Static property $count is not allowed. Static properties are global mutable state.',
                7,
            ],
            [
                'Accessing static properties is not allowed. Static properties are global mutable state.',
                10,
            ],
        ]);
    }
}

<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Tests\Rules;

use Na\FunctionalPhp\Rules\RequireReadonlyClassRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends RuleTestCase<RequireReadonlyClassRule>
 */
final class RequireReadonlyClassRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new RequireReadonlyClassRule();
    }

    #[Test]
    public function detectsMutableProperty(): void
    {
        $this->analyse([__DIR__ . '/data/mutable-property.php'], [
            [
                'Property $name in class MutableClass must be readonly. Mutable properties break immutability.',
                5,
            ],
        ]);
    }

    #[Test]
    public function allowsReadonlyProperty(): void
    {
        $this->analyse([__DIR__ . '/data/readonly-property.php'], []);
    }

    #[Test]
    public function allowsReadonlyClass(): void
    {
        $this->analyse([__DIR__ . '/data/readonly-class.php'], []);
    }
}

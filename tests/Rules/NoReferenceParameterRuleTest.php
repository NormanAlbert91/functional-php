<?php

declare(strict_types=1);

namespace Na\FunctionalPhp\Tests\Rules;

use Na\FunctionalPhp\Rules\NoReferenceParameterRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * @extends RuleTestCase<NoReferenceParameterRule>
 */
final class NoReferenceParameterRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new NoReferenceParameterRule();
    }

    #[Test]
    public function detectsReferenceParameter(): void
    {
        $this->analyse([__DIR__ . '/data/reference-parameter.php'], [
            [
                'Parameter $value is passed by reference. Reference parameters allow mutation. Return new values instead.',
                5,
            ],
        ]);
    }

    #[Test]
    public function allowsNormalParameters(): void
    {
        $this->analyse([__DIR__ . '/data/normal-parameter.php'], []);
    }
}
